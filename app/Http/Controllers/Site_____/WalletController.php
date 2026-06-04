<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Library\Sms;
use App\Library\Zarinpal;
use App\Models\Order;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{

    public function wallet(){
        $list = Auth::user()->walletTransactions()->orderBy("id","desc")->paginate(5);
        return view("site.panel.wallet",compact('list'));
    }
    public function requestPayment(Request $request)
    {

        $amount = (int)$request->amount;
        if (!$amount) {
            return back()->with(['error' => 'لطفا مبلغ را وارد کنید.']);
        }
        try {
            return Zarinpal::createWallet($amount);
        } catch (\Exception $e) {
            \Log::error('Exception در هنگام درخواست پرداخت به زرین‌پال', ['message' => $e->getMessage()]);
            return redirect()->back()->with(['error' => 'خطای داخلی رخ داده.'], 500);
        }
    }

    public function verifyPayment(Request $request)
    {
        $verifyResult = Zarinpal::verifyWallet($request);
        $authority = $request->input('Authority');
        if (!trim(@$authority ?? '')) {
            return redirect()->route("panel.wallet")->with([
                'error' => 'خطا در تایید شارژ حساب',
            ], 400);
        }
        $wallet_transaction = WalletTransaction::where("status",'pending')->where("ref_id",$authority)->orderBy("id","desc")->first();

        if ($verifyResult['success']) {

            $wallet_transaction->update(['status' => 'completed']);

            return redirect()->route("panel.wallet",)->with([
                'success' => 'حساب با موفقیت شارژ شد .',
            ]);
        } else {
            $wallet_transaction->delete();
            \Log::error("خطا : ".$verifyResult['message']);
            return redirect()->route("panel.wallet")->with([
                'error' => 'خطا در تایید پرداخت',
            ], 400);
        }
    }
}
