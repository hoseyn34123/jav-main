@extends('layouts.site.master')
@section('title_seo', 'سبد خرید')
@section('css')
    <style>
        @media(max-width:992px) {
            .bottom-for-btn-shopping {
                padding-bottom: 6rem;
            }

            .btn-get-product {
                bottom: 75px;
            }
        }
    </style>
@endsection
@section('menu-mobile')
    @include('layouts.site.blocks.menu-mobile-basket')
@endsection

@section('content')
    <div class="basket-box">
        <div class="container" id="step-1">
            <template v-if="products.length">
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
                    <a href="{{ route('basket.addresses') }}" class="step-2 text-center">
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
                    <a href="{{ route('basket.payment-information') }}" class="step-3 text-center">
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
                <div>
                    <div class="d-none d-lg-flex table-head row w-100 m-0 bg-white fw-medium border p-3 ps-2 rounded-2">
                        <div class="col-4">
                            سبد خرید شما
                        </div>
                        <div class="col-3 ps-lg-0">
                            قیمت واحد
                        </div>
                        <div class="col-3 ps-lg-0">
                            تعداد
                        </div>
                        <div class="col-2 ps-lg-0">
                            قیمت کل
                        </div>
                    </div>
                    <div :class="'py-3 d-none d-lg-block ' + (products.length != (index + 1) ? 'border-bottom' : null)"
                        v-for="(product,index) in products">
                        <div class="row w-100">
                            <a :href="'{{ url('product') }}/' + product.id + '/' + product.full_title"
                                class="col-4 align-self-center d-flex gap-3 text-dark">
                                <div class="">
                                    <img class="rounded-2 border" :src="product.image" height="80px" alt="">
                                </div>
                                <div class="align-self-center">
                                    <p class="fw-bold mb-1">@{{ product.title }}</p>
                                    <div class="mt-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center me-2">
                                            <span>
                                                رنگ :
                                            </span>
                                            <div class="border px-2 py-1 bg-white rounded-2 ms-1">
                                                <span class="btn p-2 border rounded"
                                                    :style="'background: ' + product.color.hex_code"></span>
                                                @{{ product.color.title }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center me-2">
                                            <span>
                                                سایز :
                                            </span>
                                            <div class="border px-3 py-1 bg-white rounded-2 ms-1">
                                                @{{ product.size }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <div class="col-3 align-self-center ps-lg-3">
                                <p class="text-dark m-0" v-if="!product.discounted_price">
                                    @{{ product.price.toLocaleString('en-US') }} تومان
                                </p>
                                <template v-else>
                                    <p class="m-0 fw-medium">
                                        <del class="text-description h6" style="opacity: 0.6">
                                            @{{ product.price.toLocaleString('en-US') }}</del>
                                        <span class="bg-dark px-2 py-0 rounded-3"
                                            style="font-size: 14px">%@{{ calculateDiscountPercentage(product.price, product.discounted_price) }}</span>
                                    </p>
                                    <p class="text-dark m-0">@{{ product.discounted_price.toLocaleString('en-US') }} تومان
                                    </p>
                                </template>
                            </div>
                            <div
                                :class="'col-3 align-self-center ps-lg-2 d-flex gap-3 align-items-center ' + (product
                                    .isLoading ? 'disabled' : '')">
                                <div class="badge text-danger" v-if="(product.stock - product.quantity) < 0">
                                    <template v-if='product.stock'>@{{ product.quantity - product.stock }} عدد اضافه است</template>
                                    <template v-else>ناموجود</template>
                                </div>
                                <button v-if="(product.stock - product.quantity) >= 0"
                                    @click="addItemToBasket(product.id)" style="width: 34px;height: 34px"
                                    class="form-control text-center d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="scale: 2" width="16"
                                        height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                        <path
                                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                                    </svg>
                                </button>
                                <span v-if="(product.stock - product.quantity) >= 0"
                                    class="text-center">@{{ product.quantity }}</span>
                                <button v-if="product.quantity > 1" @click="removeItemFromBasket(product.id)"
                                    style="width: 34px;height: 34px"
                                    class="form-control text-center d-flex align-items-center justify-content-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="scale: 2" width="16"
                                        height="16" fill="currentColor" class="bi bi-dash" viewBox="0 0 16 16">
                                        <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8" />
                                    </svg>
                                </button>
                                <button v-else @click="deleteItemFromBasket(product.id)" style="width: 34px;height: 34px"
                                    class="btn p-0 d-flex align-items-center justify-content-center btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                    </svg>
                                </button>

                            </div>
                            <div class="col-2 align-self-center ps-lg-0">
                                <p class="text-dark m-0" v-if="!product.discounted_price">
                                    @{{ (product.price * product.quantity).toLocaleString('en-US') }} تومان
                                </p>
                                <template v-else>
                                    <p class="m-0 fw-medium">
                                        <del class="text-description h6" style="opacity: 0.6">
                                            @{{ (product.price *
    product.quantity).toLocaleString('en-US') }}</del>
                                    </p>
                                    <p class="text-dark m-0">@{{ (product.discounted_price *
    product.quantity).toLocaleString('en-US') }} تومان</p>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div :class="'py-3 d-lg-none ' + (products.length != (index + 1) ? 'border-bottom' : null)"
                        v-for="(product,index) in products">
                        <div class="d-flex align-items-center">
                            <div class="pe-1">
                                <img :src="product.image" class="rounded-2 border" width="70px" alt="">
                            </div>
                            <div class="ps-2 align-self-center">
                                <p class="mb-2 fw-bold" style="font-size: 15px;">@{{ product.title }}</p>
                                <div class="align-self-center" style="font-size: 15px;">
                                    <div class="mt-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center me-2">
                                            <span>
                                                رنگ :
                                            </span>
                                            <div class="border px-2 py-1 bg-white rounded-2 ms-1">
                                                <span class="btn p-2 border rounded"
                                                    :style="'background: ' + product.color.hex_code"></span>
                                                @{{ product.color.title }}
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center me-2">
                                            <span>
                                                سایز :
                                            </span>
                                            <div class="border px-3 py-1 bg-white rounded-2 ms-1">
                                                @{{ product.size }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3">
                            <div class="d-flex align-items-center">
                                <p class="m-0 fw-normal d-flex align-items-center gap-2">
                                    <span style="font-size: 14px;">قیمت<br>محصول</span>
                                    :
                                </p>
                                <div class="ps-2">
                                    <p class="text-dark m-0" v-if="!product.discounted_price">
                                        @{{ product.price.toLocaleString('en-US') }} تومان
                                    </p>
                                    <template v-else>
                                        <p class="m-0 fw-medium">
                                            <del class="text-description h6" style="opacity: 0.6">
                                                @{{ product.price.toLocaleString('en-US') }}</del>
                                            <span class="bg-dark px-2 py-0 rounded-3"
                                                style="font-size: 14px">%@{{ calculateDiscountPercentage(product.price, product.discounted_price) }}</span>
                                        </p>
                                        <p class="text-dark m-0">@{{ product.discounted_price.toLocaleString('en-US') }} تومان
                                        </p>
                                    </template>
                                </div>
                            </div>
                            <div
                                :class="'rounded-2 bg-white fw-medium border d-flex justify-content-center gap-3 align-items-center p-2 ' +
                                (product.isLoading ? 'disabled' : '')">
                                <div class="badge text-danger" v-if="(product.stock - product.quantity) < 0">
                                    <template v-if='product.stock'>@{{ product.quantity - product.stock }} عدد اضافه است</template>
                                    <template v-else>ناموجود</template>
                                </div>
                                <button v-if="(product.stock - product.quantity) >= 0"
                                    @click="addItemToBasket(product.id)" style="width: 34px;height: 34px"
                                    class="form-control text-center d-flex align-items-center justify-content-center bg-body">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="scale: 2" width="16"
                                        height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                                        <path
                                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                                    </svg>
                                </button>
                                <span v-if="(product.stock - product.quantity) >= 0"
                                    class="text-center">@{{ product.quantity }}</span>
                                <button v-if="product.quantity > 1" @click="removeItemFromBasket(product.id)"
                                    style="width: 34px;height: 34px"
                                    class="form-control text-center d-flex align-items-center justify-content-center bg-body">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="scale: 2" width="16"
                                        height="16" fill="currentColor" class="bi bi-dash" viewBox="0 0 16 16">
                                        <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8" />
                                    </svg>
                                </button>
                                <button v-else @click="deleteItemFromBasket(product.id)" style="width: 34px;height: 34px"
                                    class="btn p-0 d-flex align-items-center justify-content-center btn-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5" />
                                    </svg>
                                </button>

                            </div>
                        </div>
                    </div>
                    <div v-if="getPayablePrice() > 0"
                        class="bg-white border p-3 rounded-2 d-flex justify-content-between align-items-center">
                        <div
                            class="w-100 d-flex gap-2 ps-2 justify-content-between justify-content-lg-start align-items-center">
                            <p class="m-0 fw-medium">مبلغ قابل پرداخت :</p>
                            <div class="ps-2 fw-medium">
                                <p class="text-dark text-end text-lg-start m-0"
                                    v-if="!calculateDiscountPercentage(getTotalPrice(),getPayablePrice())">
                                    @{{ getPayablePrice().toLocaleString('en-US') }} تومان
                                </p>
                                <template v-else>
                                    <p class="m-0 fw-medium text-end text-lg-start">
                                        <del class="text-description h6" style="opacity: 0.6">
                                            @{{ getTotalPrice().toLocaleString('en-US') }}</del>
                                        <span class="bg-dark px-2 py-0 rounded-3"
                                            style="font-size: 14px">%@{{ calculateDiscountPercentage(getTotalPrice(), getPayablePrice()) }}</span>
                                    </p>
                                    <p class="text-dark m-0 text-end text-lg-start">@{{ getPayablePrice().toLocaleString('en-US') }} تومان</p>
                                </template>
                            </div>
                        </div>
                        <div class="d-none d-lg-block w-100 text-end">
                            <a href="{{ route('basket.addresses') }}" class="btn btn-site px-4 py-2">
                                ثبت و مرحله بعد
                                <svg style="scale: 1.35;" class="bi bi-arrow-left ms-2 my-2"
                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="pt-3 text-center text-lg-start">
                        <small> افزودن کالا به سبد خرید به معنی رزرو آن نیست، با توجه به محدودیت موجودی سبد خود را ثبت و
                            خرید را تکمیل کنید.</small>
                    </div>
                    <div v-if="getPayablePrice() > 0"
                        class="btn-get-product w-100 d-flex justify-content-between justify-content-lg-start pt-lg-5 d-lg-none">
                        <a href="{{ route('basket.addresses') }}" class="btn btn-site w-100 px-4 py-2">
                            ثبت و مرحله بعد
                            <svg style="scale: 1.35;" class="bi bi-arrow-left ms-2 my-2"
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                            </svg>
                        </a>
                    </div>
                </div>
            </template>
            <div v-else class="w-100 d-flex justify-content-center align-items-center flex-column"
                style="height:700px;max-height: 70vh">
                <svg style="width: 120px;opacity: 0.7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50">
                    <path fill="var(--description)"
                        d="M 20.011719 2 A 1.0001 1.0001 0 0 0 19.654297 2.0625 L 0.65429688 9.0625 A 1.0001 1.0001 0 0 0 0.15234375 10.529297 L 4.8222656 18 L 0.15234375 25.470703 A 1.0001 1.0001 0 0 0 0.65429688 26.9375 L 5 28.539062 L 5 40 A 1.0001 1.0001 0 0 0 5.6542969 40.9375 L 24.654297 47.9375 A 1.0001 1.0001 0 0 0 25.345703 47.9375 L 44.345703 40.9375 A 1.0001 1.0001 0 0 0 45 40 L 45 18.285156 L 49.847656 10.529297 A 1.0001 1.0001 0 0 0 49.345703 9.0625 L 30.345703 2.0625 A 1.0001 1.0001 0 0 0 29.953125 2.0019531 A 1.0001 1.0001 0 0 0 29.152344 2.4707031 L 25 9.1152344 L 20.847656 2.4707031 A 1.0001 1.0001 0 0 0 20.011719 2 z M 19.582031 4.21875 L 23.501953 10.488281 L 6.4160156 16.78125 L 2.4980469 10.511719 L 19.582031 4.21875 z M 30.417969 4.21875 L 46.111328 10 L 35.642578 13.855469 L 26.5 10.486328 L 30.417969 4.21875 z M 46.605469 11.947266 L 43.333984 17.179688 L 27.394531 23.052734 L 30.666016 17.820312 L 46.605469 11.947266 z M 25 12.066406 L 32.751953 14.921875 L 29.654297 16.0625 A 1.0001 1.0001 0 0 0 29.152344 16.470703 L 24.583984 23.78125 L 8.890625 18 L 25 12.066406 z M 6.4179688 19.21875 L 23.5 25.513672 L 19.583984 31.78125 L 2.4980469 25.488281 L 6.4179688 19.21875 z M 43 19.433594 L 43 39.302734 L 26 45.564453 L 26 25.697266 L 43 19.433594 z M 24 28.486328 L 24 45.564453 L 7 39.302734 L 7 29.275391 L 19.654297 33.9375 A 1.0001 1.0001 0 0 0 20.847656 33.529297 L 24 28.486328 z">
                    </path>
                </svg>
                <p class="h6 mt-4 text-black">سبد خرید شما خالی است</p>
            </div>
        </div>
    </div>
@endsection
@section('footer-site')
    @include('layouts.site.blocks.bottom-mobile-sidebar')
    <div class="d-none d-lg-block">
        @include('layouts.site.blocks.footer')
    </div>
@endsection
@section('script')
    <script src="{{ asset('site/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>

    <script>
        new Vue({
            el: "#step-1",
            data: {
                products: JSON.parse(`@json($list)`),
            },
            methods: {
                calculateDiscountPercentage(originalPrice, finalPrice) {
                    if (originalPrice <= 0) return 0;
                    const discount = ((originalPrice - finalPrice) / originalPrice) * 100;
                    return Math.round(discount);
                },
                addItemToBasket(product_id) {
                    let product = this.products.find(item => item.id == product_id);
                    if (!product) {
                        alert("محصول نامعتبر است.");
                        new swal("خطا", "محصول نامعتبر است", "error")
                        return;
                    }
                    if ((product.stock - product.quantity) <= 0) {
                        new swal("خطا", "این محصول موجودی بیشتری در انبار ندارد", "warning");
                        return;
                    }
                    product.isLoading = true;
                    axios.post("{{ route('basket.add-item') }}", {
                            product_id: product.id,
                        })
                        .then(response => {
                            product.quantity += 1;
                            let countElement = document.querySelectorAll("#basket-count");
                            document.querySelectorAll("#basket-count").forEach(countElement => {
                                countElement.innerText = Number(countElement.innerText.trim()) + 1;
                            })
                            product.isLoading = false;
                        })
                        .catch(error => {
                            if (error.response && error.response.status === 400) {
                                new swal("هشدار", error.response.data.message, "warning");
                            } else {
                                new swal("خطا", "خطایی در افزودن رخ داده", "error");
                            }
                            product.isLoading = false;
                        });

                },
                removeItemFromBasket(product_id) {
                    let product = this.products.find(item => item.id == product_id);
                    if (!product) {
                        alert("محصول نامعتبر است.");
                        new swal("خطا", "محصول نامعتبر است", "error")
                        return;
                    }
                    product.isLoading = true;
                    axios.post("{{ route('basket.remove-item') }}", {
                            product_id: product.id,
                        })
                        .then(response => {
                            // swal("موفق", "محصول به سبد خرید اضافه شد", "success");
                            product.quantity -= 1;
                            let countElement = document.querySelectorAll("#basket-count");
                            document.querySelectorAll("#basket-count").forEach(countElement => {
                                countElement.innerText = Number(countElement.innerText.trim()) - 1;
                            })
                            product.isLoading = false;
                        })
                        .catch(error => {
                            if (error.response && error.response.status === 400) {
                                new swal("هشدار", error.response.data.message, "warning");
                            } else {
                                new swal("خطا", "خطایی در افزودن رخ داده", "error");
                            }
                            product.isLoading = false;
                        });
                },
                deleteItemFromBasket(product_id) {
                    let isDelete = false;
                    let product = this.products.find(item => item.id == product_id);
                    if ((product.stock - product.quantity) >= 0) {
                        swal.fire({
                            title: 'آیا مطمئنی؟',
                            text: 'این محصول از سبد خریدت حذف می‌شه!',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'بله، حذفش کن',
                            cancelButtonText: 'نه، بی‌خیال',
                            reverseButtons: true,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.removeItemFromBasket(product_id);
                                this.products = this.products.filter(item => item.id !== product_id);
                            }
                        });
                    }else{
                        this.removeItemFromBasket(product_id);
                        this.products = this.products.filter(item => item.id !== product_id);
                    }

                },
                getPayablePrice() {
                    let price = 0;
                    this.products.forEach(product => {
                        if ((product.stock - product.quantity) >= 0) {
                            if (!product.discounted_price) {
                                price += product.price * product.quantity;
                            } else {
                                price += product.discounted_price * product.quantity;
                            }
                        }
                    })
                    return price;
                },
                getTotalPrice() {
                    let price = 0;
                    this.products.forEach(product => {
                        if ((product.stock - product.quantity) >= 0) {
                            price += product.price * product.quantity;
                        }
                    })

                    return price;

                },
            },
            watch: {

            }
        })
    </script>
@endsection
