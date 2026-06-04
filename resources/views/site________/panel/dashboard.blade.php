@extends('layouts.site.panel-master')
@section('title_seo', 'داشبورد')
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
    <div class="d-none d-lg-block">
        <div class="card-site-bg">
            <p class="fw-bold text-dark mb-2">اطلاعات حساب کاربری</p>
            <div class="row w-100 m-0">
                <div class="col me-3 ps-0">
                    <small class="text-secondary">نام و نام خانوادگی :</small>
                    <p class="text-black mb-0 fw-bold">{{ Auth::user()->name }}</p>
                </div>
                <div class="col me-3 ps-0">
                    <small class="text-secondary">شماره تلفن :</small>
                    <p class="text-black mb-0 fw-bold">{{ Auth::user()->mobile }}</p>
                </div>
            </div>
        </div>
        <div class="card-site-bg mt-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <p class="m-0 fw-bold">آخرین سفارش ها</p>
                <a href="{{ route('panel.orders') }}" type="button"
                    class="text-primary fw-medium py-1 rounded-2 d-flex align-items-center text-dark">
                    مشاهده همه
                    <i class="fs-6 d-flex m-0 p-0 align-self-center ms-1 fw-bold bi bi-chevron-left"></i>
                </a>
            </div>
            <div class="mb-3">
                <div class="d-flex gap-2 p-3 border mb-2 rounded-3">
                    <small class="col-2 p-0">
                        شماره سفارش
                    </small>
                    <small class="col-2 p-0">
                        وضعیت
                    </small>
                    <small class="col-3 p-0">
                        نام آدرس
                    </small>
                    <small class="col-2 p-0">
                        قیمت سفارش
                    </small>
                </div>
                @foreach ($orders as $order)
                    <div class="d-flex align-items-center gap-2 p-3 bg-body border mb-2 rounded-3">
                        <div class="col-2 p-0">
                            {{ $order['id'] }}
                        </div>
                        <div class="col-2 p-0 d-flex">
                            <small
                                class="fw-bold text-{{ $order['status']['color'] }}">{{ $order['status']['text'] }}</small>
                        </div>
                        <div class="col-3 p-0">
                            {{ @$order['address']['name'] }}
                        </div>
                        <div class="col-2 p-0">
                            @if (@$order['final_price'] == @$order['total_price'])
                                <p class="text-dark m-0">
                                    {{ number_format(@$order['final_price']) }} تومان
                                </p>
                            @else
                                <p class="m-0 fw-medium">
                                    <del class="text-description h6" style="opacity: 0.6">
                                        {{ number_format(@$order['total_price']) }}</del>
                                    <span class="bg-dark px-2 py-0 rounded-3" style="font-size: 14px">%
                                        {{ App\Library\Helper::calculateDiscountPercentage(@$order['total_price'], @$order['final_price']) }}
                                    </span>
                                </p>
                                <p class="text-dark m-0">{{ number_format(@$order['final_price']) }} تومان
                                </p>
                            @endif
                        </div>
                        <div class="col w-100 p-0 text-end">
                            <a class="btn btn-site" href="{{ $order['url'] }}"><small>مشاهده سفارش</small></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="d-lg-none panel-mobile-dashboard">
        <div class="header d-flex flex-column pt-3">
            <a class="m-auto" href="{{ url("/") }}">
                <img height="18px" class="mx-auto mt-1 text-center" src="{{ asset('uploads/setting/'.@$setting::getValue('logo')) }}" alt="">
            </a>
        </div>
        <div class="px-4 py-3">
            <div class="profile rounded-3 d-flex gap-2 align-items-center justify-content-between">
                <div class="d-flex gap-2 align-items-center">
                    <div class="user-icon me-1">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 24px;height: 24px" width="16"
                            height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"></path>
                        </svg>
                    </div>
                    <div class="">
                        <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                        @if (Auth::user()->walletTransactions->sum('amount'))
                            <small
                                class="m-0 mt-2 fw-medium text-success">{{ number_format(Auth::user()->walletTransactions->sum('amount')) }}
                                تومان</small>
                        @else
                            <small class="m-0 mt-2 fw-medium text-danger">بدون موجودی</small>
                        @endif
                    </div>
                </div>
                <div class="">
                    <button class="btn border-0 m-0 p-2" data-bs-toggle="modal" data-bs-target="#editName">
                        <i class="bi bi-pencil-square text-primary fs-5 d-flex p-0 m-0"></i>
                    </button>
                </div>
            </div>
            @php
                $sidebar_links = [
                    [
                        'title' => 'سفارش ها',
                        'route' => 'panel.orders',
                        'icon' => 'cart3',
                    ],
                    [
                        'title' => 'کیف پول',
                        'route' => 'panel.wallet',
                        'icon' => 'credit-card',
                    ],
                    [
                        'title' => 'آدرس های من',
                        'route' => 'panel.address.list',
                        'icon' => 'geo-alt',
                    ],
                ];
            @endphp
            <div class="links d-flex flex-column gap-2 mt-4">
                @foreach ($sidebar_links as $link)
                    <a href="{{ route($link['route']) }}"
                        class="fw-medium bg-white py-1 border rounded-3 py-3 px-3 rounded-2 d-flex align-items-center justify-content-between text-dark">
                        <div class="d-flex align-items-center">
                            <i class="text-primary fs-4 d-flex m-0 p-0 align-self-center me-2 bi bi-{{ $link['icon'] }}"></i>
                            {{ $link['title'] }}
                        </div>
                        <i class="text-primary d-flex m-0 p-0 align-self-center bi bi-chevron-left"></i>
                    </a>
                @endforeach
                @if (@Auth::user()->role->id)
                <a href="{{ route('admin.dashboard') }}"
                    class="mt-3 fw-medium py-1 rounded-2 bg-white border rounded-3 py-3 px-3 d-flex align-items-center justify-content-between text-dark">
                    <div class="d-flex align-items-center">
                        <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-person-gear"></i>
                    ورود به پنل ادمین
                    </div>
                    <i class="text-primary d-flex m-0 p-0 align-self-center bi bi-chevron-left"></i>
                </a>
            @endif
                <a href="{{ route('auth.logout') }}" onclick="confirmLogOut()"
                class="mt-3 fw-medium bg-white py-1 rounded-2 border rounded-3 py-3 px-3 d-flex align-items-center justify-content-between text-dark">
                <div class="d-flex align-items-center">
                <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-box-arrow-right"></i>
                خروج از حساب
                </div>
                <i class="text-primary d-flex m-0 p-0 align-self-center bi bi-chevron-left"></i>
            </a>
            </div>
        </div>
    </div>
@endsection
