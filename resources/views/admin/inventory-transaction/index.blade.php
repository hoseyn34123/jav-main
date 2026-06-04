@extends('layouts.admin.master')

@section('title', 'انبار محصولات')

@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex gap-1">
                <button class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                data-bs-target="#bulkIncrease_modal">
                    افزایش گروهی
            </button>
            <form action="{{ url("admin/inventory-transaction/upper/list") }}" method="POST" class="modal fade" id="bulkIncrease_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                            <p class="modal-title text-dark" id="exampleModalLabel">افزایش گروهی</p>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-6 pb-0">
                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_title">عنوان محصول :</label>
                                <input name="title" id="search_title" class="form-control" type="text"
                                    value="{{ Request::get('title') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_color_id">انتخاب رنگ :</label>
                                <select class="form-select" name="color_id" id="search_color_id"
                                    value='{{ Request::get('color_id') }}'>
                                    <option value="">رنگ را انتخاب کنید</option>
                                    @foreach ($colors as $color)
                                    <option @selected($color->id == Request::get('color_id')) value="{{ $color->id }}">{{ $color->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_size_id">انتخاب سایز :</label>
                                <select class="form-select" name="size_id" id="search_size_id"
                                    value='{{ Request::get('size_id') }}'>
                                    <option value="">سایز را انتخاب کنید</option>
                                    @foreach ($sizes as $size)
                                    <option @selected($size->id == Request::get('size_id')) value="{{ $size->id }}">{{ @$size->size_model->title }} - {{ $size->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-admin-input :grid="false" title="محصولات تمام شده" name="empty_stock" type="checkbox" value="{{ Request::has('empty_stock') ? 1 : null }}" />

                            @csrf
                            <hr>
                            <div class="form-group mb-4">
                                <input name="amount" placeholder="چند محصول اوردید ؟" class="number_checker form-control" type="text">
                            </div>
                        </div>
                        <div class="modal-footer px-6 pb-6 d-flex gap-3">

                            <button type="submit" class="btn btn-primary px-5 py-3 m-0">افزایش گروهی</button>
                        </div>
                    </div>
                </div>
            </form>
            <button class="btn btn-success text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                data-bs-target="#search_modal">
                <i class="bx bx-search me-sm-1"></i>
                <div class="d-none d-sm-block">
                    جستجو
                </div>
            </button>
            <form class="modal fade" id="search_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                            <p class="modal-title text-dark" id="exampleModalLabel">جستجو کردن</p>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-6 pb-0">
                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_title">عنوان محصول :</label>
                                <input name="title" id="search_title" class="form-control" type="text"
                                    value="{{ Request::get('title') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_color_id">انتخاب رنگ :</label>
                                <select class="form-select" name="color_id" id="search_color_id"
                                    value='{{ Request::get('color_id') }}'>
                                    <option value="">رنگ را انتخاب کنید</option>
                                    @foreach ($colors as $color)
                                    <option @selected($color->id == Request::get('color_id')) value="{{ $color->id }}">{{ $color->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-4">
                                <label class="form-label mb-2" for="search_size_id">انتخاب سایز :</label>
                                <select class="form-select" name="size_id" id="search_size_id"
                                    value='{{ Request::get('size_id') }}'>
                                    <option value="">سایز را انتخاب کنید</option>
                                    @foreach ($sizes as $size)
                                    <option @selected($size->id == Request::get('size_id')) value="{{ $size->id }}">{{ @$size->size_model->title }} - {{ $size->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-admin-input :grid="false" title="محصولات تمام شده" name="empty_stock" type="checkbox" value="{{ Request::has('empty_stock') ? 1 : null }}" />
                        </div>
                        <div class="modal-footer px-6 pb-6 d-flex gap-3">
                            <a href="{{ URL::current() }}" class="btn btn-danger px-5 py-3 m-0 text-white">حذف فیلتر
                                ها</a>
                            <button type="submit" class="btn btn-primary px-5 py-3 m-0">جستجو کردن</button>
                        </div>
                    </div>
                </div>
            </form>
            </div>

        </div>

        <div class="table-responsive text-nowrap">
            @if (count($list ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th>عنوان</th>
                            <th>رنگ</th>
                            <th>سایز</th>
                            <th>تعداد موجود</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $item)
                            <tr>
                                <td>{{ @$item->base_product->title }}</td>
                                <td>
                                    @if (@$item->color)
                                        <div class="btn px-4 py-3 border me-1"
                                            style="background : {{ @$item->color->hex_code }}">
                                        </div>
                                        {{ @$item->color->title }}
                                    @endif
                                </td>
                                <td>
                                    <div class="badge bg-label-secondary text-black">{{ $item->size->name }}</div>
                                </td>
                                <td class="">
                                    {{ $item->stock }}
                                </td>
                                <td>
                                    @if (Auth::user()->hasRole('admin.inventory-transaction.upper-inventory'))
                                        <button class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#seeModal{{ $item->id }}">
                                            افزایش موجودی
                                        </button>
                                        <div class="modal fade" id="seeModal{{ $item->id }}" tabindex="-1">
                                            @csrf
                                            <form method="POST" action="{{ route("admin.inventory-transaction.upper-inventory",$item->id) }}" class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                        <p class="modal-name text-dark m-0" id="exampleModalLabel">افزایش موجودی
                                                        </p>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        @csrf
                                                        <div class="form-group mb-4">
                                                            <input name="amount" placeholder="چند محصول اوردید ؟" class="number_checker form-control" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">افزایش</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            @else
                <div class="m-auto max-content text-center pb-6 mb-5 mt-4">
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="240px"alt="">
                    <p class="size-description text-center">چیزی یافت نشد !</p>
                </div>
            @endif
        </div>

        @if ($list->hasPages())
            <div class="d-flex justify-content-center mt-5 mb-3">
                {{ $list->links() }}
            </div>
        @endif
    </div>
@endsection
