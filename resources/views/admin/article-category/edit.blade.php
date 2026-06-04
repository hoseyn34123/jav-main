@extends('layouts.admin.form-master')
@section("title","ویرایش دسته مقاله ( زبان ".$lang->name." )")
@section("language-ckeditor","$lang->en_name")
@section("form-action",route('admin.article-category.edit',['id' => $data->id,"lang" => $lang->en_name]))
@section('form-content')
    <p dir="rtl">زبان های دیگر  :
        @foreach ($all_languages as $key => $lang_item)
        {{ $key > 0 ? "|" : null }}
        <a class="{{ $lang_item->id == $lang->id ? "disable" : '' }}" href="{{ route('admin.article-category.edit',['id' => $data->id,"lang" => $lang_item->en_name]) }}">{{ $lang_item->name }}</a>
        @endforeach
    </p>
    @include('admin.article-category.form')

@endsection
