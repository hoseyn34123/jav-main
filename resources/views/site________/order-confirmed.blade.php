@extends('layouts.site.master')

@section('content')
<style>
    @media (max-width : 992px){
        .tanks-box{
            height: 90vh;
        }
    }
</style>
<div class="tanks-box py-5 text-center d-flex align-items-center justify-content-center flex-column">
    <div style="width: 64px;height: 64px;"
        class="bg-white rounded-circle text-primary border d-flex justify-content-center align-items-center">
        <i class="fs-1 bi bi-check d-flex m-0 p-0"></i>
    </div>
    <p class="mb-2 fw-bold mt-3 fs-5">سفارش تکمیل شد</p>
    <p class="mb-3 pb-1">ممنون که کتان مد رو انتخاب کردید !</p>
    @auth

    @endauth
    <a href="{{ route("panel.order",$order->id) }}" class="btn btn-site border-0 d-flex gap-1 align-items-center">
        رفتن به سفارش
    </a>
</div>
@endsection
@section('footer-site')
    <div class="d-none d-lg-block">
        @include('layouts.site.blocks.footer')
    </div>
@endsection
