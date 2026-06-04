@extends('layouts.site.panel-master')
@section('title_seo', 'سفارش ها')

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
        @media(max-width: 992px){
            .status-order-tabs button{
                width: 100%;
            }
        }
    </style>
@endsection
@section('content-panel')
    <div id="order-app">
        <div class="card-site-bg">
            <div class="status-order-tabs d-flex gap-2 text-dark mt-lg-3">
                <button class="btn py-2 px-0 px-lg-3 border" :class="{ 'btn-site': currentTab === 'paid' }"
                    @click="changeTab('paid')">
                    <small>پرداخت شده</small>
                </button>
                <button class="btn py-2 px-0 px-lg-3 border" :class="{ 'btn-site': currentTab === 'sending' }"
                    @click="changeTab('sending')">
                    <small>در حال ارسال</small>
                </button>
                <button class="btn py-2 px-0 px-lg-3 border" :class="{ 'btn-site': currentTab === 'delivered' }"
                    @click="changeTab('delivered')">
                    <small>تحویل داده شده</small>
                </button>
            </div>

            <div class="mt-3">
                <div style="height: 400px" class="text-center align-content-center" v-if="loading">در حال بارگذاری...</div>
                <div v-else>
                    <div v-if="orders[currentTab].data.length">
                        <div class="mb-3 d-none d-lg-block">
                            <div class="d-flex gap-2 p-3 border mb-2 rounded-3">
                                <small class="col-2 p-0">
                                    شماره سفارش
                                </small>
                                <small class="col-2 p-0">
                                    محصولات
                                </small>
                                <small class="col-3 p-0">
                                    نام آدرس
                                </small>
                                <small class="col-2 p-0">
                                    قیمت سفارش
                                </small>
                            </div>
                            <div class="d-flex align-items-center gap-2 p-3 bg-body border mb-2 rounded-3"
                                v-for="order in orders[currentTab].data" :key="order.id">
                                <div class="col-2 p-0">
                                    #@{{ order.id }}
                                </div>
                                <div class="col-2 p-0 d-flex">
                                    <template v-if="order.product_images.length < 4">
                                        <div v-for="image in order.product_images" class="image-product-small-order"
                                            :style="`background-image: url(${image})`" alt=""></div>
                                    </template>
                                    <template v-else>
                                        <div v-for="(image,image_index) in order.product_images" v-if="image_index < 3"
                                            class="image-product-small-order" :style="`background-image: url(${image})`"
                                            alt=""></div>
                                        <div class="image-product-small-order justify-content-center align-items-center h6 fw-bold text-dark bg-white d-flex"
                                            alt="">+</div>
                                    </template>
                                </div>
                                <div class="col-3 p-0">
                                    @{{ order.address.name }}
                                </div>
                                <div class="col-2 p-0">
                                    <p class="text-dark m-0" v-if="order.final_price == order.total_price">
                                        @{{ order.final_price.toLocaleString('en-US') }} تومان
                                    </p>
                                    <template v-else>
                                        <p class="m-0 fw-medium">
                                            <del class="text-description h6" style="opacity: 0.6">
                                                @{{ order.total_price.toLocaleString('en-US') }}</del>
                                            <span class="bg-dark px-2 py-0 rounded-3"
                                                style="font-size: 14px">%@{{ calculateDiscountPercentage(order.total_price, order.final_price) }}</span>
                                        </p>
                                        <p class="text-dark m-0">@{{ order.final_price.toLocaleString('en-US') }} تومان
                                        </p>
                                    </template>
                                </div>
                                <div class="col w-100 p-0 text-end">
                                    <a class="btn btn-site" :href="order.url"><small>مشاهده سفارش</small></a>
                                </div>
                            </div>
                        </div>
                        <div class="d-lg-none">

                            <!-- کارتِ سفارش‌ها -->
                            <div v-for="order in orders[currentTab].data" :key="order.id"
                                class="order-card border rounded-3 p-3 mb-3 bg-white d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2">

                                <!-- شماره سفارش -->
                                <div class="col-12 col-md-2 d-flex align-items-center mb-2 mb-md-0 pt-1">
                                    <small class="text-secondary d-md-none me-1">شماره سفارش:</small>
                                    <span class="fw-bold">#@{{ order.id }}</span>
                                </div>

                                <!-- تصاویر محصولات -->
                                <div class="col-12 col-md-2 d-flex align-items-center mb-2 mb-md-0">
                                    <small class="text-secondary d-md-none me-1">محصولات:</small>
                                    <div class="d-flex">
                                        <template v-for="(image, idx) in order.product_images" v-if="idx < 3">
                                            <div class="image-product-small-order"
                                                :style="`background-image:url(${image})`"></div>
                                        </template>
                                        <template v-if="order.product_images.length > 3">
                                            <div
                                                class="image-product-small-order d-flex justify-content-center align-items-center bg-white fw-bold">
                                                +@{{ order.product_images.length - 3 }}
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- نام آدرس -->
                                <div class="col-12 col-md-3 mb-2 mb-md-0">
                                    <small class="text-secondary d-md-none">نام آدرس:</small>
                                    <span>@{{ order.address.name }}</span>
                                </div>

                                <!-- قیمت سفارش -->
                                <div class="col-12 col-md-2 mb-2 mb-md-0">
                                    <small class="text-secondary d-md-none">قیمت:</small>
                                    <template v-if="order.final_price == order.total_price">
                                        <span class="fw-semibold">@{{ order.final_price.toLocaleString('en-US') }} تومان</span>
                                    </template>
                                    <template v-else>
                                        <span class="text-decoration-line-through text-muted me-1">
                                            @{{ order.total_price.toLocaleString('en-US') }}
                                        </span>
                                        <span class="badge bg-danger me-1">
                                            -%@{{ calculateDiscountPercentage(order.total_price, order.final_price) }}
                                        </span>
                                        <span class="fw-semibold">@{{ order.final_price.toLocaleString('en-US') }} تومان</span>
                                    </template>
                                </div>

                                <!-- دکمه مشاهده -->
                                <div class="col col-md-3 text-md-end w-100">
                                    <a class="btn btn-site w-100 w-md-auto" :href="order.url">
                                        <small>مشاهده سفارش</small>
                                    </a>
                                </div>
                            </div>

                            <!-- همان صفحه‌بندی قبلی؛ فقط اگر خواستی استایلش رو فیکس کن -->

                        </div>

                        <div class="custom-pagination" v-if="orders[currentTab].last_page > 1">
                            <span class="disabled" v-if="orders[currentTab].current_page === 1">
                                &laquo; قبلی
                            </span>
                            <a href="#" v-else
                                @click.prevent="fetchOrders(currentTab, orders[currentTab].current_page - 1)">
                                &laquo; قبلی
                            </a>

                            <template v-for="page in visiblePages" :key="page">
                                <span class="current" v-if="page === orders[currentTab].current_page">
                                    @{{ page }}
                                </span>
                                <a href="#" v-else @click.prevent="fetchOrders(currentTab, page)">
                                    @{{ page }}
                                </a>
                            </template>

                            <a href="#" v-if="orders[currentTab].current_page < orders[currentTab].last_page"
                                @click.prevent="fetchOrders(currentTab, orders[currentTab].current_page + 1)">
                                بعدی &raquo;
                            </a>
                            <span class="disabled" v-else>
                                بعدی &raquo;
                            </span>
                        </div>


                    </div>
                    <div style="height: 400px" class="text-center align-content-center" v-else>سفارشی برای نمایش وجود ندارد.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        new Vue({
            el: '#order-app',
            data: {
                currentTab: 'paid',
                loading: false,
                orders: {
                    paid: {
                        data: [],
                        current_page: 1,
                        last_page: 1,
                    },
                    sending: {
                        data: [],
                        current_page: 1,
                        last_page: 1,
                    },
                    delivered: {
                        data: [],
                        current_page: 1,
                        last_page: 1,
                    },
                },
            },
            mounted() {
                this.fetchOrders(this.currentTab, 1);
            },
            methods: {
                calculateDiscountPercentage(originalPrice, finalPrice) {
                    if (originalPrice <= 0) return 0;
                    const discount = ((originalPrice - finalPrice) / originalPrice) * 100;
                    return Math.round(discount);
                },
                changeTab(tab) {
                    this.currentTab = tab;
                    if (this.orders[tab].data.length === 0) {
                        this.fetchOrders(tab, 1);
                    }
                },
                fetchOrders(status, page) {
                    this.loading = true;
                    axios.get('{{ route('panel.get-order-list') }}', {
                            params: {
                                status,
                                page
                            }
                        })
                        .then(res => {
                            this.orders[status] = res.data;
                            this.loading = false;
                        })
                        .catch(() => {
                            new swal('خطا در دریافت سفارشات');
                            this.loading = false;
                        });
                }
            },
            computed: {
                visiblePages() {
                    const current = this.orders[this.currentTab].current_page;
                    const last = this.orders[this.currentTab].last_page;
                    const start = Math.max(1, current - 2);
                    const end = Math.min(last, current + 2);

                    const pages = [];
                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }
                    return pages;
                }
            }

        });
    </script>
@endsection
