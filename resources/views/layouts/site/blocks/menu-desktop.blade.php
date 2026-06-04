<div class="menu d-none d-lg-block py-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex gap-5 align-items-center col">
                <a href="{{ url("/") }}">
                    <img height="18px" src="{{ asset('uploads/setting/'.@$setting::getValue('logo')) }}" alt="">
                </a>
                <div class="search col-7" id="search-vue">
                    <div class="position-relative">
                        <input @input="search" v-model="text" class="form-control shadow-none"
                            placeholder="دنبال چه محصولی میگردی ؟" />
                        <button v-if="!isOpenSection"
                            class="btn border-0 p-0 m-0 position-absolute top-50 translate-middle-y end-0 pe-3">
                            <svg width="24" height="24" style="scale: 0.8" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M21 21L16.657 16.657M16.657 16.657C17.3998 15.9141 17.9891 15.0322 18.3912 14.0615C18.7932 13.0909 19.0002 12.0506 19.0002 11C19.0002 9.9494 18.7932 8.90908 18.3912 7.93845C17.9891 6.96782 17.3998 6.08589 16.657 5.343C15.9141 4.60011 15.0321 4.01082 14.0615 3.60877C13.0909 3.20673 12.0506 2.99979 11 2.99979C9.94936 2.99979 8.90905 3.20673 7.93842 3.60877C6.96779 4.01082 6.08585 4.60011 5.34296 5.343C3.84263 6.84333 2.99976 8.87821 2.99976 11C2.99976 13.1218 3.84263 15.1567 5.34296 16.657C6.84329 18.1573 8.87818 19.0002 11 19.0002C13.1217 19.0002 15.1566 18.1573 16.657 16.657Z"
                                    stroke="#626262" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button v-else @click="closeSearch"
                            class="btn border-0 p-0 m-0 position-absolute top-50 translate-middle-y end-0 pe-3">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M18.3 5.70998C18.2075 5.61728 18.0976 5.54373 17.9766 5.49355C17.8556 5.44337 17.7259 5.41754 17.595 5.41754C17.464 5.41754 17.3343 5.44337 17.2134 5.49355C17.0924 5.54373 16.9825 5.61728 16.89 5.70998L12 10.59L7.10998 5.69998C7.0174 5.6074 6.90749 5.53396 6.78652 5.48385C6.66556 5.43375 6.53591 5.40796 6.40498 5.40796C6.27405 5.40796 6.1444 5.43375 6.02344 5.48385C5.90247 5.53396 5.79256 5.6074 5.69998 5.69998C5.6074 5.79256 5.53396 5.90247 5.48385 6.02344C5.43375 6.1444 5.40796 6.27405 5.40796 6.40498C5.40796 6.53591 5.43375 6.66556 5.48385 6.78652C5.53396 6.90749 5.6074 7.0174 5.69998 7.10998L10.59 12L5.69998 16.89C5.6074 16.9826 5.53396 17.0925 5.48385 17.2134C5.43375 17.3344 5.40796 17.464 5.40796 17.595C5.40796 17.7259 5.43375 17.8556 5.48385 17.9765C5.53396 18.0975 5.6074 18.2074 5.69998 18.3C5.79256 18.3926 5.90247 18.466 6.02344 18.5161C6.1444 18.5662 6.27405 18.592 6.40498 18.592C6.53591 18.592 6.66556 18.5662 6.78652 18.5161C6.90749 18.466 7.0174 18.3926 7.10998 18.3L12 13.41L16.89 18.3C16.9826 18.3926 17.0925 18.466 17.2134 18.5161C17.3344 18.5662 17.464 18.592 17.595 18.592C17.7259 18.592 17.8556 18.5662 17.9765 18.5161C18.0975 18.466 18.2074 18.3926 18.3 18.3C18.3926 18.2074 18.466 18.0975 18.5161 17.9765C18.5662 17.8556 18.592 17.7259 18.592 17.595C18.592 17.464 18.5662 17.3344 18.5161 17.2134C18.466 17.0925 18.3926 16.9826 18.3 16.89L13.41 12L18.3 7.10998C18.68 6.72998 18.68 6.08998 18.3 5.70998Z"
                                    fill="red" />
                            </svg>
                        </button>
                        <div v-if="isOpenSection" class="search-content px-3">
                            <div v-if="isLoading"
                                class="d-flex w-100 h-100 justify-content-center align-items-center">
                                <span class="loader"></span>
                            </div>
                            <div v-else class="">
                                <template v-if="products.length" class="">
                                    <a v-for="(product,index) in products" :key="index"
                                        class="border-bottom py-2 d-flex align-items-center justify-content-between"
                                        :href="'{{ url('product') }}/' + product.id + '/' + product.title">
                                        <div class="d-flex gap-3 align-items-center py-2">
                                            <div class="">
                                                <img :src="product.image" width="50px" class="rounded">
                                            </div>
                                            <div class="">
                                                <p class="m-0 pb-1 text-black">@{{ product.title }}</p>
                                                <p class="m-0 fw-medium text-success"
                                                    v-if="!product.discounted_price">@{{
                                                    product.price.toLocaleString('en-US') }} تومان
                                                </p>
                                                <p class="m-0 fw-medium text-success" v-else><del
                                                        class="text-danger">@{{
                                                        product.price.toLocaleString('en-US') }}</del> -
                                                    @{{ product.discounted_price.toLocaleString('en-US') }} تومان
                                                </p>
                                            </div>
                                        </div>
                                        <div class="pe-3 d-none d-xl-block">
                                            <svg style="scale: 0.7;" width="24" height="24" viewBox="0 0 24 24"
                                                fill="var(--primary)" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2.89954 12H20.8995M2.89954 12L8.89954 18M2.89954 12L8.89954 6"
                                                    stroke="var(--primary)" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </a>
                                </template>
                                <div v-else class="text-center">
                                    <img src="{{ asset('site/img/empty-list.jpg') }}" width="240px" alt="">
                                    <p class="color-description text-center p-0">محصولی یافت نشد !</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex">
                <a href="{{ route("basket.show") }}" class="btn btn-basket-menu me-2 position-relative">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M4.67251 18.6667V4.66667H2.33917V2.33333H5.83917C6.14859 2.33333 6.44534 2.45625 6.66413 2.67504C6.88292 2.89383 7.00584 3.19058 7.00584 3.5V17.5H21.5168L23.8502 8.16667H9.33917V5.83333H25.3458C25.5232 5.83334 25.6982 5.87377 25.8576 5.95156C26.0169 6.02935 26.1565 6.14244 26.2656 6.28225C26.3747 6.42206 26.4505 6.5849 26.4872 6.75839C26.5239 6.93189 26.5206 7.11147 26.4775 7.2835L23.5608 18.9502C23.4976 19.2025 23.352 19.4264 23.1469 19.5864C22.9419 19.7464 22.6893 19.8333 22.4292 19.8333H5.83801C5.52859 19.8333 5.23184 19.7104 5.01305 19.4916C4.79426 19.2728 4.67251 18.9761 4.67251 18.6667ZM7.00467 26.8333C6.38583 26.8333 5.79234 26.5875 5.35476 26.1499C4.91717 25.7123 4.67134 25.1188 4.67134 24.5C4.67134 23.8812 4.91717 23.2877 5.35476 22.8501C5.79234 22.4125 6.38583 22.1667 7.00467 22.1667C7.62351 22.1667 8.217 22.4125 8.65459 22.8501C9.09217 23.2877 9.33801 23.8812 9.33801 24.5C9.33801 25.1188 9.09217 25.7123 8.65459 26.1499C8.217 26.5875 7.62351 26.8333 7.00467 26.8333ZM21.0047 26.8333C20.3858 26.8333 19.7923 26.5875 19.3548 26.1499C18.9172 25.7123 18.6713 25.1188 18.6713 24.5C18.6713 23.8812 18.9172 23.2877 19.3548 22.8501C19.7923 22.4125 20.3858 22.1667 21.0047 22.1667C21.6235 22.1667 22.217 22.4125 22.6546 22.8501C23.0922 23.2877 23.338 23.8812 23.338 24.5C23.338 25.1188 23.0922 25.7123 22.6546 26.1499C22.217 26.5875 21.6235 26.8333 21.0047 26.8333Z"
                            fill="#1E1E1E" />
                    </svg>
                    <span id="basket-count" class="badge-basket-count position-absolute translate-middle">
                        @auth
                        @if(@Auth::user()->basket)
                        {{ @Auth::user()->basket->getItemCount() ?? 0 }}
                        @else
                        0
                        @endif
                        @else

                        @if(strlen(@$_COOKIE['cookie_id'] ?? '') && @App\Models\Basket::firstBasket())
                        {{@App\Models\Basket::where("cookie_id",@$_COOKIE['cookie_id'])->first()->getItemCount() ?? 0}}
                        @else
                        0
                        @endif
                        @endauth
                    </span>
                </a>
                @auth
                    <a href="{{ route("panel.dashboard") }}" class="btn btn-basket-menu fw-medium text-dark w-100 d-flex align-items-center gap-2 px-3">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 20px;height: 20px" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                          </svg>
                        {{ Auth::user()->name }}
                    </a>
                    @else
                    <a href="{{ route("auth.show") }}" class="btn btn-site">
                        ورود / ثبت نام
                    </a>
                @endauth
            </div>
        </div>
        <div class="pb-1 pt-3 d-flex justify-content-between align-items-center">
            <ul class="menu-links d-flex p-0 m-0 gap-2">
                <li><a href="{{ url("/") }}">صفحه اصلی</a></li>
                <li><a href="{{ url('products') }}">لیست محصولات</a></li>
                <li><a href="{{ url('rules') }}">قوانین سایت</a></li>
                <li><a href="{{ url('about-us') }}">درباره ما</a></li>
                <li><a href="{{ url('contact-us') }}">تماس با ما</a></li>
            </ul>
            <p class="m-0">تماس با پشتیبانی : <a href="tel:{{ @$setting::getValue('mobile_support') }}" class="fw-bold text-dark">{{ @$setting::getValue('mobile_support') }}</a></p>
        </div>
    </div>
</div>
