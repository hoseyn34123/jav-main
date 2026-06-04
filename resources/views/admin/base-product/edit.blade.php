@extends('layouts.admin.master')
@section("title","ویرایش مدل محصول")
@section('content')

<div class="card mb-6">
    <div class="card-header px-2 px-lg-5 d-flex justify-content-between align-items-center pb-3">
      <h5 class="mb-0 px-2 px-lg-3">@yield('title')</h5>
    </div>
    <div class="card-body px-2 px-lg-5">
        <form id="formSubmit" class="row w-100 m-0" method="POST" enctype="multipart/form-data" action="{{ route('admin.base-product.edit',$data->id) }}">
            @csrf
                @include('admin.base-product.form')

            <div class="px-2 pt-4">
                <button onclick="submitForm()" type="button" class="btn btn-primary">ثبت</button>
            </div>
        </form>

    </div>
  </div>

@endsection
