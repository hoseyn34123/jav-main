<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Library\Sms;
use App\Models\Basket;
use App\Models\BasketItem;
use App\Models\Order;
use App\Library\Zarinpal;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;


class BasketController extends Controller
{

    public function addItemToBasket(Request $request)
    {
        try {
            // اعتبارسنجی ورودی‌ها
            $validated = $request->validate([
                'product_id' => 'required|integer|exists:products,id',
            ]);

            $productId = $validated['product_id'];
            $quantity = 1;

            $basket = Basket::getBasket();

            // بررسی وجود آیتم
            $existingItem = BasketItem::where('basket_id', $basket->id)
                ->where('product_id', $productId)
                ->first();

            if ($existingItem) {
                if ($existingItem->quantity + $quantity > 10) {
                    return response()->json([
                        'message' => 'حداکثر تعداد مجاز برای این محصول ۱۰ عدد است.'
                    ], 400);
                }
                if ($existingItem->quantity + $quantity > $existingItem->product->stock) {
                    return response()->json([
                        'message' => 'این محصول موجودی بیشتری در انبار ندارد .'
                    ], 400);
                }
                $existingItem->increment('quantity', $quantity);
            } else {
                BasketItem::create([
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'basket_id' => $basket->id,
                ]);
            }

            return response()->json([
                'message' => 'محصول با موفقیت به سبد خرید اضافه شد.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'داده‌های ارسالی نامعتبر هستند.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'خطایی رخ داده. لطفاً بعداً دوباره امتحان کنید.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function removeItemFromBasket(Request $request)
    {
        try {
            // اعتبارسنجی ورودی‌ها
            $validated = $request->validate([
                'product_id' => 'required|integer|exists:products,id',
            ]);

            $productId = $validated['product_id'];
            $quantity = 1;

            $basket = Basket::getBasket();

            $existingItem = BasketItem::where('basket_id', $basket->id)
                ->where('product_id', $productId)
                ->first();

            if ($existingItem) {
                if ($existingItem->quantity > $quantity) {
                    // اگر بیشتر از 1 بود، فقط یکی کم کن
                    $existingItem->decrement('quantity', $quantity);
                } else {
                    // اگر رسید به 1 یا کمتر، آیتم رو حذف کن
                    $existingItem->delete();
                }

                return response()->json([
                    'message' => 'محصول با موفقیت از سبد خرید کم شد.'
                ]);
            } else {
                return response()->json([
                    'message' => 'محصول در سبد خرید پیدا نشد.'
                ], 404);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'message' => 'داده‌های ارسالی نامعتبر هستند.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'خطایی رخ داده. لطفاً بعداً دوباره امتحان کنید.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function showBasket()
    {
        $basket = Basket::getBasket();
        $list = [];

        foreach ($basket->items as $item) {
            $product = $item->product;
            if ($product) {
                $list[] = [
                    'title' => $product->base_product->title,
                    'full_title' => $product->title,
                    'id' => $product->id,
                    'color' => [
                        'title' => $product->color->title,
                        'hex_code' => $product->color->hex_code,
                    ],
                    'size' => $product->size->name,
                    'stock' => $product->stock,
                    'price' => $product->price,
                    'discounted_price' => $product->discounted_price,
                    'image' => $product->get_image(),
                    'quantity' => $item->quantity,
                    'isLoading' => false,
                ];
            }
        }
        return view("site.basket.step-1", compact('basket', 'list'));
    }
    public function showAddress()
    {

        $basket = Basket::getBasket();
        $list = $basket->items;
        if (!count($list)) {
            return redirect()->route("basket.show");
        }
        return view("site.basket.step-2", compact('basket'));
    }
    public function postAddress($id)
    {
        $basket = Basket::getBasket();
        $address = Auth::user()->addresses()->find($id);
        if (@$address->id) {
            $basket->update(['address_id' => $address->id]);
            return redirect()->route("basket.payment-information");
        } else {
            return redirect()->route("basket.addresses")->with("error", "لطفا آدرس رو انتخاب کنید !");
        }
    }
    public function showPaymentInformation()
    {
        $basket = Basket::getBasket();
        $list = [];

        foreach ($basket->items as $item) {
            $product = $item->product;
            if (($product->stock - $item->quantity) < 0) {
                return redirect()->route("basket.show")->with("error", "لطفا سبد خود را چک کنید !");
            }
            if ($product) {
                $list[] = [
                    'title' => $product->base_product->title,
                    'full_title' => $product->title,
                    'id' => $product->id,
                    'color' => [
                        'title' => $product->color->title,
                        'hex_code' => $product->color->hex_code,
                    ],
                    'size' => $product->size->name,
                    'price' => $product->price,
                    'discounted_price' => $product->discounted_price,
                    'image' => $product->get_image(),
                    'quantity' => $item->quantity,
                    'isLoading' => false,
                ];
            }
        }
        if (!count($basket->items)) {
            return redirect()->route("basket.show");
        }
        if (!@$basket->address->id) {
            return redirect()->route("basket.addresses")->with("error", "لطفا اول آدرس رو انتخاب کنید !");
        }
        $address = $basket->address;
        return view("site.basket.step-3", compact('address', 'basket', 'list'));
    }
    public function buyOrder(Request $request)
    {

        $basket = Basket::getBasket();

        if (!count($basket->items)) {
            return redirect()->route("basket.show");
        }
        if (!$basket->isInStock()) {
            return redirect()->route("basket.show")->with("error", "لطفا سبد خود را چک کنید !");
        }
        if (!@$basket->address->id) {
            return redirect()->route("basket.addresses")->with("error", "لطفا اول آدرس رو انتخاب کنید !");
        }
        $request->validate([
            'recipient_name' => 'required|string|min:2',
            'recipient_mobile' => 'required|regex:/^09\d{9}$/',
            'payment_type' => 'required',
        ],[
            'payment_type.required' => "لطفا روش پرداخت را انتخاب کنید"
        ]);
        if ($request->payment_type == 1) {
            try {

                return Zarinpal::create([
                    'recipient_name' => $request->recipient_name,
                    'recipient_mobile' => $request->recipient_mobile,
                ]);

            } catch (\Exception $e) {
                \Log::error('Exception در هنگام درخواست پرداخت به زرین‌پال', ['message' => $e->getMessage()]);
                return redirect()->route("basket.payment-information")->with(['error' => 'خطای داخلی رخ داده.'], 500);
            }
        }else{
            if (Auth::user()->walletTransactions->sum('amount') >= $basket->getTotalPrices()['final']) {
                $order = Order::basketToOrder($request->recipient_name,$request->recipient_mobile,0);

                WalletTransaction::create([
                    'user_id' => $order->user_id,
                    'amount' => -$order->final_price,
                    'type' => 'withdrawal',
                    'source' => 'used_in_order',
                    'order_id' => $order->id,
                ]);
                if ($basket) {
                    $basket->deleteBasket();
                    $order->update(['basket_id' => null]);
                }
                $order->update(['status' => 1]);

                return redirect()->route("panel.order",$order->id)->with([
                    'success' => 'پرداخت با موفقیت انجام شد .',
                ]);
            }
        }
    }


    public function callback(Request $request)
    {
        $verifyResult = Zarinpal::verify($request);
        $authority = $request->input('Authority');
        if (!trim(@$authority ?? '')) {
            return redirect()->route("basket.payment-information")->with([
                'error' => 'خطا در تایید پرداخت',
            ], 400);
        }
        $order = Order::where("status",0)->where("ref_id",$authority)->orderBy("id","desc")->first();

        if ($verifyResult['success']) {

            $order->update(['status' => 1]);
            Sms::order_registration($order);

            $basket = Basket::find($order->basket_id);
            if ($basket) {
                $basket->deleteBasket();
                $order->update(['basket_id' => null]);
            }
            return redirect()->route("panel.order",$order->id)->with([
                'success' => 'پرداخت با موفقیت انجام شد .',
            ]);
        } else {
            $order->deleteOrder();
            \Log::error("خطا : ".$verifyResult['message']);
            return redirect()->route("basket.payment-information")->with([
                'error' => 'خطا در تایید پرداخت',
            ], 400);
        }
    }
}
