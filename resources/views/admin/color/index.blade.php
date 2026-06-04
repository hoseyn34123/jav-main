@extends('layouts.admin.master')

@section('title', 'لیست رنگ ها')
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

                            </div>
                            <div class="modal-footer px-6 pb-6 d-flex gap-3">
                                <a href="{{ URL::current() }}" class="btn btn-danger px-5 py-3 m-0 text-white">حذف فیلتر
                                    ها</a>
                                <button type="submit" class="btn btn-primary px-5 py-3 m-0">جستجو کردن</button>
                            </div>
                        </div>
                    </div>
                </form>
                @if (Auth::user()->hasRole('admin.color.create'))
                    <button href="{{ route('admin.color.create') }}"
                        class="btn btn-primary text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                        data-bs-target="#add_modal">
                        <i class="bx bx-plus me-sm-1"></i>
                        <div class="d-none d-sm-block">
                            افزودن رنگ
                        </div>
                    </button>
                    <form class="modal fade" method="POST" action="{{ route('admin.color.create') }}" id="add_modal"
                        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        @csrf

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                    <p class="modal-title text-dark" id="exampleModalLabel">افزودن رنگ</p>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body px-6 pb-0">
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-2" for="title"> عنوان :</label>
                                        <input name="title" id="title" class="form-control" type="text"
                                            value="{{ old('title') }}">
                                    </div>
                                    <div class="form-group mb-4">
                                        <label class="form-label mb-2" for="colorInput">رنگ :</label>
                                        <div class="color-picker w-100"></div>
                                        <input name="hex_code" id="colorInput" class="form-control" type="hidden">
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
                            <th>#</th>
                            <th>عنوان رنگ</th>
                            <th>رنگ</th>
                            <th>تاریخ ثبت</th>

                            @if (Auth::user()->hasAnyRole(['admin.color.edit', 'admin.color.delete']))
                                <th>عملیات</th>
                            @endif

                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ Str::limit($item->title, 60, '...') }}</td>
                                <td>
                                    <div class="btn px-4 py-3 border" style="background : {{ $item->hex_code }}"></div>
                                </td>
                                <td class="text-black">{{ jdate('j F Y', $item->created_at->timestamp) }}</td>
                                @if (Auth::user()->hasAnyRole(['admin.color.edit', 'admin.color.delete']))
                                    <td>
                                        <div class="d-flex gap-3">
                                            @if (Auth::user()->hasRole('admin.color.edit'))
                                                <button class="btn btn-icon btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $item->id }}">
                                                    <span class="icon-base bx bx-pencil"></span>
                                                </button>

                                                <form class="modal fade" method="POST"
                                                    action="{{ route('admin.color.edit', $item->id) }}"
                                                    id="editModal{{ $item->id }}" tabindex="-1">
                                                    @csrf

                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div
                                                                class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                                <p class="modal-title text-dark" id="exampleModalLabel">
                                                                    ویرایش رنگ</p>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="form-group mb-4">
                                                                    <label for="title{{ $item->id }}">عنوان:</label>
                                                                    <input type="text" name="title"
                                                                        value="{{ $item->title }}"
                                                                        id="title{{ $item->id }}"
                                                                        class="form-control">
                                                                </div>
                                                                <div class="form-group">
                                                                    <label
                                                                        for="colorInput{{ $item->id }}">رنگ:</label>
                                                                    <div class="color-picker"
                                                                        id="colorPicker{{ $item->id }}"></div>
                                                                    <input type="hidden" name="hex_code"
                                                                        id="colorInput{{ $item->id }}"
                                                                        value="{{ $item->hex_code }}">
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
                                            @if (Auth::user()->hasRole('admin.color.delete') && $item->isDeletable())
                                                <a href="{{ route('admin.color.delete', $item->id) }}"
                                                    onclick="confirmDelete('آیا از حذف رنگ اطمینان دارید ؟')"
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
@section('js')


    <link rel="stylesheet" href="{{ asset('admin/css/pickr.css') }}" />
    <script src="{{ asset('admin/js/pickr.js') }}"></script>


    <script>
        document.querySelectorAll('.color-picker').forEach((el) => {
            const id = el.id.replace('colorPicker', ''); // مثلاً "3" از "colorPicker3"
            const defaultColor = document.getElementById('colorInput' + id).value || '#000000';

            const pickr = Pickr.create({
                el: el,
                theme: 'classic',
                default: defaultColor,
                components: {
                    preview: true,
                    opacity: false,
                    hue: true,
                    interaction: {
                        hex: true,
                        rgba: false,
                        input: false,
                        clear: false,
                        save: false
                    }
                }
            });

            pickr.on('change', (color) => {
                const hex = color.toHEXA().toString();

                document.getElementById('colorInput' + id).value = hex;
                document.getElementById('colorInput' + id).previousElementSibling.querySelector('button')
                    .style.setProperty('--pcr-color', hex);
            });
        });
    </script>
@endsection
