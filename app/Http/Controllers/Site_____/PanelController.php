<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Library\Sms;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{
    public function dashboard(Request $request)
    {
        $list = Auth::user()->orders()->whereNotIn('status', [0,4])->orderBy('id', 'desc')->paginate(5);
        $orders = [];
        foreach ($list as $key => $order) {
            $product_images = [];
            foreach ($order->items->unique(fn($item) => optional($item->product)->color_id) ?? [] as $key => $item) {
                $product_images[] = @$item->product->get_image();
            }
            $orders[] = [
                "id" => $order->id,
                'url' => route("panel.order",$order->id),
                'final_price' => $order->final_price,
                'total_price' => $order->total_price,
                'status' => [
                    'text' => $order->status_text,
                    'color' => $order->status_color,
                ],
                "address" => [
                    "name" => $order->address->name,
                    'state' => $order->address->state->name,
                    'city' => $order->address->city->name,
                ],
                'product_images' => $product_images,
            ];
        }
        return view("site.panel.dashboard",compact('orders'));
    }
    public function orders(){
        return view("site.panel.order.list");
    }
    public function get_order_list(Request $request)
{
    $status = $request->input('status');
    $statuses_code = [
    'paid' => 1,
    'sending' => 2,
    'delivered' => 3,
    ];
    $list = Auth::user()->orders()->where('status', @$statuses_code[$status])->orderBy('id', 'desc')->paginate(5);
    $orders = [];
    foreach ($list as $key => $order) {
        $product_images = [];
        foreach ($order->items->unique(fn($item) => optional($item->product)->color_id) ?? [] as $key => $item) {
            $product_images[] = @$item->product->get_image();
        }
        $orders[] = [
            "id" => $order->id,
            'url' => route("panel.order",$order->id),
            'final_price' => $order->final_price,
            'total_price' => $order->total_price,
            "address" => [
                "name" => $order->address->name,
                'state' => $order->address->state->name,
                'city' => $order->address->city->name,
            ],
            'product_images' => $product_images,
        ];
    }
    return response()->json([
        'data' => $orders,
        'current_page' => $list->currentPage(),
        'last_page' => $list->lastPage(),
    ]);
}
    public function setName(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[آ-ی\s]+$/u'],
    ], [
        'name.required' => 'لطفاً نام را وارد کنید.',
        'name.string' => 'نام وارد شده نامعتبر است.',
        'name.min' => 'نام باید حداقل ۳ حرف باشد.',
        'name.max' => 'نام نباید بیشتر از ۵۰ حرف باشد.',
        'name.regex' => 'نام فقط باید شامل حروف فارسی و فاصله باشد.',
    ]);

    $user = Auth::user();
    $user->name = trim($validated['name']);
    $user->save();

    return redirect()->back()->with('success', 'نام با موفقیت ذخیره شد.');
}
    public function order($id){
        $order = Order::whereNot("status",0)->where("user_id",Auth::id())->findOrFail($id);

        $list = [];

        foreach ($order->items as $item) {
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
                    'total_price' => $item->total_price,
                    'final_price' => $item->final_price,
                    'image' => $product->get_image(),
                    'quantity' => $item->quantity,
                ];
            }
        }

        return view("site.panel.order.details",compact('order','list'));
    }
    public function orderToCancel($id){
        $order = Order::whereNot("status",0)->where("user_id",Auth::id())->findOrFail($id);
        if ($order->status === 1 && !($order->created_at <= now()->subMinutes(30))) {
            $order->update(['status'=> '4']);
            return back()->with('success','سفارش با موفقیت لغو شد');
        }else{
            return back()->with('error','این سفارش توانایی لغو ندارد');
        }
    }
}
