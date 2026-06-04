<!DOCTYPE html>
<html lang="fa" dir="rtl">
@include('layouts.site.blocks.head')
<body class="bottom-for-btn-shopping">
    @include('layouts.site.blocks.menu-desktop')

    @section('menu-mobile')
        @include('layouts.site.blocks.menu-mobile')
    @show

    @yield('content')

    <div id="looding-box" class="looding-box">
        <div class="text-center pb-4">
            <a href="{{ url('/') }}" class="">
                <img height="18px" class="m-auto" src="{{ asset('uploads/setting/'.@$setting::getValue('logo')) }}" alt="">
            </a>
        </div>
        <span class="loader m-auto"></span>
    </div>
    <div id="looding-back" class="looding-back"></div>
    @yield('footer-site')

    @include('layouts.site.blocks.script')
    @include("message-swal")

</body>

</html>
