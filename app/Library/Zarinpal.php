<?php
namespace App\Library;
use App\Models\Basket;
use App\Models\Order;
use App\Models\Setting;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Zarinpal
{
    public static function merchantID()
    {
        return Setting::getValue("zarinpal_merchant_id");
    }

    public static function callbackURL()
    {
        return route('basket.callback'); // اسم روت کال‌بک تو تنظیماتت
    }

    public static function isSandbox()
    {
        return true;
    }

    // ساخت درخواست پرداخت و ریدایرکت به درگاه
    public static function create($order_data)
    {
        $url = self::isSandbox()
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
            : 'https://api.zarinpal.com/pg/v4/payment/request.json';

        $response = Http::withOptions([
            'verify' => !self::isSandbox(),
            'timeout' => 10,
        ])->post($url, [
            'merchant_id' => self::merchantID(),
            'amount' => Basket::getBasket()->getTotalPrices()['final'] * 10,
            'callback_url' => self::callbackURL(),
            'description' => 'پرداخت سفارش',
        ]);

        $result = $response->json();

        if (isset($result['data']['code']) && $result['data']['code'] == 100) {
            $authority = $result['data']['authority'];

            $order = Order::basketToOrder($order_data['recipient_name'],$order_data['recipient_mobile'],1);
            $order->update(['ref_id' => $authority]);
            $redirectURL = self::isSandbox()
                ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
                : "https://www.zarinpal.com/pg/StartPay/{$authority}";

            return redirect($redirectURL);
        }

        Log::error('خطا در ایجاد پرداخت زرین‌پال', ['response' => $result]);
        abort(500, 'خطا در ایجاد درخواست پرداخت.');
    }

    // تایید پرداخت هنگام کال‌بک
    public static function verify(Request $request)
    {
        $status = $request->input('Status');
        $authority = $request->input('Authority');
        $order = Order::where("status",0)->where("ref_id",$authority)->orderBy("id","desc")->first();

        if ($status !== 'OK') {
            return ['success' => false, 'message' => 'پرداخت توسط کاربر لغو شد یا ناموفق بود.'];
        }

        $amount = $order->final_price * 10;

        $url = self::isSandbox()
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
            : 'https://api.zarinpal.com/pg/v4/payment/verify.json';

        $response = Http::withOptions([
            'verify' => !self::isSandbox(),
            'timeout' => 10,
        ])->post($url, [
            'merchant_id' => self::merchantID(),
            'amount' => $amount,
            'authority' => $authority,
        ]);

        $result = $response->json();

        if (isset($result['data']['code']) && $result['data']['code'] == 100) {
            return ['success' => true, 'ref_id' => $result['data']['ref_id']];
        }

        Log::error('تایید پرداخت ناموفق زرین‌پال', ['response' => $result]);
        return ['success' => false, 'message' => 'پرداخت تایید نشد.', 'data' => $result];
    }

    public static function createWallet($amount)
    {
        $url = self::isSandbox()
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
            : 'https://api.zarinpal.com/pg/v4/payment/request.json';

        $response = Http::withOptions([
            'verify' => !self::isSandbox(),
            'timeout' => 10,
        ])->post($url, [
            'merchant_id' => self::merchantID(),
            'amount' => $amount * 10,
            'callback_url' => route('panel.wallet.callback'),
            'description' => 'شارژ حساب کاربر ' . Auth::id(),
        ]);

        $result = $response->json();

        if (isset($result['data']['code']) && $result['data']['code'] == 100) {
            $authority = $result['data']['authority'];

            $wallet_transaction = WalletTransaction::create([
                'user_id'    => Auth::id(),
                'amount'     => $amount,
                'type'       => 'deposit',
                'source'     => 'manual_payment',
                'description'=> 'شارژ حساب',
                'status'     => 'pending',
                'ref_id'     => $authority,
                'order_id'   => null,
            ]);
            $redirectURL = self::isSandbox()
                ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
                : "https://www.zarinpal.com/pg/StartPay/{$authority}";

            return redirect($redirectURL);
        }

        Log::error('خطا در ایجاد پرداخت زرین‌پال', ['response' => $result]);
        abort(500, 'خطا در ایجاد درخواست پرداخت.');
    }
    public static function verifyWallet(Request $request)
    {
        $status = $request->input('Status');
        $authority = $request->input('Authority');
        $wallet_transaction = WalletTransaction::where("status",'pending')->where("ref_id",$authority)->orderBy("id","desc")->first();

        if ($status !== 'OK') {
            return ['success' => false, 'message' => 'پرداخت توسط کاربر لغو شد یا ناموفق بود.'];
        }

        $amount = $wallet_transaction->amount * 10;

        $url = self::isSandbox()
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
            : 'https://api.zarinpal.com/pg/v4/payment/verify.json';

        $response = Http::withOptions([
            'verify' => !self::isSandbox(),
            'timeout' => 10,
        ])->post($url, [
            'merchant_id' => self::merchantID(),
            'amount' => $amount,
            'authority' => $authority,
        ]);

        $result = $response->json();

        if (isset($result['data']['code']) && $result['data']['code'] == 100) {
            return ['success' => true, 'ref_id' => $result['data']['ref_id']];
        }

        Log::error('تایید پرداخت ناموفق زرین‌پال', ['response' => $result]);
        return ['success' => false, 'message' => 'پرداخت تایید نشد.', 'data' => $result];
    }
}
