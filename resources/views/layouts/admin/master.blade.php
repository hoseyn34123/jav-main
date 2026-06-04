<!doctype html>

<html lang="fa" class="light-style layout-menu-fixed layout-compact" dir="rtl" data-theme="theme-default"
    data-assets-path="{{ asset('admin') }}/" data-template="vertical-menu-template-free" data-style="light">

@include('layouts.admin.blocks.head')

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layouts.admin.blocks.sidebar')

            <div class="layout-page">

                @include('layouts.admin.blocks.menu')

                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>

                    <div class="content-backdrop fade"></div>
                </div>
            </div>

        </div>

        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    @include('layouts.admin.blocks.script')

</body>

</html>
