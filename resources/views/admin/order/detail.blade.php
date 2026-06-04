@extends('layouts.admin.master')
@section('title', 'سفارش شماره ' . $order->id . '#')
@section('content')

    <div class="card mb-6">
        <div class="card-header px-4 px-lg-5 d-flex justify-content-between align-items-center pb-3">
            <h5 class="mb-0">@yield('title')</h5>
        </div>
        <div class="card-body px-4 px-lg-5 text-dark">

            <div class="d-lg-none mb-4">
                <h6 class="fw-semibold mb-2">اطلاعات کلی سفارش</h6>
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>شماره سفارش:</span>
                        <span class="text-dark fw-medium">#{{ $order->id }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>تاریخ ثبت:</span>
                        <span class="text-dark fw-medium">{{ jdate('j F Y', $order->created_at->timestamp) }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>هزینه ارسال:</span>
                        <small>هزینه ارسال درب منزل دریافت می شود</small>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>مبلغ کل:</span>
                        <span class="fw-bold text-success">{{ number_format($order->final_price) }} تومان</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span>وضعیت پرداخت:</span>
                        <span class="fw-medium text-{{ $order->status_color }}">{{ $order->status_text }}</span>
                    </li>
                </ul>

                @if ($order->status === 1 && Auth::user()->hasRole('admin.order.to-cancel'))
                    <div class="text-start d-lg-flex">
                        <a onclick="confirmCancelOrder()" href="{{ route('panel.order.to-cancel', $order->id) }}"
                            class="btn btn-outline-danger rounded-pill px-4">لغو سفارش</a>
                        <p class="text-danger fw-semibold m-0 mt-2 mt-lg-0 align-self-center ps-lg-2"><small>مبلغ سفارش به
                                اعتبار پنل کاربری شما منتقل میشود !</small></p>
                    </div>
                @endif
            </div>

            <!-- بخش آدرس ارسال -->
            <div class="mb-4">
                <div style="background: rgba(0, 0, 0, 0.03)" class=" border rounded-3 p-3 small">
                    <h6 class="fw-semibold mb-2">اطلاعات تحویل گیرنده</h6>
                    <p class="m-0 mt-1">{{ $order->recipient_name }}</p>
                    <p class="m-0 mt-1">شماره تماس: {{ $order->recipient_mobile }}</p>
                    <p class="m-0 mt-1">{{ $order->address->state->name }} , {{ $order->address->city->name }} ,
                        {{ $order->address->location }}</p>
                    @if (strlen($order->address->postal_code))
                        <p class="m-0 mt-1">کدپستی: {{ $order->address->postal_code }}</p>
                    @endif
                    @if (($order->status === 2 || $order->status === 3) && $order->tracking)
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">اطلاعات پیک ارسالی</h6>
                            <p class="m-0 mt-1">نحوه ارسال : {{ $order->tracking_name }}</p>
                            <p class="m-0 mt-1">{{ (@$order->tracking && (@$order->tracking['courier'] == 'custom')) ? 'شماره تلفن' : 'کد رهگیری' }} : {{ $order->tracking['value'] }}</p>
                            @if (strlen($order->tracking_url))
                            <div class="pt-2"></div>
                            <a class="m-0" href="{{ $order->tracking_url }}">{{ $order->tracking_url }}</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- بخش محصولات سفارش‌داده‌شده -->
            <div class="mb-4">
                <h6 class="fw-semibold mb-3">محصولات سفارش داده شده</h6>
                <div class="border-top pt-3">
                    @foreach ($list as $item)
                        <div class="d-md-flex justify-content-between align-items-start mb-3 border-bottom pb-3">
                            <div class="d-flex ">
                                <img style="cursor: pointer" onclick="showImageInModal('{{ $item['large-image'] }}')" src="{{ $item['image'] }}" alt="محصول" class="rounded me-3 border" width="60"
                                    height="60">
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-semibold">{{ $item['title'] }}</p>
                                    <div class="d-flex flex-wrap small text-muted gap-3">
                                        <span class="d-none d-md-block">تعداد: {{ $item['quantity'] }}
                                            عدد</span>
                                        <span>سایز:
                                            {{ $item['size'] }}
                                        </span>
                                        <span class="d-flex align-items-center">رنگ:
                                            <span class="p-2 border rounded mx-1"
                                                style="background: {{ @$item['color']['hex_code'] }}"></span>
                                            {{ @$item['color']['title'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex d-md-block align-items-end justify-content-between pt-2 pt-md-0">
                                <span class="d-md-none">تعداد: {{ $item['quantity'] }} عدد</span>

                                @if ($item['final_price'] == $item['total_price'])
                                    <p class="text-dark text-end m-0">
                                        {{ number_format($item['final_price']) }} تومان
                                    </p>
                                @else
                                    <div class="text-end">
                                        <p class="m-0 fw-medium">
                                            <del class="text-description h6"
                                                style="opacity: 0.6">{{ number_format($item['total_price']) }}</del>
                                            <span class="bg-dark text-white px-2 py-0 rounded-3" style="font-size: 14px">%
                                                {{ App\Library\Helper::calculateDiscountPercentage($item['total_price'], $item['final_price']) }}
                                            </span>
                                        </p>
                                        <p class="text-dark m-0">
                                            {{ number_format($item['final_price']) }} تومان
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-none d-lg-block">
                <h6 class="fw-semibold mb-2">اطلاعات کلی سفارش</h6>
                <ul class="list-unstyled small text-muted mb-3">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>شماره سفارش:</span>
                        <span class="text-dark fw-medium">#{{ $order->id }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>تاریخ ثبت:</span>
                        <span class="text-dark fw-medium">{{ jdate('j F Y', $order->created_at->timestamp) }}</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>هزینه ارسال:</span>
                        <small>هزینه ارسال درب منزل دریافت می شود</small>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span>مبلغ کل:</span>
                        <span class="fw-bold text-success">{{ number_format($order->final_price) }} تومان</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span>وضعیت پرداخت:</span>
                        <span class="fw-medium text-{{ $order->status_color }}">{{ $order->status_text }}</span>
                    </li>
                </ul>

                @if ($order->status == 1 && Auth::user()->hasRole('admin.order.to-cancel'))
                    <div class="text-start d-lg-flex">
                        <a onclick="confirmCancelOrder()" href="{{ route('admin.order.to-cancel', $order->id) }}"
                            class="btn btn-outline-danger rounded-pill px-4">لغو سفارش</a>
                        <p class="text-danger fw-semibold m-0 mt-2 mt-lg-0 align-self-center ps-lg-2"><small>مبلغ سفارش به
                                اعتبار پنل کاربر منتقل میشود !</small></p>
                    </div>
                @endif
            </div>
            @if ($order->status == 2 && Auth::user()->hasRole('admin.order.print-qr'))
                <a href="{{ route('admin.order.print-qr', $order->id) }}" target="_blank" class="btn btn-outline-dark">
                    چاپ QR Code برای چسباندن روی بسته 📦
                </a>
            @endif
            @if ($order->status == 2 && Auth::user()->hasRole('admin.order.print-qr'))
            <div class="bg-body mt-4 rounded-3 border p-2 ps-lg-3 py-3 py-lg-2 d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">
                <small class="fw-semibold">زمانی که مطلع شدید بسته به دست مشتری رسیده است  کلیک کنید</small>
                <a onclick="confirmSuccessOrder()" href="{{ route('order-confirm-delivery', $order->id) . '?redirect=back&token=' . $order->delivery_token }}"
                    class="btn btn-success btn-p-site fw-bold mt-3 mt-lg-0"
                    >به دستش رسید</a>
            </div>
            @endif
        </div>
    </div>
    @if (($order->status == 1 || $order->status == 2) && Auth::user()->hasRole('admin.order.tracking'))
        <form method="POST" action="{{ route('admin.order.tracking', $order->id) }}" class="card px-4 px-lg-5 py-2">
            @csrf
            <h5 class="fw-semibold mt-3 mb-2 pb-2">اطلاعات پیک ارسالی</h5>
            <div class="text-start gap-3 d-lg-flex align-items-end">
                <div class="mb-3 pb-2 px-0">
                    <label for="courier" class="block mb-2 text-sm font-medium text-gray-700">شرکت حمل‌ونقل</label>
                    <select id="courier" name="courier" class="form-select">
                        <option value="">نحوه ارسال را انتخاب کنید</option>
                        <option @selected(@$order->tracking['courier'] == 'tipax') value="tipax">تیپاکس</option>
                        <option @selected(@$order->tracking['courier'] == 'post') value="post">پست پیشتاز ( شرکت ملی پست )</option>
                        <option @selected(@$order->tracking['courier'] == 'chapar') value="chapar">چاپار</option>
                        <option @selected(@$order->tracking['courier'] == 'alopeyk') value="alopeyk">الوپیک</option>
                        <option @selected(@$order->tracking['courier'] == 'custom') value="custom">پیک شخصی</option>
                    </select>
                </div>
                <div class="mb-3 pb-2 px-0">
                    <label for="value" class="block mb-2 text-sm font-medium text-gray-700">کد رهگیری ( برای پیک شخصی
                        شماره تلفن )</label>
                    <input id="value" class="form-control" value="{{ @$order->tracking['value'] }}" name="value"
                        type="text">
                </div>
                <div class="col-12 col-lg-2 mb-lg-3 pb-2">
                    <button class="btn btn-{{ $order->status == 2 ? 'warning' : 'primary' }} py-2 w-100">
                        {{ $order->status == 2 ? 'ویرایش' : 'ثبت اطلاعات' }}
                    </button>
                </div>
            </div>
        </form>
    @endif
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-body text-center">
              <img id="modalImage" style="max-height: 600px;" src="" class="img-fluid rounded" alt="Modal Image">
            </div>
          </div>
        </div>
      </div>
@endsection
@section('js')
<script>
    function showImageInModal(imageUrl) {
      // ست کردن عکس
      document.getElementById('modalImage').src = imageUrl;
      // باز کردن مودال
      let modal = new bootstrap.Modal(document.getElementById('imageModal'));
      modal.show();
    }
  </script>
    <script>
        function confirmCancelOrder() {
            event.preventDefault();
            let url = event.target.href;
            Swal.fire({
                title: 'آیا مطمئن هستید؟',
                text: 'ایا میخواهید سفارش کاربر را لغو کنید ؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'بله، لغو!',
                cancelButtonText: 'نه! نمیخوام'
            }).then((result) => {
                if (result.isConfirmed) {
                    let aTag = document.createElement('a');
                    aTag.href = url;
                    aTag.click();
                }
            });
        }
        function confirmSuccessOrder() {
    event.preventDefault();
    let url = event.target.href;
    Swal.fire({
      title: 'آیا مطمئن هستید؟',
      text: 'ایا واقعا سفارش به دست مشتری رسیده است ؟',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: 'green',
      cancelButtonColor: 'red',
      confirmButtonText: 'بله، به دستش رسید !',
      cancelButtonText: 'نه !'
    }).then((result) => {
      if (result.isConfirmed) {
        let aTag = document.createElement('a');
        aTag.href = url;
        aTag.click();
      }
    });
}
    </script>
@endsection
