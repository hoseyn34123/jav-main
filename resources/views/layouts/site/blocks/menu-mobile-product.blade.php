<div class="menu menu-mobile d-lg-none">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex">
                <a href="{{ route("basket.show") }}" class="btn btn-basket-menu me-2 position-relative">
                    <svg style="width: 20px; height: 20px;" width="28" height="28" viewBox="0 0 28 28" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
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
            </div>
            <a href="{{ url("/") }}" class="">
                <img height="18px" src="{{ asset('uploads/setting/'.@$setting::getValue('logo')) }}" alt="">
            </a>
            <button onclick="goBackOrRedirect()" class="btn border-0 border-0 p-2">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="var(--black)"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.89954 12H20.8995M2.89954 12L8.89954 18M2.89954 12L8.89954 6" stroke="var(--black)"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</div>
