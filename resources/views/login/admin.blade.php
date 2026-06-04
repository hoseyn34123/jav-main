<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ورود به پنل ادمین</title>

  <link rel="stylesheet" href="{{ asset('site/css/bootstrap.rtl.min.css') }}" />
  <style>
  @font-face {
    font-family: Vazirmatn;
    src: url("{{ asset('admin/') }}/fonts/Vazirmatn-FD-Bold.woff2") format("woff2");
    font-weight: 700;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: Vazirmatn;
    src: url("{{ asset('admin/') }}/fonts/Vazirmatn-FD-Medium.woff2") format("woff2");
    font-weight: 500;
    font-style: normal;
    font-display: swap;
  }
  @font-face {
    font-family: Vazirmatn;
    src: url("{{ asset('admin/') }}/fonts/Vazirmatn-FD-Regular.woff2") format("woff2");
    font-weight: 400;
    font-style: normal;
    font-display: swap;
  }
  body {
    font-family: Vazirmatn;
    color: var(--black);
    font-weight: 500 !important;
    background: linear-gradient(180deg, #696cff, #8b9dff);
    height: 100vh;
  }
.login-container{
    width: 100%;
    max-width: 380px;
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
}
    input{
        background: rgb(248, 248, 248) !important;
    }
    input:focus{
        border-color: #696cff !important;
    }
    input::placeholder{
        font-size: 14px;
        font-weight: 300;
    }
    .btn-custom{
        background: #696cff;
        color: #ffffff;
        padding: 10px 30px;
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center px-3">
  <div class="login-container">
    <p class="text-center mb-4 h5 py-2">ورود به پنل ادمین</p>
    <form action="{{ route("admin-login.login") }}" method="post">
        @csrf
      <div class="mb-3">
        <label for="email" class="form-label">ایمیل</label>
        <input type="text" dir="" class="form-control shadow-none" id="email" name="email" placeholder="ایمیل خود را وارد کنید ..." required>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">رمز عبور</label>
        <input type="password" dir="" class="form-control shadow-none" id="password" name="password" placeholder="رمز عبور را وارد کنید ..." required>
      </div>
      <div class="d-grid pt-2">
        <button type="submit" class="btn btn-custom">ورود به پنل</button>
      </div>
    </form>
  </div>
  <script src="{{ asset('admin/js/sweetalert.min.js') }}"></script>
  @include('message-swal')
</body>
</html>
