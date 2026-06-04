@extends('layouts.site.master')
@section('css')
    <style>
        @media(max-width : 576px) {
            .container-slider {
                padding: 0px !important;
            }
        }
    </style>
@endsection

@section('menu-mobile')
    @include('layouts.site.blocks.menu-mobile-home')
@endsection
@section('content')
    @if (count($sliders))
        <div class="container position-relative container-slider mt-sm-4">
            <div class="swiper swiper-sliders">
                <div class="swiper-wrapper">
                    @foreach ($sliders as $slider)
                        <a href="{{ $slider->link }}" class="swiper-slide">
                            <img class="w-100 d-none d-lg-block rounded-3" src="{{ $slider->get_image() }}"
                                alt="{{ $slider->title }}">
                            <img class="w-100 d-lg-none" src="{{ $slider->get_image_mobile() ?? $slider->get_image() }}"
                                alt="{{ $slider->title }}">
                        </a>
                    @endforeach
                </div>
                <div class="swiper-pagination position-absolute" style="bottom: 10px;"></div>
            </div>
        </div>
    @endif
    <div class="container pb-lg-4">
        @foreach ($categories as $category)
            @if ($category->products()->count())
            <div class="mt-4 pt-2">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1">
                    <p class="m-0 fw-semibold">{{ $category->title }}</p>
                    <a class="fw-bold text-primary d-flex gap-1 align-items-center" href="{{ route('product-category.show', $category->url) }}">
                        <small>مشاهده همه</small>
                        <i class="bi bi-chevron-left fw-bold d-flex m-0 p-0 align-self-center"></i>
                    </a>
                </div>
                <div class="swiper swiper-products swiper-{{ $category->id }}">
                    <div class="swiper-wrapper" style="padding: 1px">
                        @foreach ($category->products()->orderBy("id","desc")->take(5)->get() as $product)
                            <a href="{{ route('product.show', $product->id) }}" class="swiper-slide">
                                <div class="product-item bg-white rounded-3 p-0 p-sm-2 border">
                                    <div class="position-relative">
                                        <img class="rounded-2 mb-2 w-100" src="{{ $product->get_image() }}"
                                            alt="{{ $product->title }}" />
                                        @if (!$product->stock)
                                            <span
                                                class="badge bg-danger position-absolute bottom-0 start-0 mb-3 ms-2 rounded-1">ناموجود</span>
                                        @endif
                                    </div>
                                    <div class="px-sm-1 d-flex justify-content-between flex-column">
                                        <h3 class="h6 fw-medium my-1 mb-sm-2 text-black">{{ $product->title }}</h3>
                                        @if (!$product->discounted_price)
                                            <p class="m-0 text-success mt-1 mb-sm-1 fw-bold text-sm-end">
                                                {{ number_format($product->price) }}
                                                تومان
                                            </p>
                                        @else
                                            <p class="m-0 text-success mt-1 mb-sm-1 fw-bold text-sm-end" v-else><del
                                                    class="text-description">{{ number_format($product->price) }}</del> -
                                                {{ number_format($product->discounted_price) }} تومان
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
@endsection
@section('footer-site')
    @include('layouts.site.blocks.footer')
    @include('layouts.site.blocks.bottom-mobile-sidebar')
@endsection
@section('script')
    <script src="{{ asset('site/js/validations.js') }}"></script>
    <script src="{{ asset('site/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
    <script>
        new Swiper('.swiper-sliders', {
            slidesPerView: 1,
            spaceBetween: 0,
            autoplay: {
                delay: 2500, // هر چند میلی‌ثانیه یه بار حرکت کنه
                disableOnInteraction: false, // کاربر دست زد، ادامه بده
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
        document.querySelectorAll('.swiper-products').forEach((el) => {
            new Swiper(el, {
                slidesPerView: 1.8,
                spaceBetween: 12,
                breakpoints: {
                    576: {
                        slidesPerView: 2,
                    },
                    772: {
                        slidesPerView: 3,
                    },
                    992: {
                        slidesPerView: 4,
                    },
                    1200: {
                        slidesPerView: 5,
                    },
                }

            });
        });
    </script>
@endsection
