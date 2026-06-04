@extends('layouts.site.master')
@section('css')
@yield('css-panel')
@endsection
@if (Route::currentRouteName() != "panel.dashboard")
@section("menu-mobile")
    @include('layouts.site.blocks.menu-mobile-panel')
@endsection

@endif
@section('content')
    <div id="panel" class="panel container {{ Route::currentRouteName() == "panel.dashboard" ? "px-0 px-sm-2 pt-lg-4" : 'pt-4' }}">

        <div class="grid-panrl-box row w-100 m-0">
            <div dir="rtl" class="d-none d-lg-block col-12 col-xl pb-4 pb-xl-0 px-0 pe-xl-4 sidebar-box pe-0">
                <div class="sidebar position-sticky">
                    @php
                        $sidebar_links = [
                            [
                                'title' => 'داشبورد',
                                'route' => 'panel.dashboard',
                                'icon' => 'speedometer2',
                            ],
                            [
                                'title' => 'سفارش ها',
                                'route' => 'panel.orders',
                                'icon' => 'cart3',
                            ],
                            [
                                'title' => 'کیف پول',
                                'route' => 'panel.wallet',
                                'icon' => 'credit-card',
                            ],
                            [
                                'title' => 'آدرس های من',
                                'route' => 'panel.address.list',
                                'icon' => 'geo-alt',
                            ],
                        ]
                    @endphp
                    <div class="profile d-flex gap-2 align-items-center justify-content-between">
                        <div class="d-flex gap-2 align-items-center">
                            <div class="user-icon me-1">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width: 24px;height: 24px" width="16" height="16" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"></path>
                                  </svg>
                            </div>
                            <div class="">
                                <p class="mb-0 fw-semibold">{{ Auth::user()->name }}</p>
                                @if (Auth::user()->walletTransactions->sum('amount'))
                                <small class="m-0 mt-2 fw-medium text-success">{{ number_format(Auth::user()->walletTransactions->sum('amount')) }} تومان</small>
                                @else
                                <small class="m-0 mt-2 fw-medium text-danger">بدون موجودی</small>
                                @endif
                            </div>
                        </div>
                        <div class="">
                            <button class="btn border-0 m-0 p-3" data-bs-toggle="modal" data-bs-target="#editName">
                                <i class="bi bi-pencil-square text-primary fs-5 d-flex p-0 m-0"></i>
                            </button>
                        </div>
                    </div>
                    <hr>
                    <div class="links d-xl-none row w-100 m-0">
                        @foreach ($sidebar_links as $link)
                        <div class="col-6">
                            <a href="{{ route($link['route']) }}" class="fw-medium py-2 rounded-2 d-flex align-items-center text-dark {{ $link['route'] == Route::currentRouteName() ? "active-link" : null }}">
                                <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-{{ $link['icon'] }}"></i>
                                {{ $link['title'] }}
                            </a>
                        </div>
                        @endforeach
                    </div>
                    <div class="links d-none d-xl-flex flex-column gap-2">
                        @foreach ($sidebar_links as $link)
                        <a href="{{ route($link['route']) }}" class="fw-medium py-1 rounded-2 d-flex align-items-center text-dark {{ $link['route'] == Route::currentRouteName() ? "active-link" : null }}">
                            <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-{{ $link['icon'] }}"></i>
                            {{ $link['title'] }}
                        </a>
                        @endforeach
                    </div>
                    <hr>
                    @if (@Auth::user()->role->id)
                        <a href="{{ route("admin.dashboard") }}" class="fw-medium py-1 rounded-2 d-flex align-items-center text-dark">
                            <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-person-gear"></i>
                              ورود به پنل ادمین
                        </a>
                    <hr>
                    @endif
                    <div class="">
                        <a href="{{ route("auth.logout") }}" onclick="confirmLogOut()" class="fw-medium py-1 rounded-2 d-flex align-items-center text-dark">
                            <i class="text-primary fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-box-arrow-right"></i>
                            خروج از حساب
                        </a>
                    </div>
                </div>
            </div>
            <div dir="rtl" class="col-12 col-xl px-0 pb-3 pb-xl-0">
                @yield('content-panel')
            </div>
        </div>
        <form action="{{ route("panel.set-name") }}" method="POST" class="modal fade" id="editName" tabindex="-1" aria-labelledby="editNameLabel"
        aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    @if (Auth::user()->name == "کاربر سایت")
                    <p class="modal-title fw-bold" id="exampleModalLabel">ثبت نام و نام خانوادگی</p>
                    @else
                    <p class="modal-title fw-bold" id="exampleModalLabel">ویرایش نام و نام خانوادگی</p>
                    <button type="button" style="scale: 0.8;" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
                    @endif
                </div>
                <div class="modal-body">
                    <div class=" d-flex gap-2">
                        <input type="text" name="name" id="nameInput" class="form-control px-3 py-2"
                        placeholder="نام خود را وارد کنید"
                        value="{{ Auth::user()->name != "کاربر سایت" ? Auth::user()->name : null }}">
                        <button class="btn btn-site">ثبت</button>
                    </div>
                    <small id="nameError" class="text-danger d-none mt-1">خطا</small>
                </div>
            </div>
        </div>
    </form>

    </div>
@endsection

@section("footer-site")
@include("layouts.site.blocks.bottom-mobile-sidebar")
<div class="d-none d-lg-block">
    @include('layouts.site.blocks.footer')
</div>
@endsection
@section("script")
<script src="{{ asset('site/js/sweetalert2.min.js') }}"></script>
<script src="{{ asset('site/js/axios.min.js') }}"></script>
<script src="{{ asset('site/js/vue.js') }}"></script>
<script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
<script>
    const modalEditName = new bootstrap.Modal('#editName', {
  backdrop: 'static',
  keyboard: false
});

@if (Auth::user()->name == "کاربر سایت")
modalEditName.show()
@endif

document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("#editName");
    const nameInput = document.querySelector("#nameInput");
    const nameError = document.querySelector("#nameError");

    form.addEventListener("submit", function (e) {
      const name = nameInput.value.trim();
      let errorMsg = "";

      // شرط‌ها
      if (name.length < 3) {
        errorMsg = "نام باید حداقل ۳ حرف باشد.";
      } else if (!/^[آ-ی\s]+$/.test(name)) {
        errorMsg = "نام فقط باید شامل حروف فارسی باشد.";
      }

      if (errorMsg !== "") {
        e.preventDefault();
        nameError.textContent = errorMsg;
        nameError.classList.remove("d-none");
        nameInput.classList.add("is-invalid");
      } else {
        nameError.classList.add("d-none");
        nameInput.classList.remove("is-invalid");
      }
    });
  });

function confirmLogOut() {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: 'ایا میخواهید از حساب کاربری خارج شوید ؟', // پیام دلخواه
      icon: 'warning', // آیکن هشدار
      showCancelButton: true, // دکمه لغو
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'بله، خروج!',
      cancelButtonText: 'نه'
    }).then((result) => {
      if (result.isConfirmed) {
        // اگر کاربر تایید کرد
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
}
function confirmCancelOrder() {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: 'ایا میخواهید سفارش خود را لغو کنید ؟',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'بله، لغو!',
      cancelButtonText: 'نه! نمیخوام'
    }).then((result) => {
      if (result.isConfirmed) {
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
}

function confirmSuccessOrder() {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: 'ایا واقعا سفارش به دست شما رسیده است ؟',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'green',
      cancelButtonColor: 'red',
      confirmButtonText: 'بله، به دستم رسید !',
      cancelButtonText: 'نه !'
    }).then((result) => {
      if (result.isConfirmed) {
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
}

</script>
@yield('js')
@endsection
