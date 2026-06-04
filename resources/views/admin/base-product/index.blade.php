@extends('layouts.admin.master')

@section('title', 'لیست مدل محصولات')
@section('content')

    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">
                <button class="btn btn-success text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                    data-bs-target="#search_modal">
                    <i class="bx bx-search me-sm-1"></i>
                    <div class="d-none d-sm-block">
                        جستجو کردن
                    </div>
                </button>
                <form class="modal fade" id="search_modal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                <p class="modal-title text-dark" id="exampleModalLabel">جستجو کردن</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-6 pb-0">
                                <div class="form-group mb-4">
                                    <label class="form-label mb-2" for="search_title">جستجوی عنوان :</label>
                                    <input name="title" id="search_title" class="form-control" type="text"
                                        value="{{ Request::get('title') }}">
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label mb-2" for="search_url">جستجوی لینک ( url ) :</label>
                                    <input name="url" id="search_url" class="form-control" type="text"
                                        value="{{ Request::get('url') }}">
                                </div>
                                {{-- <div class="form-group mb-4">
                                    <label class="form-label mb-2" for="search_category_id">جستجوی دسته بندی :</label>
                                    <select class="form-select" name="category_id" id="search_category_id"
                                        value='{{ Request::get('category_id') }}'>
                                        <option value="">دسته بندی را انتخاب کنید</option>
                                        @foreach ($all_categories as $cat)
                                            <option value="{{ $cat->id }}" @selected(Request::get('category_id') == $cat->id)>
                                                {{ $cat->title }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                            </div>
                            <div class="modal-footer px-6 pb-6 d-flex gap-3">
                                <a href="{{ URL::current() }}" class="btn btn-danger px-5 py-3 m-0 text-white">حذف فیلتر
                                    ها</a>
                                <button type="submit" class="btn btn-primary px-5 py-3 m-0">جستجو کردن</button>
                            </div>
                        </div>
                    </div>
                </form>
                @if (Auth::user()->hasRole('admin.base-product.create'))
                    <a href="{{ route('admin.base-product.create') }}" class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن مدل محصول
                        </div>
                    </a>
                @endif

            </div>
        </div>
        <div class="table-responsive text-nowrap">
            @if (count($list ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>عنوان مدل محصول</th>
                            <th>دسته بندی</th>
                            <th>تاریخ ثبت</th>
                            <th>عملیات</th>

                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ Str::limit($item->title, 60, '...') }}</td>
                                <td><span class="badge bg-label-primary me-1">{{ @$item->category->title }}</span></td>
                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.base-product.edit'))
                                                <a href="{{ route('admin.base-product.edit', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-warning">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.base-product.specs'))
                                                <a title="مشخصات" href="{{ route('admin.base-product.specs', $item->id) }}"
                                                    type="button" class="btn btn-icon btn-secondary">
                                                    <span class="icon-base bx bx-list-ul"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.product.index'))
                                                <a href="{{ route('admin.product.index', $item->id) }}"
                                                    type="button" class="btn btn-icon btn-primary">
                                                    <span class="icon-base bx bx-grid"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.product-image.index'))
                                                <a href="{{ route('admin.product-image.index', $item->id) }}"
                                                    type="button" class="btn btn-icon btn-success">
                                                    <span class="icon-base bx bx-image"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.base-product.delete') && $item->isDeletable())
                                                <a href="{{ route('admin.base-product.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از حذف مدل محصول اطمینان دارید ؟')"
                                                    type="button" class="btn btn-icon btn-danger">
                                                    <span class="icon-base bx bx-trash"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            @else
                <div class="m-auto max-content text-center pb-6 mb-5 mt-4">
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="240px"alt="">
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
