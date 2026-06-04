<div class="bottom-mobile-sidebar-space d-lg-none"></div>
<div class="bottom-mobile-sidebar d-lg-none py-2">
    <div class="pt-2 pb-1">
        <div class="d-flex justify-content-around">
            <a href="{{ url("/") }}" class="text-center text-dark {{ Route::currentRouteName() == 'home' ? "active-link" : null }}">
                <i class="bi bi-house-door h4 d-flex m-0 p-0 mb-1 pb-1 fw-bolf justify-content-center"></i>
                 خانه
            </a>
            <a href="{{ route("products") }}" class="text-center text-dark {{ Route::currentRouteName() == 'products' ? "active-link" : null }}">
                <i class="bi bi-grid-1x2 h4 d-flex m-0 p-0 mb-1 pb-1 fw-bolf justify-content-center"></i>
                محصولات
            </a>
            <a href="{{ route("basket.show") }}"  class="text-center text-dark {{ in_array(Route::currentRouteName(),[
                'basket.show', 'basket.addresses','payment-information'
            ]) ? "active-link" : null }}">
                <i class="bi bi-cart2 h4 d-flex m-0 p-0 mb-1 pb-1 fw-bolf justify-content-center"></i>
                سبد خرید
            </a>
            <a href="{{ route("panel.dashboard") }}" class="text-center text-dark {{str_contains(Route::currentRouteName(),'panel') ? "active-link" : null }}">
                <i class="bi bi-person h4 d-flex m-0 p-0 mb-1 pb-1 fw-bolf justify-content-center"></i>
                پروفایل
            </a>
        </div>
    </div>
</div>
