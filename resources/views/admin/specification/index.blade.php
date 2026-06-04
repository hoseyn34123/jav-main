@extends('layouts.admin.master')

@section('title', 'مدیریت مشخصات')
@section('content')

    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <div class="d-flex me-2">
                @if (Auth::user()->hasRole('admin.specification.create'))
                <a href="{{ route('admin.specification.create') }}" class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                    <i class="bx bx-plus me-sm-1"></i>
                    <div class="d-none d-sm-block">
                        افزودن مشخصات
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
                            <th style="width: max-content">
                                <span class="icon-base bx bx-sort"></span>
                                ترتیب
                            </th>
                            @foreach ($all_languages as $language)
                                <th>عنوان {{ $language->name }}</th>
                            @endforeach
                            @if (Auth::user()->hasAnyRole(['admin.specification.edit', 'admin.specification.delete']))
                                <th>عملیات</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0" id="sortable-list">
                        @foreach($list as $item)
                            <tr data-id="{{ $item->id }}">
                                <td style="width: max-content">
                                    <i class='bx bx-list-ul'></i>
                                </td>
                                @foreach ($all_languages as $language)
                                    <td class="text-black">{{ $item->getTextByLanguage('title', $language->id) }}</td>
                                @endforeach
                                @if (Auth::user()->hasAnyRole(['admin.specification.edit', 'admin.specification.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (!$item->parent_id)
                                                <a href="{{ route('admin.specification.values', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-info">
                                                    <span class="icon-base bx bx-list-ul"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.specification.edit'))
                                                <a href="{{ route('admin.specification.edit', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-warning">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.specification.delete'))
                                                <a href="{{ route('admin.specification.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از حذف مشخصات اطمینان دارید ؟')"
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
                    <img src="{{ asset("admin/img/empty-list.png") }}" width="300px"alt="">
                    <p class="color-description text-center">چیزی یافت نشد !</p>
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
                const specificationIds = Array.from(el.children).map(li => li.dataset.id);
                axios({
                    method: 'post',
                    url: '{{ route('admin.specification.sort') }}',
                    data: {
                        specificationIds
                    }
                })
            }
        });
    </script>
@endsection
