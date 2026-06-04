@extends('layouts.admin.master')
@section("title","اطلاعات کلی سایت")
@section('content')

<div class="card mb-6">
    <div class="card-header px-2 px-lg-5 d-flex justify-content-between align-items-center pb-3">
      <h5 class="mb-0 px-2 px-lg-3">@yield('title')</h5>
    </div>
    <div class="card-body px-2 px-lg-5">
        <form id="formSubmit" class="row w-100 m-0" method="POST" enctype="multipart/form-data" action="{{ route("admin.setting.information") }}">
            @csrf
            <x-admin-input count="120" title="{{ @$setting::getTitle('working_hours') }}" name="working_hours" value="{{ @$setting::getValue('working_hours') }}" />
            <x-admin-input title="{{ @$setting::getTitle('logo') }}" name="logo" src="setting" type='img' value="{{ @$setting::getValue('logo') }}" />
            <x-admin-input title="{{ @$setting::getTitle('favicon') }}" name="favicon" src="setting" type='img' value="{{ @$setting::getValue('favicon') }}" />

            <x-admin-input count="255" title="{{ @$setting::getTitle('email') }}" name="email" type="email" value="{{ @$setting::getValue('email') }}" />
            <x-admin-input count="11" title="{{ @$setting::getTitle('mobile_support') }}" name="mobile_support" type="number" value="{{ @$setting::getValue('mobile_support') }}" />

            <x-admin-input count="255" title="{{ @$setting::getTitle('instagram') }}" name="instagram" value="{{ @$setting::getValue('instagram') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('whatsapp') }}" name="whatsapp" value="{{ @$setting::getValue('whatsapp') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('telegram') }}" name="telegram" value="{{ @$setting::getValue('telegram') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('seo_title') }}" name="seo_title" value="{{ @$setting::getValue('seo_title') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('seo_description') }}" name="seo_description" type='textarea' value="{{ @$setting::getValue('seo_description') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('address') }}" name="address" type='textarea' value="{{ @$setting::getValue('address') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('contact_us_title_seo') }}" name="contact_us_title_seo" value="{{ @$setting::getValue('contact_us_title_seo') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('contact_us_description_seo') }}" name="contact_us_description_seo" type='textarea' value="{{ @$setting::getValue('contact_us_description_seo') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('contact_us_description') }}" name="contact_us_description" type='textarea' value="{{ @$setting::getValue('contact_us_description') }}" />
            <x-admin-input title="{{ @$setting::getTitle('code_map') }}" type='textarea' name="code_map" value="{{ @$setting::getValue('code_map') }}" />
            <x-admin-input count="255" title="{{ @$setting::getTitle('footer_description') }}" type='textarea' name="footer_description" value="{{ @$setting::getValue('footer_description') }}" />
            <x-admin-input title="{{ @$setting::getTitle('enamad') }}" type='textarea' name="enamad" value="{{ @$setting::getValue('enamad') }}" />
                <div class="px-2">
                    <button onclick="submitForm()" type="button" class="btn btn-primary">ثبت</button>
                </div>



        </form>
    </div>
  </div>

@endsection
