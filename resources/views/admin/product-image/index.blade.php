@extends('layouts.admin.master')

@section('title', 'عکس های ' . $base_product->title)
@section('content')


    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">

                @if (Auth::user()->hasRole('admin.product-image.create'))
                    <button href="{{ route('admin.product-image.create', $base_product->id) }}"
                        class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                        data-bs-target="#add_modal">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن عکس
                        </div>
                    </button>
                    <form class="modal fade" enctype="multipart/form-data" method="POST"
                        action="{{ route('admin.product-image.create', $base_product->id) }}" id="add_modal" tabindex="-1"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        @csrf
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                    <p class="modal-title text-dark" id="exampleModalLabel">افزودن عکس</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body px-6 pb-0">
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-2" for="image">عکس ها :</label>
                                        <input name="image[]" accept="image/*" id="image" class="form-control"
                                            style="padding-top:9.5px;padding-bottom:9.5px;" multiple type="file">
                                    </div>
                                    <x-admin-input :grid="false" title="انتخاب رنگ" name="color_id" optionTitle="title"
                                        type="select" :options="@$colors ?? []" />
                                </div>
                                <div class="modal-footer px-6 pb-6 d-flex gap-3">
                                    <button type="submit" class="btn btn-primary px-5 py-3 m-0">افزودن</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @endif


            </div>
        </div>
        <div class="table-responsive text-nowrap" style="user-select: none">
            @if (count($list ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: max-content">
                                <span class="icon-base bx bx-sort"></span>
                                ترتیب
                            </th>
                            <th>عکس</th>
                            <th style="width: max-content">رنگ عکس</th>
                            <th>تاریخ ثبت</th>
                            @if (Auth::user()->hasAnyRole(['admin.product-image.edit', 'admin.product-image.delete']))
                                <th>عملیات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0" id="sortable-list">
                        @foreach ($list as $item)
                            <tr data-id="{{ $item->id }}">
                                <td style="width: max-content">
                                    <i class='bx bx-list-ul'></i>
                                </td>
                                <td>
                                    <img src="{{ $item->get_image() }}" height="50px" alt="">
                                </td>
                                <td>
                                    @if (@$item->color)
                                        <div class="btn px-4 py-3 border me-1" style="background : {{ @$item->color->hex_code }}"></div>
                                        {{ @$item->color->title }}
                                    @endif
                                </td>
                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.product-image.edit', 'admin.product-image.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.product-image.edit'))
                                                <button class="btn btn-icon btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $item->id }}">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </button>

                                                <form class="modal fade" method="POST"
                                                    action="{{ route('admin.product-image.edit', ['base_product_id' => $base_product->id, 'id' => $item->id]) }}"
                                                    id="editModal{{ $item->id }}" tabindex="-1">
                                                    @csrf

                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div
                                                                class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                                <p class="modal-title text-dark" id="exampleModalLabel">
                                                                    ویرایش رنگ عکس</p>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body pb-0">
                                                                <x-admin-input :grid="false" title="انتخاب رنگ"
                                                                    name="color_id" id="color_id_{{ @$item->color_id }}" optionTitle="title" value="{{ @$item->color->id }}" type="select"
                                                                    :options="@$colors ?? []" />
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">ثبت
                                                                    تغییرات</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.product-image.delete'))
                                                <a href="{{ route('admin.product-image.delete', ['base_product_id' => $base_product->id, 'id' => $item->id]) }}"
                                                    onclick="confirmDelete('آیا از حذف عکس اطمینان دارید ؟')" type="button"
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
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="240px"alt="">
                    <p class="product-image-description text-center">چیزی یافت نشد !</p>
                </div>
            @endif
        </div>

    </div>

@endsection
@section('js')
    <script src="{{ asset('admin/js/sort.js') }}"></script>
    <script>
        const el = document.getElementById('sortable-list');

        new Sortable(el, {
            animation: 150,
            onEnd: function() {
                const imageIds = Array.from(el.children).map(li => li.dataset.id);
                axios({
                    method: 'post',
                    url: '{{ route('admin.product-image.sort', $base_product->id) }}',
                    data: {
                        imageIds
                    }
                })
            }
        });
    </script>
@endsection
