@extends('layouts.admin.master')

@section('title', 'لیست محصولات')
@section('content')

    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">
                @if (Auth::user()->hasRole('admin.product.create'))
                <button data-bs-toggle="modal" data-bs-target="#lang_add_modal" class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                    <i class="bx bx-plus me-sm-1"></i>
                    <div class="d-none d-sm-block">
                        افزودن محصول
                    </div>
                </button>
                <div class="modal fade" id="lang_add_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                <p class="modal-title text-dark" id="exampleModalLabel">با کدام زبان اضافه میکنید ؟</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-6">
                                @foreach ($all_languages as $language)
                                    <a class="border d-flex justify-content-between rounded-3 shadow-sm mb-2 p-2" href="{{ route('admin.product.create', $language->en_name) }}">
                                        <p class="text-dark m-0 ps-2 align-content-center"> <span class="fw-light">زبان</span> {{ $language->name }} </p>
                                        <div type="button"
                                            class="btn btn-icon btn-outline-warning">
                                            <span class="icon-base bx bx-pencil"></span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            @if (count($list ?? []))
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان</th>
                        <th>دسته بندی</th>
                        <th>لینک</th>
                        <th>وضعیت</th>
                        <th>تاریخ ثبت</th>
                        @if (Auth::user()->hasAnyRole(['admin.product.edit', 'admin.product.delete']))
                        <th>عملیات</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($list as $item)
                        <tr>
                            <td class="text-black">{{ $item->id }}</td>
                            <td class="text-black">{{ Str::limit($item->getTextByLanguage('title'), 60, '...') }}</td>
                            <td class="text-black">{{ Str::limit(@$item->category?->getTextByLanguage('title'), 40, '...') }}</td>
                            <td><a href="">{{ $item->url }}</a></td>
                            <td>
                                @if ($item->status == 'published')
                                    <span class="badge bg-success">منتشر شده</span>
                                @else
                                    <span class="badge bg-secondary">منتشر نشده</span>
                                @endif
                            </td>
                            <td class="text-black">{{ $item->created_at ? jdate('j F Y', $item->created_at->timestamp) : 'بدون تاریخ' }}</td>
                            @if (Auth::user()->hasAnyRole(['admin.product.edit', 'admin.product.delete']))
                            <td>
                                <div class="d-flex gap-3">
                                    <a href="{{ route('admin.product.variants', $item->id) }}" type="button"
                                        class="btn btn-icon btn-info" title="موجودی محصولات">
                                        <span class="icon-base bx bx-cube"></span>
                                    </a>
                                    @if (Auth::user()->hasRole('admin.product.edit'))
                                    <button data-bs-toggle="modal" data-bs-target="#lang_edit_modal_{{ $item->id }}" type="button"
                                        class="btn btn-icon btn-warning">
                                        <span class="icon-base bx bx-pencil"></span>
                                    </button>
                                    <div class="modal fade" id="lang_edit_modal_{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                <p class="modal-title text-dark" id="exampleModalLabel">کدام زبان را ویرایش میکنید ؟</p>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body px-6">
                                                @foreach ($all_languages as $language)
                                                    <a class="border d-flex justify-content-between rounded-3 shadow-sm mb-2 p-2" href="{{ route('admin.product.edit', ['id' => $item->id, 'lang' => $language->en_name]) }}">
                                                        <p class="text-dark m-0 ps-2 align-content-center"> <span class="fw-light">نسخه</span> {{ $language->name }} </p>
                                                        <div type="button"
                                                            class="btn btn-icon btn-outline-warning">
                                                            <span class="icon-base bx bx-pencil"></span>
                                                        </div>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    @endif
                                    @if (Auth::user()->hasRole('admin.product.delete'))
                                    <a href="{{ route('admin.product.delete', $item->id) }}"
                                        onclick="confirmDelete('آیا از حذف محصول اطمینان دارید ؟')" type="button"
                                        class="btn btn-icon btn-danger">
                                        <span class="icon-base bx bx-trash"></span>
                                    </a>
                                    @endif
                                </div>
                            </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @else

            <div class="m-auto max-content text-center pb-6 mb-5 mt-4">
                <img src="{{ asset("admin/img/empty-list.png") }}" width="300px"alt="">
                <p class="color-description text-center">چیزی یافت نشد !</p>
            </div>
            @endif
        </div>
        @if (count($list->links()->elements[0]) > 1)
        <div class="d-flex justify-content-center mt-5 mb-3">
            {{ $list->links() }}
        </div>
        @endif
    </div>

@endsection
