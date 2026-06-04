@extends('layouts.admin.master')

@section('title', 'لیست سایز های '.$size_model->title)
@section('content')
    <style>
        .pcr-button {
            border: 1px solid #bbbbbb !important;
            width: 100% !important;
        }
    </style>

    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">
                @if (Auth::user()->hasRole('admin.size.create'))
                    <button
                        class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                        data-bs-target="#add_modal">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن سایز
                        </div>
                    </button>
                    <form class="modal fade" method="POST" action="{{ route('admin.size.create',$size_model->id) }}" id="add_modal"
                        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        @csrf

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                    <p class="modal-name text-dark" id="exampleModalLabel">افزودن سایز</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body px-6 pb-0">
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-2" for="name"> عنوان :</label>
                                        <input name="name" id="name" class="form-control" type="text"
                                            value="{{ old('name') }}">
                                    </div>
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
        <div class="table-responsive text-nowrap">
            @if (count($list ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: max-content">
                                <span class="icon-base bx bx-sort"></span>
                                ترتیب
                            </th>
                            <th>عنوان سایز</th>
                            <th>تاریخ ثبت</th>
                            @if (Auth::user()->hasAnyRole(['admin.size.edit', 'admin.size.delete']))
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
                                <td>{{ Str::limit($item->name, 60, '...') }}</td>
                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.size.edit', 'admin.size.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.size.edit'))
                                                <button class="btn btn-icon btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $item->id }}">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </button>

                                                <form class="modal fade" method="POST"
                                                    action="{{ route('admin.size.edit',['size_model_id' => $size_model->id, 'id' => $item->id]) }}"
                                                    id="editModal{{ $item->id }}" tabindex="-1">
                                                    @csrf

                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div
                                                                class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                                <p class="modal-name text-dark" id="exampleModalLabel">
                                                                    ویرایش سایز</p>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group mb-4">
                                                                    <label for="name{{ $item->id }}">عنوان:</label>
                                                                    <input type="text" name="name"
                                                                        value="{{ $item->name }}"
                                                                        id="name{{ $item->id }}"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">ثبت
                                                                    تغییرات</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.size.delete') && $item->isDeletable())
                                                <a href="{{ route('admin.size.delete',['size_model_id' => $size_model->id, 'id' => $item->id]) }}"
                                                    onclick="confirmDelete('آیا از حذف سایز اطمینان دارید ؟')"
                                                    type="button" class="btn btn-icon btn-danger">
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
                    <p class="size-description text-center">چیزی یافت نشد !</p>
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
                const sizeIds = Array.from(el.children).map(li => li.dataset.id);
                axios({
                    method: 'post',
                    url: '{{ route('admin.size.sort',$size_model->id) }}',
                    data: {
                        sizeIds
                    }
                })
            }
        });
    </script>
@endsection
