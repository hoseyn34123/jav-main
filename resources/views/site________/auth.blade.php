@extends('layouts.site.master')

@section('content')
        <div id="auth" :class="'container ' + (isLoading ? 'disabled' : null)">
            <div v-if="step == 1" class="form-box bg-white align-content-center border my-lg-5 px-4 pb-lg-4 pt-lg-5 m-auto">
                <div class="col-12 col-md-9 mx-auto pb-5 pt-2">
                    <p class="m-0 mb-1 text-dark pt-4 h5 fw-bold text-center">ورود / ثبت نام</p>
                <p class="m-0 mt-2 text-description text-center">لطفا برای ادامه شماره همراه خود را وارد نمایید.</p>
                    <div class="position-relative input-number-box m-auto">
                        <input class="form-control bg-body mt-3 text-end" v-model="mobile" @keydown.enter="confirmCode" placeholder="شماره تلفن">
                        <div class="position-absolute translate-middle-y top-50 start-0 ms-3 disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" style="scale: 1.1" width="16" height="16"
                                fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                <path fill-rule="evenodd"
                                    d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                            </svg>
                        </div>
                    </div>
                    <p style="font-size: 14px" class="text-danger m-0 mt-3 fw-medium" v-if="error.length">
                        @{{ error }}</p>
                    <button @click="confirmCode" class="btn btn-site w-100 mt-3">
                        ادامه
                    </button>
                </div>
            </div>
            <div v-if="step == 2" class="form-box bg-white align-content-center border my-lg-5 px-4 pb-lg-4 pt-lg-5 m-auto">
                <div class="col-12 col-md-9 mx-auto pb-5 pt-2">
                <p class="m-0 mb-1 text-dark pt-4 h5 fw-bold text-center">ورود به حساب</p>
                <p class="m-0 mt-2 mb-1 text-description text-center">کد تایید ارسال شده به شماره زیر را وارد کنید.</p>
                <div class="d-flex justify-content-center align-items-center gap-4 mt-3 mb-2">
                    <p class="m-0 fw-medium">@{{ mobile }}</p>
                    <button @click="backToStepMobile" class="btn text-primary fw-medium p-0">
                        <svg class="bi bi-pencil align-self-center me-1" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
                          </svg>
                        ویرایش شماره
                    </button>
                </div>
                    <div class="d-flex justify-content-center gap-2 mt-3" dir="ltr">
                        <input
                            inputmode="numeric"
                            v-for="(digit, index) in otp"
                            :key="index"
                            v-model="otp[index]"
                            maxlength="1"
                            @input="focusNext(index, $event)"
                            @paste="handlePaste($event)"
                            @keydown.backspace="handleBackspace(index, $event)"
                            class="form-control text-center border rounded bg-body"
                            style="font-size: 18px;aspect-ratio: 1 / 1;"
                            ref="otpInputs"
                        />
                    </div>
                    <p style="font-size: 14px" class="text-danger m-0 mt-3 fw-medium" v-if="error.length">
                        @{{ error }}</p>
                    <button @click="submitCodeVerify" class="btn btn-site w-100 mt-3">
                        ارسال و ادامه
                    </button>

                    <p style="font-size: 14px" class="text-description m-0 mt-3" v-if="countdown > 0">
                        تا دریافت کد بعدی <span class="fw-medium text-primary">@{{ showTime() }} </span> مانده است
                    </p>
                    <p style="font-size: 14px" class="text-description m-0 mt-3" v-else>
                        برای دریافت کد اینجا  <span @click="confirmCode" class="fw-medium text-primary">اینجا</span> کنید
                    </p>
                </div>

            </div>
        </div>
@endsection
@section('footer-site')
    <div class="d-none d-lg-block">
        @include('layouts.site.blocks.footer')
    </div>
@endsection
@section('script')
    <script src="{{ asset('site/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>

    <script>
        new Vue({
            el: "#auth",
            data: {
                mobile: '',
                step: 1,
                otp: ['', '', '', '', ''],
                error: '',
                isLoading: false,
                countdown: 0,
            },
            methods: {
                confirmCode() {
                    if ((this.mobile ?? '').trim().length == 0) {
                        this.error = "لطفا شماره موبایل را وارد کنید !";
                        return false;
                    } else if ((this.mobile ?? '').trim().length != 11) {
                        this.error = "شماره موبایل باید 11 رقم باشد !";
                        return false;
                    } else {
                        this.error = '';
                    }
                    this.isLoading = true;
                    axios.post('{{ route('auth.set-code') }}', {
                            mobile: this.mobile,
                        })
                        .then((response) => {
                            this.step = 2;
                            this.startCountdown(response.data.remaining_seconds);
                            this.isLoading = false;
                        })
                        .catch(error => {
                            this.isLoading = false;
                            this.error = error.response?.data?.error || 'مشکلی پیش امده';
                        });
                },
                goToConfirmCodeForm() {
                    this.step = 2;
                },
                startCountdown(seconds) {
                    this.countdown = seconds;
                },
                showTime() {
                    const minutes = Math.floor(this.countdown / 60);
                    const seconds = this.countdown % 60;

                    const paddedSeconds = seconds < 10 ? '0' + seconds : seconds;
                    return `${minutes}:${paddedSeconds}`;
                },
                focusNext(index, event) {
                    const value = this.setNumeric(event.target.value);

                    if (!/^\d$/.test(value)) {
                        this.$set(this.otp, index, "");
                        return;
                    }

                    // رفتن به input بعدی
                    if (index < 5) {
                        const nextInput = this.$refs.otpInputs[index + 1];
                        if (nextInput) nextInput.focus();
                    }
                    },
                handleBackspace(index, event) {
                    const input = event.target;
                    const value = this.setNumeric(input.value);

                    // اگه باکس خالیه، برو به قبلی
                    if (value === "" && index > 0) {
                        const prevInput = this.$refs.otpInputs[index - 1];
                        if (prevInput) {
                        prevInput.focus();
                        this.$set(this.otp, index - 1, "");
                        }
                    }
                    },
                backToStepMobile(){
                    this.step = 1;
                    this.timer = null;
                    this.countdown = null;
                    this.otp = ['', '', '', '', '']
                },
                handlePaste(event) {
                    event.preventDefault();
                    const pasteData = this.setNumeric(event.clipboardData.getData("text").trim());

                    // فقط اعداد با طول مناسب مجازه
                    if (/^\d{5}$/.test(pasteData)) {
                        for (let i = 0; i < this.otp.length; i++) {
                        this.$set(this.otp, i, pasteData[i] || "");
                        }

                        // فوکوس روی آخرین خونه‌ای که پر شده
                        const lastIndex = Math.min(pasteData.length - 1, this.otp.length - 1);
                        this.$refs.otpInputs[lastIndex]?.focus();
                    }
                },
                setNumeric(input = ''){
                    const persianToEnglishMap = {
                        '۰': '0',
                        '۱': '1',
                        '۲': '2',
                        '۳': '3',
                        '۴': '4',
                        '۵': '5',
                        '۶': '6',
                        '۷': '7',
                        '۸': '8',
                        '۹': '9',
                        '٠': '0',
                        '١': '1',
                        '٢': '2',
                        '٣': '3',
                        '٤': '4',
                        '٥': '5',
                        '٦': '6',
                        '٧': '7',
                        '٨': '8',
                        '٩': '9',
                    };
                    const converted = input.replace(/[۰-۹٠-٩]/g, (d) => persianToEnglishMap[d] || d);
                    return converted.replace(/\D/g, '');
                },
                submitCodeVerify() {
                    this.error = '';
                    let confirm_code = '';
                    this.otp.forEach(number => {
                        confirm_code = confirm_code+this.setNumeric(number.trim());
                        if (String(this.setNumeric(number.trim())).length == 0) {
                            this.error = 'لطفا کد را کامل وارد کنید';
                        }
                    });
                    this.isLoading = true;
                    axios.post('{{ route("auth.send-code") }}', {
                        code: confirm_code,
                        mobile: this.mobile,
                        })
                        .then(() => {
                            this.isLoading = false;
                            const params = new URLSearchParams(window.location.search);
                            const backUrl = params.get('back-url');
                            if ((backUrl ?? '').trim().length) {
                                location.replace("{{ url('/') }}/"+backUrl);
                            }else{
                                location.replace("{{ route("panel.dashboard") }}");
                            }
                        })
                        .catch(error => {
                            this.error = error.response?.data?.error || 'کد اشتباه است';
                            this.isLoading = false;
                        });
                },
            },
            mounted(){
                setInterval(() => {
                    if (this.countdown > 0) {
                        this.countdown -= 1;
                    }
                }, 1000)
            },
            watch: {
                mobile(input) {
                    this.mobile = this.setNumeric(input);
                }
            }
        })
    </script>
@endsection
