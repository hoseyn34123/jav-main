@extends('layouts.admin.master')

@section('title', 'زبان ها')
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
                @if (Auth::user()->hasRole('admin.language.create'))
                    <a href="{{ route("admin.language.create") }}"
                        class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن زبان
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
                            <th>نام زبان</th>
                            <th>نام زبان به انگلیسی</th>
                            <th>نام زبان به همان زبان</th>
                            @if (Auth::user()->hasAnyRole(['admin.language.edit', 'admin.language.delete']))
                                <th>عملیات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0" id="sortable-list">
                        @foreach ($list as $key => $item)
                            <tr data-id="{{ $item->id }}">
                                <td style="width: max-content">
                                {{ $key + 1 }}
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->en_name }}</td>
                                <td>{{ $item->native_name }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.language.edit', 'admin.language.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.language.edit'))
                                                <a href="{{ route('admin.language.edit', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-warning">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.language.delete'))
                                                <a href="{{ route('admin.language.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از زبان اطمینان دارید ؟')"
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
                    <p class="language-description text-center">چیزی یافت نشد !</p>
                </div>
            @endif
        </div>

    </div>

@endsection

