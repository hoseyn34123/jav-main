<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('site/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('site/css/style.css') }}">
    <style>
        .loader {
            width: 48px;
            height: 48px;
            border: 5px solid var(--background);
            border-bottom-color: var(--primary);
            border-radius: 50%;
            display: inline-block;
            box-sizing: border-box;
            animation: rotation 1s linear infinite;

        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
        @keyframes opacity {
            1% {
                opacity: 0.3;
            }
            50% {
                opacity: 1;
            }
            100% {
                opacity: 0.3;
            }
        }
        .looding-box {
            position: fixed;
            width: 260px;
            border-radius: 8px;
            inset: 0;
            height: max-content;
            padding: 40px 10px;
            background: white;
            display: flex;
            flex-direction: column;
            margin: auto;
            box-shadow: 0px 0px 12px 0px rgba(0, 0, 0, 0.05);
            z-index: 9988;
        }
        .looding-box img{
            opacity: .3;
            animation: opacity 1s linear infinite;
        }
        .looding-back {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.375);
            backdrop-filter: blur(3px);
            z-index: 9988;
        }
    </style>
    @yield('css')


    <link rel="shortcut icon" href="{{ asset('uploads/setting/'.@$setting::getValue('favicon')) }}">
    <link rel="icon" href="{{ asset('uploads/setting/'.@$setting::getValue('favicon')) }}">
    <link rel="apple-touch-icon" href="{{ asset('uploads/setting/'.@$setting::getValue('favicon')) }}">
    <link rel="apple-touch-icon-precomposed"
        href="{{ asset('uploads/setting/'.@$setting::getValue('favicon')) }}">

    <title id="title-page-site">@yield('title_seo',@$setting::getValue('seo_title'))</title>

    <meta name="description" content="@yield('description_seo',@$setting::getValue('des_seo'))">
    <meta property="og:title" content="@yield('title_seo',@$setting::getValue('seo_title'))">
    <meta property="og:description" content="@yield('description_seo',@$setting::getValue('seo_description'))">
    <meta property="og:image" content="@yield('og_image',asset('uploads/setting/'.@$setting::getValue('logo')))">
    <meta property="og:url" content="{{ URL::current() }}">
    <meta property="og:type" content="@yield('og_type','website')">
    <link rel="canonical" href="@yield('canonical', URL::current())">
    <meta name="robots" content="index, follow">


</head>
