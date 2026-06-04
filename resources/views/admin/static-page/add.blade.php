@extends('layouts.admin.form-master')
@section("title","افزودن صفحه ایستا ( زبان ".$lang->name." )")
@section("language-ckeditor","$lang->en_name")
@section("form-action",route('admin.static-page.create',$lang->en_name))
@section('form-content')
    <p dir="rtl">زبان های دیگر  :
        @foreach ($all_languages as $key => $lang_item)
        {{ $key > 0 ? "|" : null }}
        <a class="{{ $lang_item->id == $lang->id ? "disable" : '' }}" href="{{ route('admin.static-page.create',$lang_item->en_name) }}">{{ $lang_item->name }}</a>
        @endforeach
    </p>
    @include('admin.static-page.form')

@endsection
