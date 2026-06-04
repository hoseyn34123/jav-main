@extends('layouts.admin.master')

@section('title', 'سفارشات سایت')

@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
            <button class="btn btn-success text-white me-3 py-2 px-3 px-sm-4" data-bs-toggle="modal"
                    data-bs-target="#search_modal">
                    <i class="bx bx-search me-sm-1"></i>
                    <div class="d-none d-sm-block">
                        جستجو سفارشات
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
                                    <label class="form-label mb-2" for="search_id"> جستجوی شماره سفارش :</label>
                                    <input name="id" id="search_id" class="form-control" type="text"
                                        value="{{ Request::get('id') }}">
                                </div>
                                <div class="form-group mb-4">
                                    <label class="form-label mb-2" for="search_status">انتخاب وضعیت :</label>
                                    <select class="form-select" name="status" id="search_status"
                                        value='{{ Request::get('status') }}'>
                                        <option value="">وضعیت را انتخاب کنید</option>
                                        <option value="0" @selected(Request::get('status') == 0 && strlen(Request::get('status')))>در حال پرداخت</option>
                                        <option value="1" @selected(Request::get('status') == 1)>پرداخت شده</option>
                                        <option value="2" @selected(Request::get('status') == 2)>در حال ارسال</option>
                                        <option value="3" @selected(Request::get('status') == 3)>تحویل داد شده</option>
                                    </select>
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
        </div>

        <div class="table-responsive text-nowrap">
            @if (count($orders ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>کاربر</th>
                            <th>آدرس و اطلاعات گیرنده</th>
                            <th>وضعیت سفارش</th>
                            <th>هزینه نهایی</th>
                            <th>تاریخ ثبت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ @$order->user->name }}</td>
                                <td>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#showAddressModal{{ $order->id }}">
                                        مشاهده
                                    </button>
                                    <div class="modal fade" id="showAddressModal{{ $order->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                    <p class="modal-name text-dark m-0" id="exampleModalLabel">اطلاعات گیرنده سفارش #{{ $order->id }}</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body px-4">
                                                    <div class="row w-100 m-0 pb-3 pt-2 px-2">
                                                        <p class="m-0 p-0 pb-2 pe-2 col-12 fw-bold text-dark"><span class="fw-medium text-secondary">نام آدرس : </span>{{ $order->address->name }}</p>
                                                        <p class="m-0 p-0 pb-2 pe-2 col-6 fw-bold text-dark"><span class="fw-medium text-secondary">استان : </span>{{ $order->address->state->name }}</p>
                                                        <p class="m-0 p-0 pb-2 pe-2 col-6 fw-bold text-dark"><span class="fw-medium text-secondary">شهر : </span>{{ $order->address->city->name }}</p>
                                                        @if (strlen($order->address->postal_code))
                                                        <p class="m-0 p-0 pb-2 pe-2 col-12 fw-bold text-dark"><span class="fw-medium text-secondary">کد پستی : </span>{{ $order->address->postal_code }}</p>
                                                        @endif
                                                        <p class="m-0 p-0 pb-2 pe-2 col-12 fw-bold text-dark"><span class="fw-medium text-secondary">آدرس درون شهری : </span>{{ $order->address->location }}</p>
                                                        <hr>
                                                        <p class="m-0 p-0 pb-2 pe-2 col-6 fw-bold text-dark"><span class="fw-medium text-secondary">نام گیرنده : </span>{{ $order->recipient_name }}</p>
                                                        <p class="m-0 p-0 pb-2 pe-2 col-6 fw-bold text-dark"><span class="fw-medium text-secondary">شماره گیرنده : </span>{{ $order->recipient_mobile }}</p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-{{ $order->status_color }}">
                                        {{ $order->status_text }}
                                    </span>
                                </td>
                                <td class="text-success">
                                    {{ number_format($order->final_price ?? 0) }} تومان
                                </td>
                                <td>
                                    {{ $order->relative_created_at }}
                                </td>
                                <td class="d-flex gap-2">
                                    <div class="d-flex gap-3">
                                        @if (Auth::user()->hasRole('admin.order.show-detail'))
                                        <a href="{{ route('admin.order.show-detail', $order->id) }}" type="button"
                                            class="btn btn-warning">
                                            مشاهده سفارش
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
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="300px" alt="">
                    <p class="color-description text-center">چیزی یافت نشد!</p>
                </div>
            @endif
        </div>

        @if ($orders->hasPages())
            <div class="d-flex justify-content-center mt-5 mb-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
