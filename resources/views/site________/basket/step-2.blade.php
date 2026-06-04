@extends('layouts.site.master')
@section('title_seo', 'انتخاب آدرس‌')
@section("menu-mobile")
    @include('layouts.site.blocks.menu-mobile-basket')
@endsection
@section('css')
    <link rel="stylesheet" href="{{ asset('site/css/vue-select.min.css') }}">
    <style>
    @media(max-width:576px){
        .bottom-for-btn-shopping {
            padding-bottom: 14rem;
        }
    }
    </style>
@endsection
@section("footer-site")
<div class="d-none d-lg-block">
    @include('layouts.site.blocks.footer')
</div>
@endsection
@section('content')
    <div class="basket-box">
        <div id="step-2">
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
            </div>
            <div id="address-manager">
                <div v-if="addresses.length">
                    <div class="container d-flex justify-content-between align-items-center mb-2 pt-3">
                        <p class="m-0 fw-bold">آدرس‌ های شما</p>
                        <button type="button" class="btn p-0 m-0 text-primary fw-bold border-0" data-bs-toggle="modal"
                            data-bs-target="#Address">
                            <svg width="24" height="24" style="width: 22px;height: 22px" viewBox="0 0 24 24"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                    fill="var(--primary)" />
                            </svg>
                            افزودن آدرس
                        </button>
                    </div>
                    <div class="container px-sm-0">
                        <ul class="row w-100 m-0 p-0">
                            <li class="col-12 col-md-6 col-lg-4 px-0 py-2 px-sm-2" v-for="address in addresses"
                                :key="address.id">
                                <input type="radio" class="btn-check" name="address_id" :value="address.id"
                                    v-model="address_id" :id="'select-address-' + address.id" autocomplete="off" checked>
                                <label
                                    class="btn w-100 text-start border rounded-3 p-3 btn-outline-primary d-flex justify-content-between align-items-center"
                                    :for="'select-address-' + address.id">
                                    <div class="pe-2">
                                        <p class="fw-bold m-0">@{{ address.name }}</p>
                                        @{{ address.state.name }} - @{{ address.city.name }} - @{{ strLimit(address.location, 30) }}
                                    </div>
                                    <div v-if="address.id == address_id" class="pe-2">
                                        <svg style="width: 24px;height: 24px;" xmlns="http://www.w3.org/2000/svg"
                                            width="16" height="16" fill="#fff" class="bi bi-geo-alt-fill"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                                        </svg>
                                    </div>
                                </label>
                            </li>
                        </ul>
                        <div v-if="address_id && currentAddress().id" class="px-sm-2 pt-3">
                            <div class="d-none d-lg-flex bg-white border p-3 rounded-2 justify-content-between align-items-center">
                                <div class="w-100">
                                    <p class="fw-bold m-0">@{{ currentAddress().name }}</p>
                                    @{{ currentAddress().state.name }} - @{{ currentAddress().city.name }} - @{{ strLimit(currentAddress().location, 60) }}
                                </div>
                                <div class="w-100 text-end">
                                    <a :href="'{{ url('basket/set-address/') }}/'+address_id" class="btn btn-site px-4 py-2">
                                        ثبت و مرحله بعد
                                        <svg style="scale: 1.35;" class="bi bi-arrow-left ms-2 my-2"
                                            xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                                        </svg>
                                    </a>
                                </div>

                            </div>
                            <div class="btn-get-product w-100 pt-lg-5 d-lg-none">
                                <div class="row w-100 m-0 pb-3 pt-2">
                                    <p class="m-0 p-0 pb-2 pe-2 col-12"><span class="fw-bold">نام آدرس : </span>@{{ currentAddress().name }}</p>
                                    <p class="m-0 p-0 pb-2 pe-2 col-6"><span class="fw-bold">استان : </span>@{{ currentAddress().state.name }}</p>
                                    <p class="m-0 p-0 pb-2 pe-2 col-6"><span class="fw-bold">شهر : </span>@{{ currentAddress().city.name }}</p>
                                    <p class="m-0 p-0 pb-2 pe-2 col-12" v-if="currentAddress().postal_code"><span class="fw-bold">کد پستی : </span>@{{ currentAddress().postal_code }}</p>
                                    <p class="m-0 p-0 pb-2 pe-2 col-12"><span class="fw-bold">آدرس درون شهری : </span>@{{ currentAddress().location }}</p>
                                </div>
                                <a :href="'{{ url('basket/set-address/') }}/'+address_id" class="btn btn-site w-100 px-4 py-2">
                                    ثبت و مرحله بعد
                                    <svg style="scale: 1.35;" class="bi bi-arrow-left ms-2 my-2"
                                        xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                                    </svg>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
                <div v-else class="container pt-4">
                    <div class="text-center d-flex align-items-center justify-content-center flex-column">
                        <div style="width: 64px;height: 64px;"
                            class="bg-white rounded-circle text-primary border d-flex justify-content-center align-items-center">
                            <svg style="width: 24px;height: 24px;" xmlns="http://www.w3.org/2000/svg" width="16"
                                height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                <path
                                    d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                            </svg>
                        </div>
                        <p class="mb-2 fw-bold mt-3 fs-5">آدرسی وجود ندارد</p>
                        <p class="mb-3 pb-1">میتوانید از این بخش آدرس های خود را وارد کنید</p>
                        <button class="btn btn-site border-0 d-flex gap-1 align-items-center" data-bs-toggle="modal"
                            data-bs-target="#Address">
                            <svg style="width: 22px;height: 22px" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                    fill="#fff" />
                            </svg>
                            افزودن آدرس
                        </button>
                    </div>
                </div>

                <form @submit.prevent="submitAddress" class="modal fade" id="Address" tabindex="-1"
                    aria-labelledby="AddressLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
                        <div class="modal-content">
                            <div class="modal-header p-4">
                                <p class="modal-title fs-6 fw-bold" id="AddressLabel">افزودن آدرس</p>
                                <button type="button" class="btn-close p-2" data-bs-dismiss="modal"></button>
                            </div>
                            <div :class="'modal-body '+ (loading ? 'disabled' : '')">

                                <input v-model="form.name" class="form-control" placeholder="نام آدرس" />
                                <small class="text-danger" v-if="errors.name">@{{ errors.name }}</small>

                                <div class="d-flex gap-2">

                                    <div class="form-group w-100 mt-2">
                                        <label class="mb-1">استان</label>
                                        <v-select dir="rtl" :options="states" placeholder="استان را انتخاب کنید"
                                            label="name" :reduce="state => state.id" v-model="form.state_id"
                                            @input="fetchCities"></v-select>
                                        <small class="text-danger" v-if="errors.state_id">@{{ errors.state_id }}</small>
                                    </div>

                                    <div :class="'form-group w-100 mt-2 ' + (!String(form.state_id).length ? 'disabled' : '')">
                                        <label class="mb-1">شهر</label>
                                        <v-select dir="rtl" :options="cities" placeholder="شهر را انتخاب کنید"
                                            label="name" :reduce="city => city.id" v-model="form.city_id"></v-select>
                                        <small class="text-danger" v-if="errors.city_id">@{{ errors.city_id }}</small>
                                    </div>

                                </div>
                                <div class="mt-3">
                                <label class="mb-1">آدرس درون شهری</label>
                                <textarea v-model="form.location" placeholder="مثال :  تهران، تهرانسر، بلوار ... ، خیابان ... ، کوچه ... ، ساختمان ... ، طبقه ... واحد ..." class="form-control"
                                    rows="6"></textarea>
                                </div>
                                <small class="text-danger" v-if="errors.location">@{{ errors.location }}</small>

                                <input v-model="form.postal_code" class="form-control mt-3"
                                    placeholder="کد پستی ( اختیاری )" />
                                <small class="text-danger" v-if="errors.postal_code">@{{ errors.postal_code }}</small>

                            </div>

                            <div :class="'modal-footer '+ (loading ? 'disabled' : '')">
                                <button type="button" class="btn btn-p-site btn-secondary"
                                    data-bs-dismiss="modal">بیخیال
                                    شدن</button>
                                <button type="submit" class="btn btn-site">افزودن آدرس</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('site/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('site/js/vue-select.min.js') }}"></script>
    <script>
        Vue.component('v-select', VueSelect.VueSelect);
        new Vue({
            el: '#address-manager',
            data: {
                addresses: [],
                states: [],
                cities: [],
                loading: false,
                errors: [],
                address_id: {{ @$basket->address->id ?? "null" }},
                form: {
                    name: '',
                    state_id: '',
                    city_id: '',
                    location: '',
                    postal_code: '',
                }
            },
            async mounted() {
                this.fetchAddresses();
                this.fetchStates();
            },
            methods: {
                strLimit(text, limit = 60, end = '...') {
                    if (text.length <= limit) return text;
                    return text.slice(0, limit) + end;
                },
                async fetchAddresses() {
                    const res = await axios.get('{{ url('panel/address/get') }}');
                    this.addresses = res.data.data;
                },
                async fetchStates() {
                    const res = await axios.get(
                        '{{ url('panel/address/states') }}'); // فرض بر اینکه چنین API داری
                    this.states = res.data.data;
                },
                async fetchCities() {
                    if (!this.form.state_id) return;

                    const res = await axios.get(`{{ url('panel/address/cities') }}/${this.form.state_id}`);
                    this.form.city_id = null,
                        this.cities = res.data.data;
                },
                validateForm() {
                    this.errors = {}; // پاک کردن خطاهای قبلی
                    let isValid = true;

                    if (!this.form.name) {
                        this.errors.name = 'نام الزامی است.';
                        isValid = false;
                    }

                    if (!this.form.state_id) {
                        this.errors.state_id = 'لطفاً یک استان انتخاب کنید.';
                        isValid = false;
                    }

                    if (!this.form.city_id) {
                        this.errors.city_id = 'لطفاً یک شهر انتخاب کنید.';
                        isValid = false;
                    }
                    const selectedCity = this.cities.find(city => city.id === this.form.city_id);
                    if (!selectedCity) {
                        this.errors.city_id = 'شهر انتخاب شده معتبر نیست یا به استان انتخابی تعلق ندارد.';
                        isValid = false;
                    }

                    if (!this.form.location) {
                        this.errors.location = 'آدرس دقیق الزامی است.';
                        isValid = false;
                    }
                    if (this.form.postal_code.length) {
                        if (!/^\d+$/.test(this.form.postal_code)) {
                            this.errors.postal_code = 'کد پستی فقط باید شامل ارقام باشد.';
                            isValid = false;
                        } else if (this.form.postal_code.length !== 10) {
                            this.errors.postal_code = 'کد پستی باید دقیقاً ۱۰ رقم باشد.';
                            isValid = false;
                        } else if (this.form.postal_code.startsWith('0')) {
                            this.errors.postal_code = 'کد پستی نمی‌تواند با صفر شروع شود.';
                            isValid = false;
                        }
                    }
                    return isValid;
                },
                async submitAddress() {
                    if (!this.validateForm()) return;
                    this.loading = true;
                    try {
                        const response = await axios.post('{{ url('panel/address/add') }}', this.form);
                        await this.fetchAddresses();
                        this.address_id = (response.data.data.id ?? null);
                        const modalEl = document.getElementById('Address');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        modalInstance.hide();
                        this.resetForm();
                    } catch (err) {
                        error_submit = true;
                        new swal("خطا", "خطایی در افزودن رخ داده", "error");
                    }
                    this.loading = false;
                },
                resetForm() {
                    this.form = {
                        name: '',
                        state_id: '',
                        city_id: '',
                        location: '',
                        postal_code: '',
                    };
                    this.cities = [];
                },
                currentAddress() {
                    return this.addresses.find(item => item.id == this.address_id);
                },
            }
        });
    </script>
@endsection
