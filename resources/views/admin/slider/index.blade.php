@extends('layouts.admin.master')

@section('title', 'اسلایدر ها')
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
                @if (Auth::user()->hasRole('admin.slider.create'))
                    <a href="{{ route("admin.slider.create") }}"
                        class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن اسلایدر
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
                            <th>عنوان</th>
                            <th>عکس کامپیوتر</th>
                            <th>عکس موبایل</th>
                            <th>وضعیت</th>
                            @if (Auth::user()->hasAnyRole(['admin.slider.edit', 'admin.slider.delete']))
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
                                <td><a @if ($item->link) href="{{ $item->link }}" @endif >{{ Str::limit($item->title, 50, '...') }}</a></td>
                                <td><img src="{{ $item->get_image() }}" height="40px" alt=""></td>
                                <td><img src="{{ $item->get_image_mobile() }}" height="40px" alt=""></td>
                                <td>
                                    @if ($item->status == 1)
                                    <span class="badge btn-success">در حال نمایش</span>
                                    @else
                                    <span class="badge btn-danger">پنهان شده</span>
                                    @endif
                                </td>
                                @if (Auth::user()->hasAnyRole(['admin.slider.edit', 'admin.slider.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.slider.edit'))
                                                <a href="{{ route('admin.slider.edit', $item->id) }}" type="button"
                                                    class="btn btn-icon btn-warning">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </a>
                                            @endif
                                            @if (Auth::user()->hasRole('admin.slider.delete'))
                                                <a href="{{ route('admin.slider.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از اسلایدر اطمینان دارید ؟')"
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
                    <p class="slider-description text-center">چیزی یافت نشد !</p>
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
                const sliderIds = Array.from(el.children).map(li => li.dataset.id);
                axios({
                    method: 'post',
                    url: '{{ route('admin.slider.sort') }}',
                    data: {
                        sliderIds
                    }
                })
            }
        });
    </script>
@endsection
