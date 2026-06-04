@extends('layouts.admin.master')

@section('title', 'لیست کاربران')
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
                                    <label class="form-label mb-2" for="search_name">جستجوی نام کاربر :</label>
                                    <input name="name" id="search_name" class="form-control" type="text"
                                        value="{{ Request::get('name') }}">
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label mb-2" for="search_email">جستجوی ایمیل :</label>
                                    <input name="email" id="search_email" class="form-control" type="text"
                                        value="{{ Request::get('email') }}">
                                </div>
                            </div>
                            <div class="modal-footer px-6 pb-6 d-flex gap-3">
                                <a href="{{ URL::current() }}" class="btn btn-danger px-5 py-3 m-0 text-white">حذف فیلتر
                                    ها</a>
                                <button type="submit" class="btn btn-primary px-5 py-3 m-0">جستجو کردن</button>
                            </div>
                        </div>
                    </div>
                </form>
                @if (Auth::user()->hasRole('admin.user.create'))
                    <a href="{{ route('admin.user.create') }}" class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن کاربر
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
                            <th>نام کاربر</th>
                            <th>ایمیل</th>
                            <th>تاریخ عضویت</th>
                            @if (Auth::user()->hasAnyRole(['admin.user.edit','admin.user.delete']))
                            <th>عملیات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $item)
                            <tr>
                                <td class="text-black">{{ $item->id }}</td>
                                <td class="text-black">{{ $item->name }}</td>
                                <td class="text-black"><a href="mailto:{{ $item->email }}">{{ $item->email }}</a></td>
                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.user.edit','admin.user.delete']))
                                <td>
                                    <div class="d-flex gap-3">
                                        @if (Auth::user()->hasRole('admin.user.edit'))
                                            <a href="{{ route('admin.user.edit', $item->id) }}" type="button"
                                                class="btn btn-icon btn-warning">
                                                <span class="icon-base bx bx-pencil"></span>
                                            </a>
                                        @endif
                                        @if (Auth::user()->hasRole('admin.user.delete'))
                                            <a href="{{ route('admin.user.delete', $item->id) }}"
                                                onclick="confirmDelete('آیا از حذف کاربر اطمینان دارید ؟')" type="button"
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
