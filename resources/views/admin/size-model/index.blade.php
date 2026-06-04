@extends('layouts.admin.master')

@section('title', 'لیست مدل سایز ها')
@section('content')

    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">

                @if (Auth::user()->hasRole('admin.size-model.create'))
                    <a href="{{ route('admin.size-model.create') }}" class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن مدل سایز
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
                            <th>عنوان مدل سایز</th>
                            <th>تاریخ ثبت</th>
                            @if (Auth::user()->hasAnyRole(['admin.size-model.edit','admin.size-model.delete']))
                            <th>عملیات</th>
                            @endif

                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ Str::limit($item->title, 60, '...') }}</td>

                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.size-model.edit','admin.size-model.delete']))
                                <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.size-model.edit'))
                                                <a href="{{ route('admin.size-model.edit', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-warning">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.size.index'))
                                                <a href="{{ route('admin.size.index', $item->id) }}"
                                                    type="button" class="btn btn-icon btn-success">
                                                    <span class="icon-base bx bx-font-size"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.size-model.delete') && $item->isDeletable())
                                                <a href="{{ route('admin.size-model.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از حذف مدل سایز اطمینان دارید ؟')"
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
