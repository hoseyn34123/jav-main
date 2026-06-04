@extends('layouts.admin.master')
@section("title","اطلاعات حساس سایت")
@section('content')

<div class="card mb-6">
    <div class="card-header px-2 px-lg-5 d-flex justify-content-between align-items-center pb-3">
      <h5 class="mb-0 px-2 px-lg-3">@yield('title')</h5>
    </div>
    <div class="card-body px-2 px-lg-5">
        <form id="formSubmit" class="row w-100 m-0" method="POST" enctype="multipart/form-data" action="{{ route("admin.setting.sensitive-information") }}">
            @csrf
            <x-admin-input title="{{ @$setting::getTitle('zarinpal_merchant_id') }}" type='textarea' name="zarinpal_merchant_id" value="{{ @$setting::getValue('zarinpal_merchant_id') }}" />
            <x-admin-input title="{{ @$setting::getTitle('kavenegar_key') }}" type='textarea' name="kavenegar_key" value="{{ @$setting::getValue('kavenegar_key') }}" />

                <div class="px-2">
                    <button onclick="submitForm()" type="button" class="btn btn-primary">ثبت</button>
                </div>



        </form>
    </div>
  </div>

@endsection
