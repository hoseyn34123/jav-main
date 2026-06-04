@extends('layouts.site.panel-master')
@section('title_seo',"جزئیات سفارش {$order->id}#")
@section('css-panel')
    <style>
        .image-product-small-order {
            background-position: center center;
            background-size: cover;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1.5px solid var(--border);
            margin-left: -20px;
        }
    </style>
@endsection

@section('content-panel')
    <div id="order-app">
        <div class="card-site-bg pb-4">


            <!-- عنوان اصلی -->
            <h5 class="d-none d-lg-block mb-3 pt-lg-3 fw-bold text-dark">جزئیات سفارش </h5>

            <div class="d-lg-none mb-4">
                <h6 class="fw-semibold mb-2">اطلاعات کلی سفارش</h6>
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>شماره سفارش:</span>
                        <span class="text-dark fw-medium">#{{ $order->id }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>تاریخ ثبت:</span>
                        <span class="text-dark fw-medium">{{ jdate('j F Y', $order->created_at->timestamp) }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>هزینه ارسال:</span>
                        <small>هزینه ارسال درب منزل دریافت می شود</small>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>مبلغ کل:</span>
                        <span class="fw-bold text-success">{{ number_format($order->final_price) }} تومان</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span>وضعیت پرداخت:</span>
                        <span class="fw-medium text-{{ $order->status_color }}">{{ $order->status_text }}</span>
                    </li>
                </ul>

                @if ($order->status === 1 && !($order->created_at <= now()->subMinutes(30)))
                <div class="text-start pb-2 d-lg-flex">
                    <a onclick="confirmCancelOrder()" href="{{ route("panel.order.to-cancel",$order->id) }}" class="btn btn-outline-danger rounded-pill px-4">لغو سفارش</a>
                    <p class="text-danger fw-semibold m-0 mt-2 mt-lg-0 align-self-center ps-lg-2"><small>مبلغ سفارش به اعتبار پنل کاربری شما منتقل میشود !</small></p>
                </div>
                <small class="pt-2">شما فقط تا 30 دقیقه بعد از سفارش توانایی لغو آن را دارید</small>
                @endif
            </div>

            <!-- بخش آدرس ارسال -->
            <div class="mb-4">
                <div class="bg-light border rounded-3 p-3 small text-muted">
                    <h6 class="fw-semibold mb-2">اطلاعات تحویل گیرنده</h6>
                    <p class="m-0 mt-1">{{ $order->recipient_name }}</p>
                    <p class="m-0 mt-1">شماره تماس: {{ $order->recipient_mobile }}</p>
                    <p class="m-0 mt-1">{{ $order->address->state->name }} , {{ $order->address->city->name }} , {{ $order->address->location }}</p>
                    @if (strlen($order->address->postal_code))
                    <p class="m-0 mt-1">کدپستی: {{ $order->address->postal_code }}</p>
                    @endif
                    @if (($order->status === 2 || $order->status === 3) && $order->tracking)
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">اطلاعات پیک ارسالی</h6>
                            <p class="m-0 mt-1">نحوه ارسال : {{ $order->tracking_name }}</p>
                            <p class="m-0 mt-1">{{ (@$order->tracking && (@$order->tracking['courier'] == 'custom')) ? 'شماره تلفن' : 'کد رهگیری' }} : {{ $order->tracking['value'] }}</p>
                            @if (strlen($order->tracking_url))
                            <div class="pt-2"></div>
                            <a class="m-0" href="{{ $order->tracking_url }}">{{ $order->tracking_url }}</a>
                            @endif
                        </div>
                    @endif

                </div>
            </div>

            <!-- بخش محصولات سفارش‌داده‌شده -->
            <div class="mb-4">
                <h6 class="fw-semibold mb-3">محصولات سفارش داده شده</h6>
                <div class="border-top pt-3">
                    @foreach ($list as $item)
                    <div class="d-md-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                        <div class="d-flex ">
                            <img src="{{ $item['image'] }}" alt="محصول" class="rounded me-3 border" width="60"
                                height="60">
                            <div class="flex-grow-1">
                                <p class="mb-1 fw-semibold">{{ $item['title'] }}</p>
                                <div class="d-flex flex-wrap small text-muted gap-3">
                                    <span class="d-none d-md-block">تعداد: {{ $item['quantity'] }}
                                        عدد</span>
                                    <span>سایز:
                                        {{ $item['size'] }}
                                    </span>
                                    <span class="d-flex align-items-center">رنگ:
                                        <span class="p-2 border rounded mx-1"
                                            style="background: {{ @$item['color']['hex_code'] }}"></span>
                                        {{ @$item['color']['title'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex d-md-block align-items-end justify-content-between pt-2 pt-md-0">
                            <span class="d-md-none">تعداد: {{ $item['quantity'] }} عدد</span>

                            @if ($item['final_price'] == $item['total_price'])
                                <p class="text-dark text-end m-0">
                                    {{ number_format($item['final_price']) }} تومان
                                </p>
                            @else
                                <div class="text-end">
                                    <p class="m-0 fw-medium">
                                        <del class="text-description h6"
                                            style="opacity: 0.6">{{ number_format($item['total_price']) }}</del>
                                        <span class="bg-dark px-2 py-0 rounded-3" style="font-size: 14px">%
                                            {{ App\Library\Helper::calculateDiscountPercentage($item['total_price'],$item['final_price']) }}
                                        </span>
                                    </p>
                                    <p class="text-dark m-0">
                                        {{ number_format($item['final_price']) }} تومان
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
                </div>
            </div>

            <div class="d-none d-lg-block">
                <h6 class="fw-semibold mb-2">اطلاعات کلی سفارش</h6>
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>شماره سفارش:</span>
                        <span class="text-dark fw-medium">#{{ $order->id }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>تاریخ ثبت:</span>
                        <span class="text-dark fw-medium">{{ jdate('j F Y', $order->created_at->timestamp) }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>هزینه ارسال:</span>
                        <small>هزینه ارسال درب منزل دریافت می شود</small>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>مبلغ کل:</span>
                        <span class="fw-bold text-success">{{ number_format($order->final_price) }} تومان</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span>وضعیت پرداخت:</span>
                        <span class="fw-medium text-{{ $order->status_color }}">{{ $order->status_text }}</span>
                    </li>
                </ul>

                @if ($order->status === 1 && !($order->created_at <= now()->subMinutes(30)))
                <div class="text-start pb-2 d-lg-flex">
                    <a onclick="confirmCancelOrder()" href="{{ route("panel.order.to-cancel",$order->id) }}" class="btn btn-outline-danger rounded-pill px-4">لغو سفارش</a>
                    <p class="text-danger fw-semibold m-0 mt-2 mt-lg-0 align-self-center ps-lg-2"><small>مبلغ سفارش به اعتبار پنل کاربری شما منتقل میشود !</small></p>
                </div>
                <small class="pt-2">شما فقط تا 30 دقیقه بعد از سفارش توانایی لغو آن را دارید</small>
                @endif
            </div>
            @if ($order->status === 2)
            <div class="bg-body rounded-3 border p-2 ps-lg-3 py-3 py-lg-2 d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
                <small class="fw-semibold">زمانی که بسته را دریافت کردید رو دکمه کلیک کنید</small>
                <a onclick="confirmSuccessOrder()" href="{{ route('order-confirm-delivery', $order->id) . '?token=' . $order->delivery_token }}"
                    class="btn btn-success btn-p-site fw-bold mt-3 mt-lg-0"
                    >به دستم رسید</a>
            </div>
            @endif

        </div>
    </div>
    @endsection
