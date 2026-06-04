@extends('layouts.site.master')
@section('title_seo', @$pro->title_seo ?? $pro->title)
@section('og_image', $pro->image)
@section('og_type', 'product')
@section('description_seo', $base_product->description_seo)
@section('css')
    <style>
        @media(max-width:992px) {
            .bottom-for-btn-shopping {
                padding-bottom: 6rem;
            }
        }
    </style>
    </script>
    <style scoped>
        .comment-box {
            border: 1px solid var(--border);
        }

        .rating {
            color: gold;
            margin-top: 4px;
        }

        .product-disable {
            opacity: 0.6;
            color: var(--description);
        }

        textarea,
        select {
            display: block;
            width: 100%;
            margin-bottom: 12px;
            padding: 8px;
        }

        button {
            padding: 8px 16px;
            background: #28a745;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        button[disabled] {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
@endsection
@section('menu-mobile')
    @include('layouts.site.blocks.menu-mobile-product')
@endsection
@section('content')
    <div id="product-box" class="product-box">
        <div class="container mt-3 d-lg-none px-sm-2">
            <nav aria-label="breadcrumb" class="w-100 overflow-x-auto px-sm-1">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">خانه</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/products') }}">همه محصولات</a></li>
                    @if (@$base_product->category->id)
                        <li class="breadcrumb-item"><a
                                href="{{ route('product-category.show', $base_product->category->url) }}">{{ @$base_product->category->title }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $base_product->title }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-lg-none position-relative container p-0 px-sm-2">
            <div class="swiper-container overflow-hidden" ref="mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" v-for="(img, index) in data_color.color_images" :key="index">
                        <img class="image-mobile w-100" :src="'{{ asset('uploads/product-image/large/') }}/' + img"
                            alt="">
                    </div>
                    <div v-if="!data_color.color_images.length" class="swiper-slide">
                        <img class="image-mobile w-100" src="{{ asset('site/img/not-found.png') }}" alt="">
                    </div>
                </div>
                <div class="swiper-pagination position-absolute" style="bottom: 15px;"></div>
            </div>
        </div>
        <div class="container p-sm-0">
            <div class="col-12 mt-3 px-0 px-sm-2 d-none d-lg-block">
                <nav aria-label="breadcrumb" class="w-100 overflow-x-auto mx-1">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">خانه</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/products') }}">همه محصولات</a></li>
                        @if (@$base_product->category->id)
                            <li class="breadcrumb-item"><a
                                    href="{{ route('product-category.show', $base_product->category->url) }}">{{ @$base_product->category->title }}</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $base_product->title }}</li>
                    </ol>
                </nav>
            </div>
            <div class="row w-100 m-0">
                <div class="d-none d-lg-flex" style="width: max-content;">
                    <div v-if="data_color.color_images.length"
                        class="d-flex flex-column align-items-center overflow-y-auto image-list">
                        <div class="pb-2" v-for="(image,index) in data_color.color_images"
                            @click="data_color.image_show_id = index" :key="index">
                            <img width="70px"
                                :class="'rounded ' + (data_color.image_show_id == index ?
                                    'border border-4 border-color-primary' :
                                    null)"
                                :src="'{{ asset('uploads/product-image/small/') }}/' + image" alt="">
                        </div>
                    </div>
                    <div v-else class="d-flex flex-column align-items-center overflow-y-auto image-list">
                        <div class="pb-2">
                            <img width="70px" class="rounded border border-4 border-color-primary"
                                src="{{ asset('site/img/not-found.png') }}" alt="">
                        </div>
                    </div>
                    <div class="image-box ms-2 border rounded-3 overflow-hidden">
                        <img v-if="data_color.color_images.length"
                            :src="'{{ asset('uploads/product-image/large/') }}/' + this.data_color.color_images[data_color
                                .image_show_id]"
                            alt="">
                        <img v-else class="rounded" src="{{ asset('site/img/not-found.png') }}" alt="">
                    </div>
                </div>
                <div class="col px-0 px-sm-2">
                    <h1 class="m-0 h5 pt-4">{{ $pro->base_product->title }} - رنگ @{{ findColor(data_color.color_id).title }} - سایز
                        @{{ findSize(size_id) ? findSize(size_id).name : null }}</h1>
                    <div class="pt-3">
                        <p class="mb-2 fw-semibold text-description">رنگ های محصول : </p>
                        <div class="d-flex flex-wrap gap-2">
                            <div class="" v-for="color in colors" :key="color.id">
                                <input type="radio" @change="changeProduct(color.id,size_id)"
                                    :checked="data_color.color_id == color.id" v-model="data_color.color_id"
                                    :value="color.id" class="btn-check" name="color_id" :id="'color_' + color.id">
                                <label
                                    :class="'btn btn-outline-secondary ' + (!colorStock(color.id) ? 'product-disable' : '')"
                                    :for="'color_' + color.id">
                                    <span class="btn p-2 me-1 border" :style="'background: ' + color.hex_code"></span>
                                    @{{ color.title }}
                                </label><br>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <p class="mb-2 fw-semibold text-description">سایز های محصول :
                            @if (strlen(@$base_product->size_model->guide))
                                <button class="btn p-0 m-0 text-primary fw-bold border-0" data-bs-toggle="modal"
                                    data-bs-target="#guideModal">( راهنمای سایز )</button>
                            @endif
                        </p>
                        @if (strlen(@$base_product->size_model->guide))
                            <div class="modal fade" id="guideModal" tabindex="-1" aria-labelledby="guideModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <p class="modal-title fw-bold" id="commentModalLabel">راهنمای سایز
                                                {{ @$base_product->size_model->title }}</p>
                                            <button type="button" style="scale: 0.8;" class="btn-close"
                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            {!! @$base_product->size_model->guide !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="d-flex flex-wrap gap-2">
                            <div class="" v-for="size in color_sizes" :key="size.id">
                                <input type="radio" @change="changeProduct(data_color.color_id,size.id)"
                                    :checked="size_id == size.id" v-model="size_id" :value="size.id"
                                    class="btn-check" name="size_id" :id="'size_' + size.id">
                                <label
                                    :class="'btn btn-outline-secondary px-3 py-1 ' + (findProduct(size.id).stock == 0 ?
                                        'product-disable' : '')"
                                    :for="'size_' + size.id">
                                    @{{ size.name }}
                                </label><br>
                            </div>
                        </div>
                        <div v-if="product"
                            class="btn-get-product d-flex justify-content-between justify-content-lg-start pt-lg-5">
                            <template v-if="product.stock">
                                <div class="">
                                    <button @click="addToBasket" class="btn btn-site px-4 py-2">
                                        <svg class="me-1 my-2" style="width: 24px;height: 24px;" width="28"
                                            height="28" viewBox="0 0 28 28" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4.67251 18.6667V4.66667H2.33917V2.33333H5.83917C6.14859 2.33333 6.44534 2.45625 6.66413 2.67504C6.88292 2.89383 7.00584 3.19058 7.00584 3.5V17.5H21.5168L23.8502 8.16667H9.33917V5.83333H25.3458C25.5232 5.83334 25.6982 5.87377 25.8576 5.95156C26.0169 6.02935 26.1565 6.14244 26.2656 6.28225C26.3747 6.42206 26.4505 6.5849 26.4872 6.75839C26.5239 6.93189 26.5206 7.11147 26.4775 7.2835L23.5608 18.9502C23.4976 19.2025 23.352 19.4264 23.1469 19.5864C22.9419 19.7464 22.6893 19.8333 22.4292 19.8333H5.83801C5.52859 19.8333 5.23184 19.7104 5.01305 19.4916C4.79426 19.2728 4.67251 18.9761 4.67251 18.6667ZM7.00467 26.8333C6.38583 26.8333 5.79234 26.5875 5.35476 26.1499C4.91717 25.7123 4.67134 25.1188 4.67134 24.5C4.67134 23.8812 4.91717 23.2877 5.35476 22.8501C5.79234 22.4125 6.38583 22.1667 7.00467 22.1667C7.62351 22.1667 8.217 22.4125 8.65459 22.8501C9.09217 23.2877 9.33801 23.8812 9.33801 24.5C9.33801 25.1188 9.09217 25.7123 8.65459 26.1499C8.217 26.5875 7.62351 26.8333 7.00467 26.8333ZM21.0047 26.8333C20.3858 26.8333 19.7923 26.5875 19.3548 26.1499C18.9172 25.7123 18.6713 25.1188 18.6713 24.5C18.6713 23.8812 18.9172 23.2877 19.3548 22.8501C19.7923 22.4125 20.3858 22.1667 21.0047 22.1667C21.6235 22.1667 22.217 22.4125 22.6546 22.8501C23.0922 23.2877 23.338 23.8812 23.338 24.5C23.338 25.1188 23.0922 25.7123 22.6546 26.1499C22.217 26.5875 21.6235 26.8333 21.0047 26.8333Z"
                                                fill="#ffffff"></path>
                                        </svg>
                                        افزودن به سبد
                                    </button>
                                </div>
                                <div class="ps-2 ms-1 align-self-center">
                                    <p class="m-0 fw-medium text-dark" style="font-size: 18px;"
                                        v-if="!product.discounted_price">
                                        @{{ product.price.toLocaleString('en-US') }} تومان
                                    </p>
                                    <div class="m-0 fw-medium text-end text-lg-start" style="font-size: 18px;" v-else>
                                        <p class="m-0 fw-medium">
                                            <del class="text-description h6" style="opacity: 0.6">
                                                @{{ product.price.toLocaleString('en-US') }}</del>
                                            <span class="bg-dark px-2 py-0 rounded-3"
                                                style="font-size: 14px">%@{{ calculateDiscountPercentage() }}</span>
                                        </p>
                                        <p class="text-dark m-0">@{{ product.discounted_price.toLocaleString('en-US') }} تومان</p>
                                    </div>
                                </div>
                            </template>
                            <div class="w-100" v-else>
                                <div class="btn btn-p-site w-100 d-lg-none py-3 text-dark border bg-body px-4 py-2">
                                    محصول ناموجود است
                                </div>
                                <div class="d-flex">
                                    <span class="btn btn-p-site d-none d-lg-block py-3 text-dark border bg-body px-4 py-2">
                                        محصول ناموجود است
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container product-taps mt-5">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            @if (count($base_product->specs ?? []))
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="specifications-tab" data-bs-toggle="tab"
                        data-bs-target="#specifications-tab-pane" type="button" role="tab"
                        aria-controls="specifications-tab-pane" aria-selected="true">مشخصات</button>
                </li>
            @endif
            @if (trim($base_product->description) !== '')
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ count($base_product->specs ?? []) ? '' : 'active' }}" id="description-tab"
                        data-bs-toggle="tab" data-bs-target="#description-tab-pane" type="button" role="tab"
                        aria-controls="description-tab-pane"
                        aria-selected="{{ count($base_product->specs ?? []) ? 'false' : 'true' }}">معرفی محصول</button>
                </li>
            @endif
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ trim($base_product->description) !== '' ? '' : 'active' }}" id="comment-tab"
                    data-bs-toggle="tab" data-bs-target="#comment-tab-pane" type="button" role="tab"
                    aria-controls="comment-tab-pane"
                    aria-selected="{{ trim($base_product->description) !== '' ? 'false' : 'true' }}">نظر کاربران
                    ( {{ $base_product->comments()->approved()->orderBy('id', 'desc')->count() }} )</button>
            </li>
        </ul>
        <div class="tab-content" id="myTabContent">
            @if (count($base_product->specs ?? []))
                <div class="tab-pane fade show active" id="specifications-tab-pane" role="tabpanel"
                    aria-labelledby="specifications-tab" tabindex="0">
                    @foreach ($base_product->specs ?? [] as $specs)
                        <div class="border-bottom d-flex py-2">
                            <small class="m-0 text-description py-1" style="width: 100px">
                                {{ @$specs['key'] }} :
                            </small>
                            <small class="m-0 fw-semibold py-1">
                                {{ @$specs['value'] }}
                            </small>
                        </div>
                    @endforeach
                </div>
            @endif

            @if (trim($base_product->description) !== '')
                <div class="tab-pane fade {{ count($base_product->specs ?? []) ? '' : 'show active' }} description pt-3"
                    id="description-tab-pane" role="tabpanel" aria-labelledby="description-tab" tabindex="0">
                    {!! $base_product->description !!}</div>
            @endif
            <div class="tab-pane fade {{ trim($base_product->description) !== '' ? '' : 'show active' }}"
                id="comment-tab-pane" role="tabpanel" aria-labelledby="comment-tab" tabindex="0">
                <div class="row w-100 m-0 mt-3" id="product-comments">
                    <div class="col d-none d-lg-block ps-0" style="max-width: 340px">
                        <form @submit.prevent="submitComment(false)"
                            class="bg-white border w-100 rounded-3 p-3 position-sticky" style="top: 140px">
                            <textarea v-model="form.comment" placeholder="نظر خود را بنویسید ...." class="form-control" name="comment"
                                rows="4"></textarea>
                            <hr />
                            <div>
                                <small class="fw-bold pb-3 text-start">از کیفیت این محصول چقدر رضایت دارید؟</small>
                                <div class="rating text-center pt-1">
                                    <input type="radio" id="star5" value="5" v-model="form.rating"
                                        name="rating" />
                                    <label for="star5" title="5">5</label>

                                    <input type="radio" id="star4" value="4" v-model="form.rating"
                                        name="rating" />
                                    <label for="star4" title="4">4</label>

                                    <input type="radio" id="star3" value="3" v-model="form.rating"
                                        name="rating" />
                                    <label for="star3" title="3">3</label>

                                    <input type="radio" id="star2" value="2" v-model="form.rating"
                                        name="rating" />
                                    <label for="star2" title="2">2</label>

                                    <input type="radio" id="star1" value="1" v-model="form.rating"
                                        name="rating" />
                                    <label for="star1" title="1">1</label>
                                </div>
                            </div>

                            <hr />

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="fw-bold">محصول را پیشنهاد میکنید ؟</small>
                                <div class="d-flex gap-2">
                                    <div>
                                        <input id="recommended-yes" type="radio" value="1"
                                            v-model="form.recommended" name="recommended" class="recommended" />
                                        <label for="recommended-yes" class="rounded-1 border bg-body p-2">
                                            <i class="bi bi-hand-thumbs-up icon-lighter d-flex p-0 m-0"></i>
                                            <i class="bi bi-hand-thumbs-up-fill d-none icon-bold p-0 m-0"></i>
                                        </label>

                                        <input id="recommended-no" type="radio" value="0"
                                            v-model="form.recommended" class="recommended" name="recommended" />
                                        <label for="recommended-no" class="rounded-1 border bg-body p-2">
                                            <i class="bi bi-hand-thumbs-down icon-lighter d-flex p-0 m-0"></i>
                                            <i class="bi bi-hand-thumbs-down-fill d-none icon-bold p-0 m-0"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <hr />

                            <button type="submit" :disabled="loading" class="btn w-100 m-0 px-3 btn-site border-0">
                                <i class="bi bi-chat-dots-fill me-1"></i>
                                @{{ loading ? 'در حال ارسال...' : 'ثبت نظر' }}
                            </button>

                            <div v-if="!isLoggedIn"
                                class="position-absolute w-100 top-0 bottom-0 end-0 start-0 text-center rounded-3 z-1 justify-content-center d-flex flex-column"
                                style="background: rgba(255, 255, 255, 0.89)">
                                <span class="px-3 mb-3 fw-bold">برای ثبت نظر وارد حساب کاربری خود شوید</span>
                                <div class=""><a href="{{ route('auth.show') }}" class="btn btn-site">
                                        ورود / ثبت نام
                                    </a></div>
                            </div>
                        </form>
                    </div>
                    <div class="col d-none d-lg-block pe-0">
                        <!-- لیست نظرات -->
                        <div v-if="comments.data.length">
                            <div v-for="comment in comments.data" :key="comment.id"
                                class="comment-box mb-2 p-3 rounded-3 bg-white">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex gap-2 mb-2">
                                        <span v-if="comment.recommended == 1"
                                            class="rounded-1 btn btn-outline-success p-2 align-self-center">
                                            <i class="bi bi-hand-thumbs-up icon-lighter d-flex p-0 m-0"></i>
                                        </span>
                                        <span v-else-if="comment.recommended == 0 && comment.recommended !== null"
                                            class="rounded-1 btn btn-outline-danger p-2 align-self-center">
                                            <i class="bi bi-hand-thumbs-down icon-lighter d-flex p-0 m-0"></i>
                                        </span>
                                        <p class="fw-bold align-self-center mb-0">@{{ comment.user ? comment.user.name : '' }} <small
                                                class="text-description fw-normal">- @{{ formatDate(comment.created_at) }}</small></p>
                                    </div>
                                    <div v-if="comment.rate" class="rate">
                                        <span v-for="star in comment.rate" :key="star">⭐</span>
                                    </div>
                                </div>
                                <p class="content mb-0">@{{ comment.comment }}</p>
                                <p v-if="(comment.reply ?? '').trim().length" class="content mb-0 mt-3"><small
                                        class="fw-bold text-primary">پاسخ مدیر : </small> @{{ comment.reply }} </p>
                            </div>
                        </div>
                        <div v-else>
                            <p>هیچ نظری ثبت نشده است.</p>
                        </div>
                        <div class="custom-pagination" v-if="comments.last_page > 1">
                            <span class="disabled" v-if="comments.current_page === 1">
                                &laquo; قبلی
                            </span>
                            <a href="#" v-else @click.prevent="fetchComments(comments.current_page - 1)">
                                &laquo; قبلی
                            </a>

                            <template v-for="page in visiblePages" :key="page">
                                <span class="current" v-if="page === comments.current_page">
                                    @{{ page }}
                                </span>
                                <a href="#" v-else @click.prevent="fetchComments(page)">
                                    @{{ page }}
                                </a>
                            </template>

                            <a href="#" v-if="comments.current_page < comments.last_page"
                                @click.prevent="fetchComments(comments.current_page + 1)">
                                بعدی &raquo;
                            </a>
                            <span class="disabled" v-else>
                                بعدی &raquo;
                            </span>
                        </div>
                    </div>
                    <div class="col-12 d-lg-none p-0">
                        <form @submit.prevent="submitComment(true)" class="modal fade" id="commentModal" tabindex="-1"
                            aria-labelledby="commentModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen-lg-down">
                                <div class="modal-content">
                                    <div class="modal-header position-relative z-2">
                                        <p class="modal-title fw-bold" id="commentModalLabel">افزودن نظر</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <textarea v-model="form.comment" placeholder="نظر خود را بنویسید ...." class="form-control" name="comment"
                                            rows="4"></textarea>

                                        <hr />

                                        <div>
                                            <small class="fw-bold pb-3 text-start">از کیفیت این محصول چقدر رضایت
                                                دارید؟</small>
                                            <div class="rating text-center pt-1">
                                                <input type="radio" id="star5" value="5"
                                                    v-model="form.rating" name="rating" />
                                                <label for="star5" title="5">5</label>

                                                <input type="radio" id="star4" value="4"
                                                    v-model="form.rating" name="rating" />
                                                <label for="star4" title="4">4</label>

                                                <input type="radio" id="star3" value="3"
                                                    v-model="form.rating" name="rating" />
                                                <label for="star3" title="3">3</label>

                                                <input type="radio" id="star2" value="2"
                                                    v-model="form.rating" name="rating" />
                                                <label for="star2" title="2">2</label>

                                                <input type="radio" id="star1" value="1"
                                                    v-model="form.rating" name="rating" />
                                                <label for="star1" title="1">1</label>
                                            </div>
                                        </div>

                                        <hr />

                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="fw-bold">محصول را پیشنهاد میکنید ؟</small>
                                            <div class="d-flex gap-2">
                                                <div>
                                                    <input id="recommended-yes" type="radio" value="1"
                                                        v-model="form.recommended" name="recommended"
                                                        class="recommended" />
                                                    <label for="recommended-yes" class="rounded-1 border bg-body p-2">
                                                        <i class="bi bi-hand-thumbs-up icon-lighter d-flex p-0 m-0"></i>
                                                        <i class="bi bi-hand-thumbs-up-fill d-none icon-bold p-0 m-0"></i>
                                                    </label>

                                                    <input id="recommended-no" type="radio" value="0"
                                                        v-model="form.recommended" class="recommended"
                                                        name="recommended" />
                                                    <label for="recommended-no" class="rounded-1 border bg-body p-2">
                                                        <i class="bi bi-hand-thumbs-down icon-lighter d-flex p-0 m-0"></i>
                                                        <i
                                                            class="bi bi-hand-thumbs-down-fill d-none icon-bold p-0 m-0"></i>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <hr />
                                        <div v-if="!isLoggedIn"
                                            class="position-fixed w-100 top-0 bottom-0 end-0 start-0 text-center rounded-3 z-1 justify-content-center d-flex flex-column"
                                            style="background: rgba(255, 255, 255, 0.89)">
                                            <span class="px-3 mb-3 fw-bold">برای ثبت نظر وارد حساب کاربری خود
                                                شوید</span>
                                            <div class=""><a href="{{ route('auth.show') }}" class="btn btn-site">
                                                    ورود / ثبت نام
                                                </a></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" :disabled="loading"
                                            class="btn w-100 m-0 px-3 btn-site border-0">
                                            <i class="bi bi-chat-dots-fill me-1"></i>
                                            @{{ loading ? 'در حال ارسال...' : 'ثبت نظر' }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @if ($base_product->comments()->where('status', 'approved')->count())
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <p class="fw-bold m-0">نظر کاربران <span class="fw-medium">(
                                        {{ $base_product->comments()->approved()->orderBy('id', 'desc')->count() }}
                                        )</span>
                                </p>

                                <!-- Button trigger modal -->
                                <button type="button" style="height: max-content"
                                    class="btn m-0 p-0 border-0 text-primary fw-bold" data-bs-toggle="modal"
                                    data-bs-target="#commentModal">
                                    <svg width="24" height="24" style="width: 22px;height: 22px"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                            fill="var(--primary)" />
                                    </svg>
                                    افزودن نظر
                                </button>
                            </div>
                            <div class="swiper CommentSwiper mt-3">
                                <div class="swiper-wrapper">
                                    @foreach ($base_product->comments()->where('status', 'approved')->with(['user:id,name'])->latest()->limit(4)->get() as $comment)
                                        <div class="swiper-slide comment-box p-3 bg-body rounded-3 d-flex flex-column justify-content-between"
                                            style="width:  300px;min-height: 180px">
                                            <div class="">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="">
                                                        <p class="fw-bold align-self-center mb-0">
                                                            {{ @$comment->user->name }}
                                                        </p>
                                                        <small class="text-description fw-normal">زمان انتشار :
                                                            {{ $comment->relative_created_at }}</small>
                                                    </div>
                                                    @if ($comment->rate)
                                                        <div class="rate fw-bold">
                                                            {{ $comment->rate }}⭐
                                                        </div>
                                                    @endif
                                                </div>
                                                <p class="content mb-0 pt-2">{{ $comment->comment }}</p>
                                                @if (trim($comment->reply) !== '')
                                                    <p class="content mb-0 mt-2"><small class="fw-bold text-primary">پاسخ
                                                            مدیر
                                                            : </small> {{ $comment->reply }} </p>
                                                @endif
                                            </div>
                                            @if ($comment->recommended == 1)
                                                <p class="text-success d-flex gap-2 m-0 fw-bold mt-2">
                                                    <i
                                                        class="bi bi-hand-thumbs-up-fill d-flex p-0 m-0 align-self-center"></i>
                                                    <small>محصول را پیشنهاد میکنم</small>
                                                </p>
                                            @elseif($comment->recommended == 0 && $comment->recommended !== null)
                                                <p class="text-danger d-flex gap-2 m-0 fw-bold mt-2">
                                                    <i
                                                        class="bi bi-hand-thumbs-down-fill d-flex p-0 m-0 align-self-center"></i>
                                                    <small>محصول را پیشنهاد نمی کنم</small>
                                                </p>
                                            @else
                                                <p class="m-0"></p>
                                            @endif
                                        </div>
                                    @endforeach
                                    <div class="swiper-slide h-100 comment-box p-3 bg-white rounded-3 d-flex flex-column justify-content-center"
                                        style="min-height: 180px;width: 100px;">
                                        <button type="button" class="btn fw-medium border-0 m-0 p-0 w-100 h-100"
                                            data-bs-toggle="modal" data-bs-target="#CommentList">
                                            مشاهده <br>
                                            همه
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="border rounded-3 p-3">
                                <p class="fw-semibold mb-0">نظرت برای ما ارزشمنده !</p>
                                <small class="text-description ">نظرت درباره این محصول رو بگو</small>
                                <button type="button" style="height: max-content" class="btn btn-site w-100 mt-3"
                                    data-bs-toggle="modal" data-bs-target="#commentModal">
                                    <svg width="24" height="24" style="width: 22px;height: 22px"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                            fill="#fff" />
                                    </svg>
                                    افزودن نظر
                                </button>
                            </div>
                        @endif
                        <div class="modal fade" id="CommentList" tabindex="-1" aria-labelledby="CommentListLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen-lg-down">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <p class="modal-title fw-bold" id="CommentListLabel">نظر کاربران <span
                                                class="fw-medium">(
                                                {{ $base_product->comments()->approved()->orderBy('id', 'desc')->count() }}
                                                )</span>
                                        </p>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div v-if="comments.data.length">
                                            <div v-for="comment in comments.data" :key="comment.id"
                                                class="comment-box mb-2 p-3 rounded-3 bg-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="d-flex gap-2 mb-2">
                                                        <span v-if="comment.recommended == 1"
                                                            class="rounded-1 btn btn-outline-success p-2 align-self-center">
                                                            <i
                                                                class="bi bi-hand-thumbs-up icon-lighter d-flex p-0 m-0"></i>
                                                        </span>
                                                        <span
                                                            v-else-if="comment.recommended == 0 && comment.recommended !== null"
                                                            class="rounded-1 btn btn-outline-danger p-2 align-self-center">
                                                            <i
                                                                class="bi bi-hand-thumbs-down icon-lighter d-flex p-0 m-0"></i>
                                                        </span>
                                                        <p class="fw-bold align-self-center mb-0">@{{ comment.user ? comment.user.name : '' }}
                                                            <small class="text-description fw-normal">-
                                                                @{{ formatDate(comment.created_at) }}</small>
                                                        </p>
                                                    </div>
                                                    <div v-if="comment.rate" class="rate fw-bold text-dark">
                                                        @{{ comment.rate }}⭐
                                                    </div>
                                                </div>
                                                <p class="content mb-0 mt-2">@{{ comment.comment }}</p>
                                                <p v-if="(comment.reply ?? '').trim().length" class="content mb-0 mt-3">
                                                    <small class="fw-bold text-primary">پاسخ مدیر : </small>
                                                    @{{ comment.reply }}
                                                </p>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <p>هیچ نظری ثبت نشده است.</p>
                                        </div>
                                        <div class="custom-pagination" v-if="comments.last_page > 1">
                                            <span class="disabled" v-if="comments.current_page === 1">
                                                &laquo; قبلی
                                            </span>
                                            <a href="#" v-else
                                                @click.prevent="fetchComments(comments.current_page - 1)">
                                                &laquo; قبلی
                                            </a>

                                            <template v-for="page in visiblePages" :key="page">
                                                <span class="current" v-if="page === comments.current_page">
                                                    @{{ page }}
                                                </span>
                                                <a href="#" v-else @click.prevent="fetchComments(page)">
                                                    @{{ page }}
                                                </a>
                                            </template>

                                            <a href="#" v-if="comments.current_page < comments.last_page"
                                                @click.prevent="fetchComments(comments.current_page + 1)">
                                                بعدی &raquo;
                                            </a>
                                            <span class="disabled" v-else>
                                                بعدی &raquo;
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
@section('footer-site')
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
        const product = new Vue({
            el: "#product-box",
            data: {
                colors: @json($colors),
                sizes: @json($sizes),
                images: @json($images),
                products: @json($products),
                product: null,
                data_color: {
                    color_id: {{ $pro->color_id }},
                    color_images: [],
                    image_show_id: null,
                },
                size_id: {{ $pro->size_id }},
                color_sizes: [],
            },
            methods: {
                changeProduct(color_id, size_id) {
                    this.changeColor(color_id);
                    this.changeListSize(size_id);
                    this.product = this.findProduct(this.size_id)
                    this.changeUrl();
                    this.initSwiper();
                },
                colorStock(id) {
                    let list = [...this.products];
                    list = list.filter(item => item.color_id == id);
                    list = list.filter(item => item.stock > 0);
                    return list.length ? true : false;
                },
                calculateDiscountPercentage(id) {
                    originalPrice = this.product.price;
                    finalPrice = this.product.discounted_price;
                    if (originalPrice <= 0) return 0;
                    const discount = ((originalPrice - finalPrice) / originalPrice) * 100;
                    return Math.round(discount);
                },
                changeColor(id) {
                    this.data_color.color_images = this.images[id] ?? [];
                    this.data_color.image_show_id = 0;
                },
                initSwiper() {
                    this.$nextTick(() => {
                        if (this.swiper) {
                            this.swiper.destroy(true, true); // destroy قبلی
                        }
                        this.swiper = new Swiper(this.$refs.mySwiper, {
                            slidesPerView: 1,
                            spaceBetween: 0,
                            pagination: {
                                el: '.swiper-pagination',
                                clickable: true,
                            },
                        });
                    });
                },
                changeListSize(id) {
                    this.color_sizes = [];
                    this.sizes.forEach(size => {
                        if (this.findProduct(size.id)) {
                            this.color_sizes.push(size);
                        }
                    });
                    if (!this.findProduct(id)) {
                        this.size_id = this.color_sizes.find(item => true).id;
                    }
                },
                findColor(id) {
                    return this.colors.find(item => item.id == id);
                },
                findSize(id) {
                    return this.sizes.find(item => item.id == id);
                },
                findProduct(size_id) {
                    let product = this.products.find(item => (item.color_id == this.data_color.color_id && item
                        .size_id == size_id));
                    return product;
                },
                changeUrl() {
                    let product = this.product;
                    if (product) {
                        history.replaceState({}, product.title,
                            `${'{{ url('') }}'}/product/${product.id}/${product.title}`);
                    }
                },
                addToBasket() {
                    if (!this.product) {
                        alert("محصول نامعتبر است.");
                        new swal("خطا", "محصول نامعتبر است", "error")
                        return;
                    }
                    axios.post("{{ route('basket.add-item') }}", {
                            product_id: this.product.id,
                        })
                        .then(response => {
                            swal.fire({
                                title: 'محصول با موفقیت اضافه شد!',
                                text: 'می‌خوای بری به سبد خرید یا به خرید ادامه بدی؟',
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: 'برو به سبد خرید',
                                cancelButtonText: 'ادامه خرید',
                                reverseButtons: true
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = '{{ route('basket.show') }}';
                                }
                            });
                            let countElement = document.querySelectorAll("#basket-count");
                            document.querySelectorAll("#basket-count").forEach(countElement => {
                                countElement.innerText = Number(countElement.innerText.trim()) + 1;
                            })
                        }).catch(error => {
                            if (error.response && error.response.status === 400) {
                                new swal("هشدار", error.response.data.message, "warning");
                            } else {
                                new swal("خطا", "خطایی در افزودن رخ داده", "error");
                            }
                        });
                }

            },
            mounted() {
                this.changeProduct(this.data_color.color_id, this.size_id);
            },
        })
    </script>

    <script>
        const productComments = new Vue({
            el: "#product-comments",
            data: {
                productId: {{ $base_product->id }},
                isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
                comments: {
                    data: [],
                    current_page: 1,
                    last_page: 1,
                },
                visiblePages: [],
                form: {
                    comment: '',
                    rating: '',
                    recommended: '',
                },
                loading: false,
            },
            mounted() {
                this.fetchComments();
            },
            methods: {
                fetchComments(page = 1) {
                    axios.get(`/products/${this.productId}/comments?page=${page}`)
                        .then((res) => {
                            this.comments = res.data;
                            this.updateVisiblePages();
                        })
                        .catch(() => {
                            new swal('خطا', "خطا در دریافت نظرات", 'error');
                        });
                },

                updateVisiblePages() {
                    const pages = [];
                    const total = this.comments.last_page;
                    const current = this.comments.current_page;
                    const max = 5; // حداکثر تعداد صفحه‌ای که نمایش بدیم

                    let start = Math.max(1, current - Math.floor(max / 2));
                    let end = Math.min(total, start + max - 1);

                    if (end - start < max - 1) {
                        start = Math.max(1, end - max + 1);
                    }

                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }

                    this.visiblePages = pages;
                },
                submitComment(isMobile = false) {
                    if (this.loading) return;

                    if (!this.form.comment || !this.form.comment.trim()) {
                        new swal('اخطار', 'لطفا نظر خود را وارد کنید', 'warning');
                        return;
                    }

                    this.loading = true;


                    // دقت کن که recommended و rating الان رشته هستن، میخوای عدد بفرستی می‌تونی تبدیل کنی
                    const payload = {
                        comment: this.form.comment,
                        rate: parseInt(this.form.rating), // تبدیل رشته به عدد
                        recommended: this.form.recommended,
                    };

                    axios
                        .post(`/products/${this.productId}/comment/add`, payload)
                        .then(() => {
                            this.form.comment = '';
                            this.form.rating = '';
                            this.form.recommended = '';
                            if (isMobile) {
                                const modalEl = document.getElementById('commentModal');
                                const modalInstance = bootstrap.Modal.getInstance(modalEl);
                                modalInstance.hide();
                            }
                            new swal('موفق', "نظر شما با موفقیت ثبت شد و پس از تایید نمایش داده می‌شود",
                                'success');
                            this.fetchComments();
                        })
                        .catch(() => {
                            new swal('خطا', "خطا در ارسال نظر", 'error');
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },
                formatDate(dateStr) {
                    const now = new Date();
                    const past = new Date(dateStr);
                    const diffInSeconds = Math.floor((now - past) / 1000);

                    if (diffInSeconds < 60)
                        return `${diffInSeconds} ثانیه پیش`;

                    const diffInMinutes = Math.floor(diffInSeconds / 60);
                    if (diffInMinutes < 60)
                        return `${diffInMinutes} دقیقه پیش`;

                    const diffInHours = Math.floor(diffInMinutes / 60);
                    if (diffInHours < 24)
                        return `${diffInHours} ساعت پیش`;

                    const diffInDays = Math.floor(diffInHours / 24);
                    if (diffInDays < 7)
                        return `${diffInDays} روز پیش`;

                    const diffInWeeks = Math.floor(diffInDays / 7);
                    if (diffInWeeks < 4)
                        return `${diffInWeeks} هفته پیش`;

                    const diffInMonths = Math.floor(diffInDays / 30);
                    if (diffInMonths < 12)
                        return `${diffInMonths} ماه پیش`;

                    const diffInYears = Math.floor(diffInDays / 365);
                    return `${diffInYears} سال پیش`;
                }
            },
        });
    </script>
    <script>
        const swiper = new Swiper(".CommentSwiper", {
            spaceBetween: 12,
            slidesPerView: 'auto',
        });
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Product",
      "name": "{{ $pro->title }}",
      "image": "{{ $pro->image }}",
      "description": "{{ $base_product->description_seo }}",
      "sku": "{{ $pro->id }}",
      "offers": {
        "@type": "Offer",
        "url": "{{ route('product.show', ['id' => $pro->id, 'title' => $pro->title]) }}",
        "priceCurrency": "IRR",
        "price": "{{ ($pro->discounted_price ? $pro->discounted_price : $pro->price) * 10 }}",  // قیمت
        "availability": "https://schema.org/{{ $pro->remaining_stock ? 'InStock' : 'OutOfStock' }}",
        "seller": {
          "@type": "Organization",
          "name": "فروشگاه آنلاین کتان مد"
        }
      },
      "variants": [
        @foreach ($base_product->products as $key => $item)
        {
          "@type": "Product",
          "name": "{{ $item->title }}",
          "sku": "{{ $item->id }}",
          "offers": {
            "@type": "Offer",
            "price": "{{ ($item->discounted_price ? $item->discounted_price : $item->price) * 10 }}",
            "priceCurrency": "IRR",
            "availability": "https://schema.org/{{ $item->remaining_stock ? 'InStock' : 'OutOfStock' }}"
          }
        }
        @if(!$loop->last),@endif
        @endforeach
      ]
    }
    </script>

@endsection
