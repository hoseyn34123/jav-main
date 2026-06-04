@extends('layouts.site.master')
@section('title_seo', @$setting::getValue('contact_us_title_seo') ?? 'تماس با ما')
@section('description_seo', @$setting::getValue('contact_us_description_seo'))
@section('menu-mobile')
    @include('layouts.site.blocks.menu-mobile-home')
@endsection
@section('content')
<div class="container mt-3 px-sm-2">
    <nav aria-label="breadcrumb" class="text-dark w-100 overflow-x-auto px-sm-1">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">خانه</a></li>
            <li class="breadcrumb-item active" aria-current="page">@yield('title_seo')</li>
        </ol>
    </nav>
</div>
<div class="container px-2 px-sm-0">
    <div class="row w-100 m-0 px-1 px-sm-0">
        <div class="col-12 col-lg-6 mb-2 mb-lg-0">
            <div class="mb-3">
                <span class="fw-bold">تماس با ما</span>
                <p class="description m-0">{{ @$setting::getValue('contact_us_description') }}</p>
            </div>
            <div class="contact-us-information">
                <div class="w-100 d-sm-flex gap-3">
                    <a href="tel:{{ @$setting::getValue('mobile_support') }}"
                        class="box d-flex justify-content-between align-items-center w-100 mb-3">
                        <div class="text-start">
                            <p class="lable-title m-0">تماس با پشتیبانی</p>
                            <p class="title m-0">{{ @$setting::getValue('mobile_support') }}</p>
                        </div>
                        <div class="phone-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M17.62 10.75C17.19 10.75 16.85 10.4 16.85 9.98001C16.85 9.61001 16.48 8.84001 15.86 8.17001C15.25 7.52001 14.58 7.14001 14.02 7.14001C13.59 7.14001 13.25 6.79001 13.25 6.37001C13.25 5.95001 13.6 5.60001 14.02 5.60001C15.02 5.60001 16.07 6.14001 16.99 7.11001C17.85 8.02001 18.4 9.15001 18.4 9.97001C18.4 10.4 18.05 10.75 17.62 10.75Z"
                                    fill="var(--primary)" />
                                <path
                                    d="M21.23 10.75C20.8 10.75 20.46 10.4 20.46 9.98C20.46 6.43 17.57 3.55 14.03 3.55C13.6 3.55 13.26 3.2 13.26 2.78C13.26 2.36 13.6 2 14.02 2C18.42 2 22 5.58 22 9.98C22 10.4 21.65 10.75 21.23 10.75Z"
                                    fill="var(--primary)" />
                                <path
                                    d="M11.05 14.95L9.2 16.8C8.81 17.19 8.19 17.19 7.79 16.81C7.68 16.7 7.57 16.6 7.46 16.49C6.43 15.45 5.5 14.36 4.67 13.22C3.85 12.08 3.19 10.94 2.71 9.81C2.24 8.67 2 7.58 2 6.54C2 5.86 2.12 5.21 2.36 4.61C2.6 4 2.98 3.44 3.51 2.94C4.15 2.31 4.85 2 5.59 2C5.87 2 6.15 2.06 6.4 2.18C6.66 2.3 6.89 2.48 7.07 2.74L9.39 6.01C9.57 6.26 9.7 6.49 9.79 6.71C9.88 6.92 9.93 7.13 9.93 7.32C9.93 7.56 9.86 7.8 9.72 8.03C9.59 8.26 9.4 8.5 9.16 8.74L8.4 9.53C8.29 9.64 8.24 9.77 8.24 9.93C8.24 10.01 8.25 10.08 8.27 10.16C8.3 10.24 8.33 10.3 8.35 10.36C8.53 10.69 8.84 11.12 9.28 11.64C9.73 12.16 10.21 12.69 10.73 13.22C10.83 13.32 10.94 13.42 11.04 13.52C11.44 13.91 11.45 14.55 11.05 14.95Z"
                                    fill="var(--primary)" />
                                <path
                                    d="M21.97 18.33C21.97 18.61 21.92 18.9 21.82 19.18C21.79 19.26 21.76 19.34 21.72 19.42C21.55 19.78 21.33 20.12 21.04 20.44C20.55 20.98 20.01 21.37 19.4 21.62C19.39 21.62 19.38 21.63 19.37 21.63C18.78 21.87 18.14 22 17.45 22C16.43 22 15.34 21.76 14.19 21.27C13.04 20.78 11.89 20.12 10.75 19.29C10.36 19 9.97001 18.71 9.60001 18.4L12.87 15.13C13.15 15.34 13.4 15.5 13.61 15.61C13.66 15.63 13.72 15.66 13.79 15.69C13.87 15.72 13.95 15.73 14.04 15.73C14.21 15.73 14.34 15.67 14.45 15.56L15.21 14.81C15.46 14.56 15.7 14.37 15.93 14.25C16.16 14.11 16.39 14.04 16.64 14.04C16.83 14.04 17.03 14.08 17.25 14.17C17.47 14.26 17.7 14.39 17.95 14.56L21.26 16.91C21.52 17.09 21.7 17.3 21.81 17.55C21.91 17.8 21.97 18.05 21.97 18.33Z"
                                    fill="var(--primary)" />
                            </svg>
                        </div>
                    </a>
                    <a href="mailto:{{ @$setting::getValue('email') }}"
                        class="box d-flex justify-content-between align-items-center w-100 mb-3">
                        <div class="text-start">
                            <p class="lable-title m-0">پست الکترونیک</p>
                            <p class="title m-0">{{ @$setting::getValue('email') }}</p>
                        </div>
                        <div class="phone-icon-box">
                            <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M20.5 8.5L12.5 13.5L4.5 8.5V6.5L12.5 11.5L20.5 6.5M20.5 4.5H4.5C3.39 4.5 2.5 5.39 2.5 6.5V18.5C2.5 19.0304 2.71071 19.5391 3.08579 19.9142C3.46086 20.2893 3.96957 20.5 4.5 20.5H20.5C21.0304 20.5 21.5391 20.2893 21.9142 19.9142C22.2893 19.5391 22.5 19.0304 22.5 18.5V6.5C22.5 5.96957 22.2893 5.46086 21.9142 5.08579C21.5391 4.71071 21.0304 4.5 20.5 4.5Z"
                                    fill="var(--primary)" />
                            </svg>
                        </div>
                    </a>
                </div>
                <div class="box d-flex justify-content-between align-items-center w-100 mb-3">
                    <div class="text-start">
                        <p class="lable-title m-0">ادرس</p>
                        <p class="title m-0">{{ @$setting::getValue('address') }}</p>
                    </div>
                    <div class="phone-icon-box">
                        <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.615 22.311C11.221 22.811 11.853 23.268 12.5 23.714C13.1484 23.2739 13.7773 22.8058 14.385 22.311C15.398 21.4792 16.3513 20.5773 17.238 19.612C19.282 17.377 21.5 14.137 21.5 10.5C21.5 9.3181 21.2672 8.14778 20.8149 7.05585C20.3626 5.96392 19.6997 4.97177 18.864 4.13604C18.0282 3.30031 17.0361 2.63738 15.9442 2.18508C14.8522 1.73279 13.6819 1.5 12.5 1.5C11.3181 1.5 10.1478 1.73279 9.05585 2.18508C7.96392 2.63738 6.97177 3.30031 6.13604 4.13604C5.30031 4.97177 4.63738 5.96392 4.18508 7.05585C3.73279 8.14778 3.5 9.3181 3.5 10.5C3.5 14.137 5.718 17.376 7.762 19.612C8.64862 20.5777 9.60196 21.4789 10.615 22.311ZM12.5 13.75C11.638 13.75 10.8114 13.4076 10.2019 12.7981C9.59241 12.1886 9.25 11.362 9.25 10.5C9.25 9.63805 9.59241 8.8114 10.2019 8.2019C10.8114 7.59241 11.638 7.25 12.5 7.25C13.362 7.25 14.1886 7.59241 14.7981 8.2019C15.4076 8.8114 15.75 9.63805 15.75 10.5C15.75 11.362 15.4076 12.1886 14.7981 12.7981C14.1886 13.4076 13.362 13.75 12.5 13.75Z"
                                fill="var(--primary)" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <form action="{{ route('contact-us') }}" method="POST" id="contact-us-form"
                class="bg-white rounded-3 border p-3">
                <p class="fw-bold fs-6 m-0 text-black">فرم ارسال درخواست</p>
                @csrf
                <div class="d-sm-flex gap-3">
                    <div class="mt-3 w-100">
                        <label for="name" class="form-label">نام و نام خانوادگی :</label>
                        <input class="form-control" name="name" value="{{ old('name') }}" id="name"
                            placeholder="لطفا نام خود را وارد کنید ...">
                    </div>
                    <div class="mt-3 w-100">
                        <label for="mobile" class="form-label">شماره تلفن :</label>
                        <input class="form-control number_checker" name="mobile" value="{{ old('mobile') }}"
                            id="mobile" placeholder="لطفا شماره تلفن را وارد کنید ...">
                    </div>
                </div>
                <div class="mt-3">
                    <label for="content" class="form-label">متن درخواست :</label>
                    <textarea class="form-control" rows="4" name="message" id="message" placeholder="متن را وارد کنید ...">{{ old('message') }}</textarea>
                </div>
                <button onclick="submitForm('contact-us-form')" type="button"
                    class="btn-site border-0 w-100 mt-3 justify-content-center">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M17 2H7C4.24 2 2 4.23 2 6.98V12.96V13.96C2 16.71 4.24 18.94 7 18.94H8.5C8.77 18.94 9.13 19.12 9.3 19.34L10.8 21.33C11.46 22.21 12.54 22.21 13.2 21.33L14.7 19.34C14.89 19.09 15.19 18.94 15.5 18.94H17C19.76 18.94 22 16.71 22 13.96V6.98C22 4.23 19.76 2 17 2ZM8 12C7.44 12 7 11.55 7 11C7 10.45 7.45 10 8 10C8.55 10 9 10.45 9 11C9 11.55 8.56 12 8 12ZM12 12C11.44 12 11 11.55 11 11C11 10.45 11.45 10 12 10C12.55 10 13 10.45 13 11C13 11.55 12.56 12 12 12ZM16 12C15.44 12 15 11.55 15 11C15 10.45 15.45 10 16 10C16.55 10 17 10.45 17 11C17 11.55 16.56 12 16 12Z"
                            fill="white" />
                    </svg>
                    ثبت درخواست
                </button>
            </form>
        </div>
        @if (strlen(@$setting::getValue('code_map')))
            <div class="col-12 mt-4">
                <div class="map-box">
                    {!! @$setting::getValue('code_map') !!}
                </div>
            </div>
        @endif
    </div>
</div>

    </div>
@endsection
@section('footer-site')
    @include('layouts.site.blocks.footer')
    @include('layouts.site.blocks.bottom-mobile-sidebar')
@endsection
@section('script')
<script src="{{ asset('site/js/validations.js') }}"></script>
<script src="{{ asset('site/js/sweetalert.min.js') }}"></script>
<script>
        const submitForm = (id) => {
            document.querySelectorAll('.validation-error').forEach(item => {
                item.remove()
            })
            let isSubmit = true;
            let checkerInputs = [
                required('name', 'نام خود را وارد کنید'),
                required('mobile', 'شماره تلفن را وارد کنید'),
                digits('mobile', 'شماره تلفن باید 11 رقم باشد', 11),
                numeric('mobile', 'شماره تلفن باید عدد باشد'),
                required('message', 'متن را وارد کنید'),
            ]
            checkerInputs.forEach(isValid => {
                if (isSubmit && !isValid) {
                    isSubmit = false;
                }
            });
            if (isSubmit) {
                document.getElementById(id).submit()
            }
        }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "کتان مد",
      "url": "{{ url('/') }}",
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "telephone": "{{ App\Library\Helper::formatPhoneNumber($setting::getValue('mobile_support')) }}",
          "contactType": "Customer Service",
          "areaServed": "IR",
          "availableLanguage": ["Persian"]
        }
      ]
    }
</script>
@endsection
