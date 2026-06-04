<div class="menu menu-mobile d-lg-none">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <button onclick="goBackOrRedirect('{{ route('panel.dashboard') }}','/panel')" class="btn border-0 border-0 p-2" style="rotate: 180deg;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="var(--black)"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.89954 12H20.8995M2.89954 12L8.89954 18M2.89954 12L8.89954 6" stroke="var(--black)"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <div class="fw-bold text-dark">
                @yield('title_seo')
            </div>
            <button class="btn border-0 border-0 p-2">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#fff"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.89954 12H20.8995M2.89954 12L8.89954 18M2.89954 12L8.89954 6" stroke="#fff"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</div>
