@extends('layouts.site.master')
@section('title_seo', 'ثبت سفارش')
@section('css')
    <link rel="stylesheet" href="{{ asset('site/css/vue-select.min.css') }}">

    <style>
        @media(max-width:576px){
            .bottom-for-btn-shopping {
                padding-bottom: 3rem;
            }
        }

        .card-box {
            border: 1px solid #dee2e6;
            border-radius: 1rem;
            background-color: #fff;
        }

        .pay-option {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .pay-option:hover {
            background-color: #f1f3f5;
        }

        .credit-label {
            font-weight: bold;
        }

        .form-check-label.rules {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .btn-pay {
            font-weight: bold;
        }

        .credit-box {
            margin-left: 10px !important;
        }
        .credit-error {
            background-color: #f7e9e9;
            border: 1px dashed #a73328;
            color: #571c15 !important;
        }
        .credit-success {
            background-color: #e9f7ef;
            border: 1px dashed #28a745;
            color: #155724;
        }
    </style>
@endsection
@section("menu-mobile")
    @include('layouts.site.blocks.menu-mobile-basket')
@endsection

@section('content')
    <div class="basket-box">
        <div id="step-3">
            <div class="container">
                <div class="steps d-flex justify-content-center gap-3 pt-4 mt-2 pb-5 mb-3 mt-2">
                    <a href="{{ route('basket.show') }}" class="step-1 text-center step-active">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32.696" height="36.259" data-name="Group 35756"
                                viewBox="0 0 32.696 36.259">
                                <defs>
                                    <style>
                                        .cls-1 {
                                            fill: var(--description)
                                        }

                                        .cls-2 {
                                            fill: var(--black)
                                        }
                                    </style>
                                </defs>
                                <path id="Path_21921"
                                    d="M3493.333 1143.333h-23.595a4.547 4.547 0 0 1-4.55-4.533.855.855 0 0 1 0-.09l.546-6.238v-.03l1.2-13.677a4.548 4.548 0 0 1 4.55-4.485h20.092a4.546 4.546 0 0 1 4.55 4.486l.735 8.569a1.028 1.028 0 0 1-2.049.175l-.739-8.61v-.088a2.488 2.488 0 0 0-2.495-2.476h-20.088a2.489 2.489 0 0 0-2.495 2.476v.09l-1.106 12.617h28.4a1.029 1.029 0 0 1 1.023.934l.574 6.25v.094a4.546 4.546 0 0 1-4.553 4.536zm-26.089-4.491a2.489 2.489 0 0 0 2.494 2.435h23.595a2.488 2.488 0 0 0 2.494-2.433l-.483-5.264h-27.637z"
                                    class="cls-1" data-name="Path 21921" transform="translate(-3465.187 -1107.074)" />
                                <path id="Path_21922"
                                    d="M3494.162 1137.32a7.718 7.718 0 0 1-7.5-5.838 1.028 1.028 0 0 1 1.994-.5 5.676 5.676 0 0 0 10.992.049 1.028 1.028 0 1 1 1.99.52 7.731 7.731 0 0 1-7.476 5.769z"
                                    class="cls-2" data-name="Path 21922" transform="translate(-3477.813 -1116.447)" />
                                <path id="Path_21923"
                                    d="M3489.024 1106.4a1.029 1.029 0 0 1-.517-1.917l11.938-6.941a1.029 1.029 0 0 1 1.366.308l2.718 3.973a1.028 1.028 0 1 1-1.7 1.161l-2.179-3.184-11.112 6.462a1.029 1.029 0 0 1-.514.138z"
                                    class="cls-1" data-name="Path 21923" transform="translate(-3478.615 -1097.138)" />
                                <path id="Path_21924"
                                    d="M3477.436 1106.021a1.028 1.028 0 0 1-.806-1.667l5.708-7.207a1.028 1.028 0 0 1 1.2-.309l3.731 1.571a1.028 1.028 0 0 1-.8 1.9l-3.011-1.267-5.222 6.594a1.026 1.026 0 0 1-.8.385z"
                                    class="cls-1" data-name="Path 21924" transform="translate(-3471.793 -1096.758)" />
                            </svg>
                        </div>
                        <p>سبد خرید</p>
                    </a>
                    <span class="border-line"></span>
                    <a href="{{ route('basket.addresses') }}" class="step-2 text-center step-active">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Group_35799" width="38.562" height="37.035"
                                data-name="Group 35799" viewBox="0 0 38.562 37.035">
                                <defs>
                                    <style>
                                        .cls-1 {
                                            fill: var(--description)
                                        }

                                        .cls-2 {
                                            fill: var(--black)
                                        }
                                    </style>
                                </defs>
                                <path id="Path_21915"
                                    d="M3253.717 1136.32a1.037 1.037 0 0 1-.736-.3l-5.914-5.914a9.4 9.4 0 1 1 13.3 0l-5.914 5.914a1.039 1.039 0 0 1-.736.3zm0-20.188a7.32 7.32 0 0 0-5.178 12.5l5.178 5.178 5.178-5.178a7.32 7.32 0 0 0-5.178-12.5z"
                                    class="cls-1" data-name="Path 21915" transform="translate(-3224.554 -1106.685)" />
                                <path id="Path_21916"
                                    d="M3262 1134.845a3.494 3.494 0 1 1 3.494-3.493 3.5 3.5 0 0 1-3.494 3.493zm0-4.906a1.412 1.412 0 1 0 1.412 1.412 1.414 1.414 0 0 0-1.412-1.411z"
                                    class="cls-2" data-name="Path 21916" transform="translate(-3232.835 -1114.744)" />
                                <g id="Group_22653" data-name="Group 22653">
                                    <g id="Group_22652" data-name="Group 22652" transform="translate(6.256 8.353)">
                                        <path id="Path_21917"
                                            d="M3222.216 1118.5h-9.3a1.041 1.041 0 1 1 0-2.081h9.3a1.041 1.041 0 1 1 0 2.081z"
                                            class="cls-2" data-name="Path 21917"
                                            transform="translate(-3211.87 -1116.421)" />
                                        <path id="Path_21918"
                                            d="M3218.943 1140.419h-6.031a1.041 1.041 0 1 1 0-2.082h6.031a1.041 1.041 0 0 1 0 2.082z"
                                            class="cls-2" data-name="Path 21918"
                                            transform="translate(-3211.87 -1129.214)" />
                                        <path id="Path_21919"
                                            d="M3224.176 1162.333h-11.265a1.041 1.041 0 1 1 0-2.082h11.265a1.041 1.041 0 0 1 0 2.082z"
                                            class="cls-2" data-name="Path 21919"
                                            transform="translate(-3211.87 -1142.005)" />
                                    </g>
                                    <path id="Path_21920"
                                        d="M3222.773 1133.39h-21.657a4.278 4.278 0 0 1-4.273-4.273v-28.489a4.278 4.278 0 0 1 4.273-4.273h21.657a4.278 4.278 0 0 1 4.273 4.273 1.041 1.041 0 1 1-2.081 0 2.194 2.194 0 0 0-2.192-2.192h-21.657a2.194 2.194 0 0 0-2.191 2.192v28.489a2.194 2.194 0 0 0 2.191 2.192h21.657a2.194 2.194 0 0 0 2.192-2.192 1.041 1.041 0 1 1 2.081 0 4.278 4.278 0 0 1-4.273 4.273z"
                                        class="cls-1" data-name="Path 21920" transform="translate(-3196.843 -1096.355)" />
                                </g>
                            </svg>

                        </div>
                        <p>اطلاعات ارسال</p>
                    </a>
                    <span class="border-line"></span>
                    <a href="{{ route('basket.show') }}" class="step-3 text-center step-active">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" id="Group_35822" width="41.275" height="36.178"
                                data-name="Group 35822" viewBox="0 0 41.275 36.178">
                                <defs>
                                    <style>
                                        .cls-1 {
                                            fill: var(--description)
                                        }

                                        .cls-2 {
                                            fill: var(--black)
                                        }
                                    </style>
                                </defs>
                                <g id="Group_22656" data-name="Group 22656">
                                    <path id="Path_21925"
                                        d="M3699.319 1128.144a4 4 0 0 1-2.35-.772 4.284 4.284 0 0 1-1.7-2.707l-3.5-18.847a4.159 4.159 0 0 1 3.233-4.9l28.769-5.35a3.98 3.98 0 0 1 3.08.7 4.281 4.281 0 0 1 1.7 2.707l1.5 7.454a1 1 0 0 1-1.956.393l-1.5-7.469a2.309 2.309 0 0 0-.91-1.468 2 2 0 0 0-1.546-.36l-28.769 5.35a2.162 2.162 0 0 0-1.637 2.575l3.5 18.847a2.3 2.3 0 0 0 .907 1.454 2 2 0 0 0 1.546.36l7.745-1.479a1 1 0 0 1 .375 1.959l-7.75 1.48a3.984 3.984 0 0 1-.737.073z"
                                        class="cls-1" data-name="Path 21925" transform="translate(-3691.689 -1095.5)" />
                                    <path id="Path_21926"
                                        d="M3706.828 1114.165a1 1 0 0 1-.181-1.978l29.476-5.482a1 1 0 0 1 .365 1.961l-29.477 5.482a1 1 0 0 1-.183.017z"
                                        class="cls-1" data-name="Path 21926" transform="translate(-3700.189 -1102.224)" />
                                    <path id="Path_21927"
                                        d="M3695.584 1124.224a1 1 0 0 1-.181-1.978l34.543-6.424a1 1 0 1 1 .364 1.961l-34.542 6.424a1.064 1.064 0 0 1-.184.017z"
                                        class="cls-1" data-name="Path 21927" transform="translate(-3693.431 -1107.703)" />
                                    <path id="Path_21928"
                                        d="M3711.386 1147.668a1 1 0 0 1-.181-1.979l6.151-1.143a1 1 0 0 1 .365 1.961l-6.151 1.144a1 1 0 0 1-.184.017z"
                                        class="cls-1" data-name="Path 21928" transform="translate(-3702.929 -1124.967)" />
                                </g>
                                <path id="Path_21929"
                                    d="M3767.261 1134.917c-3.458 0-6.946-.911-6.946-2.946s3.489-2.946 6.946-2.946 6.947.911 6.947 2.946-3.489 2.946-6.947 2.946zm-4.838-2.946a12.787 12.787 0 0 0 9.677 0 12.783 12.783 0 0 0-9.677 0zm9.821.135z"
                                    class="cls-1" data-name="Path 21929" transform="translate(-3732.934 -1115.649)" />
                                <path id="Path_21930"
                                    d="M3772.936 1150.232a18.144 18.144 0 0 1-2.311-.143 1 1 0 1 1 .256-1.978 16.161 16.161 0 0 0 2.055.127c2.951 0 4.661-.717 4.956-1.053a1 1 0 0 1 1.99.1c0 2.037-3.489 2.947-6.946 2.947z"
                                    class="cls-1" data-name="Path 21930" transform="translate(-3738.608 -1126.024)" />
                                <path id="Path_21931"
                                    d="M3776.224 1162.76a1 1 0 1 1 0-1.995c2.95 0 4.661-.717 4.956-1.054a1 1 0 0 1 1.99.1c0 2.038-3.488 2.949-6.946 2.949z"
                                    class="cls-1" data-name="Path 21931" transform="translate(-3741.896 -1133.554)" />
                                <path id="Path_21932"
                                    d="M3761.313 1140.713a1 1 0 0 1-1-1v-4.809a1 1 0 1 1 1.995 0v4.809a1 1 0 0 1-.995 1z"
                                    class="cls-1" data-name="Path 21932" transform="translate(-3732.934 -1118.584)" />
                                <path id="Path_21933"
                                    d="M3776.224 1152.864a1 1 0 1 1 0-1.995c2.934 0 4.641-.709 4.951-1.048v-14.914a1 1 0 1 1 2 0v15.011c-.005 2.035-3.493 2.946-6.951 2.946z"
                                    class="cls-1" data-name="Path 21933" transform="translate(-3741.896 -1118.584)" />
                                <path id="Path_21934"
                                    d="M3745.9 1166.089a6.667 6.667 0 1 1 6.667-6.667 6.675 6.675 0 0 1-6.667 6.667zm0-11.339a4.672 4.672 0 1 0 4.671 4.672 4.678 4.678 0 0 0-4.671-4.672z"
                                    class="cls-2" data-name="Path 21934" transform="translate(-3720.263 -1129.911)" />
                            </svg>
                        </div>
                        <p>اطلاعات پرداخت</p>
                    </a>
                </div>
            </div>
            <div id="payment-information" class="pt-lg-4">
                <div class="container px-sm-0">
                    <form @submit.prevent="submitFinalForm" method="POST" action="{{ route("basket.buy-order") }}" class="row w-100 m-0">
                        @csrf
                        <div class="col-12 col-md-6 col-lg-7 col-xl-8">
                            <div dir="ltr" class="d-lg-flex gap-3">
                                <div dir="rtl" class="col p-0 border rounded p-4 mb-3 bg-white">
                                    <p class="fw-bold mb-3 h6">مشخصات گیرنده</p>
                                    <div class="mb-3">
                                        <label for="recipient-name" class="form-label mb-1">نام گیرنده</label>
                                        <input type="text" class="form-control" name="recipient_name" v-model="recipient_name"
                                            id="recipient-name" placeholder="نام گیرنده را وارد کنید">
                                        <small class="text-danger"
                                            v-if="errors.recipient_name">@{{ errors.recipient_name }}</small>

                                    </div>
                                    <div class="">
                                        <label for="recipient-name" class="form-label mb-1">شماره تلفن گیرنده</label>
                                        <input type="text" class="form-control" name="recipient_mobile" v-model="recipient_mobile"
                                            id="recipient-mobile" placeholder="نام گیرنده را وارد کنید">
                                        <small class="text-danger"
                                            v-if="errors.recipient_mobile">@{{ errors.recipient_mobile }}</small>
                                    </div>
                                </div>
                                <div dir="rtl" class="col p-0 border rounded p-4 mb-3 bg-white">
                                    <p class="fw-bold mb-3 h6">آدرس مقصد</p>
                                    <p class="mb-1">استان: <strong>{{ $address->state->name }}</strong></p>
                                    <p class="mb-1">شهر: <strong>{{ $address->city->name }}</strong></p>
                                    @if (strlen($address->postal_code))
                                        <p class="mb-1">کد پستی: <strong>{{ $address->postal_code }}</strong></p>
                                    @endif
                                    <p class="mb-1">آدرس درون شهری: <small
                                            class="fw-bold">{{ $address->location }}</small></p>
                                </div>
                            </div>

                            <div class="border rounded p-4 bg-white">
                                <p class="fw-bold mb-3 h6">محصولات سفارش داده شده</p>

                                @foreach ($list as $item)
                                    <div
                                        class="d-md-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                                        <div class="d-flex">
                                            <img src="{{ $item['image'] }}"
                                                alt="محصول" class="rounded me-3 border" width="60" height="60">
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
                                        <div
                                            class="d-flex d-md-block align-items-end justify-content-between pt-3 pt-md-0">
                                            <span class="d-md-none">تعداد: {{ $item['quantity'] }} عدد</span>

                                            @if (!$item['discounted_price'])
                                                <p class="text-dark text-end m-0">
                                                    {{ number_format($item['price']) }} تومان
                                                </p>
                                            @else
                                                <div class="text-end">
                                                    <p class="m-0 fw-medium">
                                                        <del class="text-description h6"
                                                            style="opacity: 0.6">{{ number_format($item['price']) }}</del>
                                                        <span class="bg-dark px-2 py-0 rounded-3"
                                                            style="font-size: 14px">%
                                                            {{ App\Library\Helper::calculateDiscountPercentage($item['price'], $item['discounted_price']) }}
                                                        </span>
                                                    </p>
                                                    <p class="text-dark m-0">
                                                        {{ number_format($item['discounted_price']) }} تومان
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                                <div class="d-flex justify-content-between  pt-2">
                                    <span class="fw-bold">جمع کل :</span>
                                    <span
                                        class="fw-bold text-success">{{ number_format($basket->getTotalPrices()['final']) }}
                                        تومان</span>
                                </div>
                            </div>


                        </div>
                        <div class="col-12 col-md-6 col-lg-5 col-xl-4 mt-3 mt-md-0">
                            <div class="card-box rounded p-4 pt-4">
                                <div class="d-flex justify-content-between mb-2">
                                    هزینه ارسال :
                                    <small>درب منزل دریافت می شود</small>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    قیمت نهایی سفارش :
                                    <strong>{{ number_format($basket->getTotalPrices()['final']) }} تومان</strong>
                                </div>
                                <hr>
                                <p class="mb-3 text-center fw-semibold fs-6 pt-2">انتخاب روش پرداخت</p>
                                <label for="gateway" class="pay-option form-check">
                                    <input class="form-check-input" v-model="paymentMethod" type="radio"
                                        name="payment_type" value="1" id="gateway" checked>
                                    <span class="form-check-label">
                                        پرداخت با درگاه بانکی
                                    </span>
                                </label>
                                @if (Auth::user()->walletTransactions->sum('amount') > 0)
                                    <label for="wallet" class="pay-option form-check position-relative
                                    @if (Auth::user()->walletTransactions->sum('amount') < $basket->getTotalPrices()['final'])
                                    disabled
                                    @endif
                                    ">
                                        <input class="form-check-input" v-model="paymentMethod" type="radio"
                                            name="payment_type" value="0" id="wallet">
                                        <span class="form-check-label d-flex justify-content-between">
                                            اعتبار کیف پول
                                            @if (Auth::user()->walletTransactions->sum('amount') >= $basket->getTotalPrices()['final'])
                                            <p class="credit-box credit-success text-center rounded-1 m-0 position-absolute translate-middle-y end-0 top-50 py-1 px-2">
                                                <small class="credit-label">{{ number_format(Auth::user()->walletTransactions->sum('amount')) }} تومان دارید</small>
                                            </p>
                                            @else
                                            <p class="credit-box credit-error text-center rounded-1 m-0 position-absolute translate-middle-y end-0 top-50 py-1 px-2">
                                                <small class="credit-label">{{ number_format($basket->getTotalPrices()['final'] - Auth::user()->walletTransactions->sum('amount')) }} تومان نیاز است</small>
                                            </p>
                                            @endif
                                        </span>
                                    </label>
                                @endif

                                <div class="form-check my-3 d-flex align-items-center gap-2">
                                    <input class="form-check-input" v-model="acceptRules" type="checkbox"
                                        id="acceptRules">
                                    <label class="form-check-label rules" style="user-select: none" for="acceptRules">
                                        با زدن تیک ‌موافقت خود را با <a class="text-primary" href="{{ url('rules') }}">قوانین کتان مد </a>اعلام  نموده‌اید
                                    </label>
                                </div>

                                <button type="submit" onclick="event.target.classList.add('disabled')" :class="'btn btn-danger w-100 btn-site ' + (acceptRules ? '' : 'disabled')"
                                    id="payBtn">پرداخت و ثبت نهایی</button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
@section("footer-site")
<div class="d-none d-lg-block">
    @include('layouts.site.blocks.footer')
</div>
@endsection
@section('script')
    {{-- <script src="{{ asset('site/js/sweetalert2.min.js') }}"></script> --}}
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
    <script>
        new Vue({
            el: '#payment-information',
            data: {
                paymentMethod: 'gateway',
                recipient_name: '{{ Auth::user()->name }}',
                recipient_mobile: '{{ Auth::user()->mobile }}',
                acceptRules: false,
                errors: [],
            },
            async mounted() {

            },
            methods: {
                validateFinalForm() {
                    this.errors = {};
                    let isValid = true;

                    if (!this.recipient_name || this.recipient_name.trim().length < 2) {
                        this.errors.recipient_name = 'نام گیرنده الزامی است.';
                        isValid = false;
                    }

                    if (!this.recipient_mobile) {
                        this.errors.recipient_mobile = 'شماره موبایل الزامی است.';
                        isValid = false;
                    } else if (!/^09\d{9}$/.test(this.recipient_mobile)) {
                        this.errors.recipient_mobile = 'شماره موبایل وارد شده معتبر نیست.';
                        isValid = false;
                    }

                    if (!this.acceptRules) {
                        this.errors.acceptRules = 'لطفاً قوانین را بپذیرید.';
                        isValid = false;
                    }

                    return isValid;
                },
                submitFinalForm(e) {
                    if (!this.validateFinalForm()) {
                        return;
                    }

                    e.target.submit();
                }
            }
        });
    </script>
@endsection
