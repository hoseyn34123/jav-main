@extends('layouts.site.panel-master')
@section("title_seo",'تراکنش‌ های کیف پول')
@section('content-panel')
    <div class="d-none d-lg-block">
        <div class="border bg-white rounded-3 py-3 px-4">
            <div class="d-flex justify-content-between align-items-center mb-3 pt-2">
                <h5 class="m-0 fw-bold">تراکنش‌ های کیف پول</h5>
                <button type="button" class="btn m-0 px-3 btn-site border-0" data-bs-toggle="modal"
                    data-bs-target="#walletModal">
                    <svg style="width: 20px;height: 20px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
                        <path
                            d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73z" />
                    </svg>
                    افزایش موجودی
                </button>
                <!-- Modal -->


            </div>

            <div class="mb-3">
                <div class="d-flex gap-2 p-3 border mb-2 rounded-3">
                    <small class="col-3 p-0">
                        مبلغ
                    </small>
                    <small class="col-3 p-0">
                        تاریخ
                    </small>
                    <small class="col-3 p-0">
                        نوع
                    </small>
                    <small class="col-3 p-0">
                        توضیحات
                    </small>
                </div>
                @foreach ($list as $item)
                    <div class="d-flex align-items-center gap-2 p-3 bg-body border mb-2 rounded-3">
                        <div class="col-3 p-0">
                            {{ jdate('j F Y - H:i', $item->created_at->timestamp) }}
                        </div>
                        <div class="col-3 p-0 fw-bold">
                            @if ($item->type == 'deposit')
                                <span class="text-success">{{ number_format($item->amount) }} تومان</span>
                            @elseif ($item->type == 'withdrawal')
                                <span class="text-danger">{{ number_format(abs($item->amount)) }} تومان</span>
                            @endif
                        </div>
                        <div class="col-3 p-0 d-flex">
                            @if ($item->type == 'deposit')
                                <span class="badge bg-success">شارژ</span>
                            @elseif ($item->type == 'withdrawal')
                                <span class="badge bg-danger">برداشت</span>
                            @endif
                        </div>
                        <div class="col-3 p-0">
                            <small>{{ $item->source_text }}</small>
                        </div>
                    </div>
                @endforeach
                @if (count($list ?? []))
                    {{ $list->links('site.pagination-custom') }}
                @endif
            </div>
        </div>
    </div>
    <div class="d-lg-none">
        @if (count($list))
        <button type="button" class="btn m-0 px-3 btn-site w-100 border-0" data-bs-toggle="modal"
                    data-bs-target="#walletModal">
                    <svg style="width: 20px;height: 20px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
                        <path
                            d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73z" />
                    </svg>
                    افزایش موجودی
        </button>
        <div class="mt-3">
            @foreach ($list as $item)
                <div class="border bg-white mt-2 rounded-3 p-3">
                    <div class="mb-2 d-flex justify-content-between">
                        <small class="text-muted">تاریخ:</small>
                        <small>{{ jdate('j F Y - H:i', $item->created_at->timestamp) }}</small>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <small class="text-muted">مبلغ:</small>
                        <small class="fw-bold {{ $item->type == 'deposit' ? 'text-success' : 'text-danger' }}">
                            {{ number_format(abs($item->amount)) }} تومان
                        </small>
                    </div>
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <small class="text-muted">نوع:</small>
                        @if ($item->type == 'deposit')
                            <span class="badge bg-success">شارژ</span>
                        @elseif ($item->type == 'withdrawal')
                            <span class="badge bg-danger">برداشت</span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">توضیحات:</small>
                        <small>{{ $item->source_text }}</small>
                    </div>
                </div>
            @endforeach

            @if (count($list ?? []))
                <div class="d-flex justify-content-center mt-2">
                    {{ $list->links('site.pagination-custom') }}
                </div>
            @endif
        </div>
        @else
            <div style="height: 60vh" class="text-center d-flex align-items-center justify-content-center flex-column">
                <div style="width: 64px;height: 64px;"
                    class="bg-white rounded-circle text-primary border d-flex justify-content-center align-items-center">
                    <svg style="width: 24px;height: 24px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
                        <path
                            d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73z" />
                    </svg>
                </div>
                <p class="mb-2 fw-bold mt-3 fs-5">تراکنشی وجود ندارد</p>
                <p class="mb-3 pb-1">از این بخش اعتبار خود را افزایش دهید</p>
                <button type="button" class="btn m-0 px-3 btn-site border-0" data-bs-toggle="modal"
                    data-bs-target="#walletModal">
                    <svg style="width: 20px;height: 20px;" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
                        <path
                            d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73z" />
                    </svg>
                    افزایش موجودی
                </button>
            </div>
        @endif
    </div>
    <form class="modal" method="POST" action="{{ route("panel.wallet.request") }}" id="walletModal" tabindex="-1" role="dialog" aria-labelledby="walletModalLabel"
                    aria-hidden="true" ref="modal">
                    @csrf
                    <div class="modal-dialog modal-dialog-centered modal-fullscreen-md-down">
                        <div class="modal-content" id="walletApp">
                            <div class="modal-header p-3 p-2">
                                <p class="modal-title fw-bold">افزایش موجودی</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center d-flex flex-column justify-content-center py-5 px-4">
                                <div class="form-group">
                                    <label class="mb-2">مبلغ ( @{{ (Number(amount)).toLocaleString() }} تومان )</label>
                                    <input inputmode="numeric" type="text" class="form-control text-center py-2" name="amount" v-model="amount" placeholder="مثلاً ۵۰,۰۰۰">
                                </div>

                                <div class="mt-3">
                                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                                        <button type="button" class="btn bg-body border text-dark" @click="amount = 100000">100,000</button>
                                        <button type="button" class="btn bg-body border text-dark" @click="amount = 250000">250,000</button>
                                        <button type="button" class="btn bg-body border text-dark" @click="amount = 500000">500,000</button>
                                    </div>
                                </div>
                            </div>
                            <div :class="'modal-footer ' + (!validaton() ? 'disabled' : '') ">
                                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" @click="submit">شارژ کیف پول</button>
                            </div>
                        </div>
                    </div>
                </form>
@endsection
@section('js')
    <script>
        new Vue({
            el: '#walletApp',
            data() {
                return {
                    amount: ''
                }
            },
            methods: {
                submit() {
                    if (!this.amount || this.amount < 1000) {
                        alert('لطفاً مبلغ معتبر وارد کنید.');
                        return;
                    }

                    // اینجا می‌تونی درخواست به سرور بفرستی یا ریدایرکت کنی
                    console.log('پرداخت مبلغ:', this.amount);
                    // مثال: window.location.href = `/wallet/pay?amount=${this.amount}`;

                    $('#walletModal').modal('hide'); // بستن مودال
                },
                validaton(){
                    if (!Number(this.amount)) {
                        return false;
                    }
                    if (this.amount < 1000) {
                        return false;
                    }
                    return true;
                }
            },
            watch: {
  amount(val) {
    // تبدیل اعداد فارسی و عربی به انگلیسی
    const persianDigits = '۰۱۲۳۴۵۶۷۸۹';
    const arabicDigits = '٠١٢٣٤٥٦٧٨٩';

    let cleaned = val.toString().replace(/[^\d۰-۹٠-٩]/g, ''); // حذف هر چیزی جز عدد
    cleaned = cleaned.replace(/[۰-۹]/g, d => persianDigits.indexOf(d)); // تبدیل فارسی
    cleaned = cleaned.replace(/[٠-٩]/g, d => arabicDigits.indexOf(d)); // تبدیل عربی

    // اگه مقدار تغییر کرده، آپدیتش کن
    if (cleaned !== val) {
      this.amount = cleaned;
    }
  }
}
        })
    </script>
@endsection
