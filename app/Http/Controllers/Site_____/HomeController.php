<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUsRequest;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\Slider;

class HomeController extends Controller
{

    public function api_search($title)
    {

        $title = preg_replace('/[-\s]+/', ' ', $title);

        $title = trim($title);

        $keywords = preg_split('/\s+/', $title);

        // جستجو برای فقط اونایی که حداقل یکی از کلمات رو دارن
        $products = Product::where(function ($query) use ($keywords) {
            foreach ($keywords as $word) {
                $query->orWhere('title', 'LIKE', "%{$word}%");
            }
        })->get();
        // محاسبه تعداد کلمات مشترک بین سرچ و هر عنوان
        $scored = $products->map(function ($product) use ($keywords) {
            $protitle = preg_replace('/[-\s]+/', ' ', $product->title);
            $protitle = trim($protitle);
            $titleWords = preg_split('/\s+/', $protitle);
            $score = 0;

            foreach ($keywords as $word) {
                foreach ($titleWords as $titleWord) {
                    if (mb_strtolower($word) === mb_strtolower($titleWord)) {
                        $score++;  // هر بار که کلمه سرچ تو عنوان محصول بود، +1
                        break;     // فقط یه بار برای هر کلمه حساب میشه
                    }
                }
            }

            return ['product' => $product, 'score' => $score];
        });

        // مرتب سازی نزولی بر اساس امتیاز
        $sorted = $scored->sortByDesc('score')->values()->take(10);

        $results = $sorted->pluck('product');
        $list = [];

        foreach ($results as $product) {
            $list[] = [
                'title' => $product->title,
                'id' => $product->id,
                'color' => [
                    'title' => $product->color->title,
                    'hex_code' => $product->color->hex_code,
                ],
                'size' => $product->size->name,
                'price' => $product->price,
                'discounted_price' => $product->discounted_price,
                'image' => $product->get_image(),
            ];
        }
        return response()->json($list);
    }
    public function getContactUs()
    {
        return view('site.contact-us');
    }
    public function postContactUs(ContactUsRequest $request)
    {
        $input = $request->all();
        $input['user_id'] = @\Auth::id();

        Contact::create($input);
        return back()->with('success', "با تشکر ! پیام شما با موفقیت ارسال شد.");
    }
    public function home()
    {
        $sliders = Slider::active()->sorted()->get();
        $ids = json_decode(Setting::getValue('first_page_categories'), true);

        if(ProductCategory::whereIn("id", $ids)->count()){
            $categories = ProductCategory::whereIn("id", $ids)
                ->orderByRaw("FIELD(id, " . implode(',', $ids ?? []) . ")")
                ->get();
        }else{
            $categories = [];
        }
        return view("site.index", compact('sliders', 'categories'));
    }
    public function order_confirm_delivery($id)
    {
        $order = Order::findOrFail($id);

        if (request('token') !== $order->delivery_token) {
            abort(403, 'توکن اشتباهه یا دسترسی غیرمجاز.');
        }

        if ($order->status == 2) {
            $order->update([
                'status' => 3,
            ]);
        }
        if (request('redirect') == 'back') {
            return back()->with('success','وضعیت سفارش با موفقیت تغییر کرد');
        }
        return view("site.order-confirmed",compact('order'));
    }
}
