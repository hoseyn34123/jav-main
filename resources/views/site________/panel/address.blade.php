@extends('layouts.site.panel-master')
@section("title_seo",'آدرس‌ های شما')

@section('css-panel')
    <link rel="stylesheet" href="{{ asset('site/css/vue-select.min.css') }}">
@endsection
@section('content-panel')
    <div id="address-manager">
        <div class="card-site-bg">



            <div v-if="addresses.length">
                <div class="d-none d-lg-flex justify-content-between align-items-center mb-2 pt-3">
                    <p class="m-0 fw-bold">آدرس‌ های شما</p>
                    <button @click='resetForm' type="button" class="btn p-0 m-0 text-primary fw-bold border-0"
                        data-bs-toggle="modal" data-bs-target="#Address">
                        <svg width="24" height="24" style="width: 22px;height: 22px" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                fill="var(--primary)" />
                        </svg>
                        افزودن آدرس
                    </button>
                </div>
                <div class="d-none d-lg-block pt-2">
                    <div class="d-flex gap-2 p-3 border mb-2 rounded-3">
                        <small class="col-2 p-0">
                            نام آدرس
                        </small>
                        <small class="col-3 p-0">
                            استان و شهر
                        </small>
                        <small class="col-4 p-0">
                            آدرس درون شهر
                        </small>
                        <small class="col-3 p-0">
                            عملیات
                        </small>
                    </div>
                    <div v-for="address in addresses" :key="address.id"
                        class="d-flex align-items-center gap-2 p-3 bg-body border mb-2 rounded-3">
                        <div class="col-2 p-0">
                            @{{ address.name }}
                        </div>
                        <div class="col-3 p-0">
                            @{{ address.state.name }} - @{{ address.city.name }}
                        </div>
                        <div class="col-4 p-0 d-flex">
                            <small>@{{ strLimit(address.location, 50) }}</small>
                        </div>
                        <div class="col-3 p-0">
                            <button @click='resetForm,openEditModal(address.id)' data-bs-toggle="modal" data-bs-target="#editAddress" class="btn btn-warning d-flex">
                                <i class="fs-5 d-flex m-0 p-0 align-self-center me-2 bi bi-pencil"></i>
                                ویرایش
                            </button>
                        </div>
                    </div>
                </div>
                <div class="d-lg-none">
                    <button type="button" @click='resetForm' data-bs-toggle="modal" data-bs-target="#Address" class="btn m-0 px-3 btn-site w-100 border-0" data-bs-toggle="modal"
                    data-bs-target="#walletModal">
                        <svg width="24" height="24" style="width: 22px;height: 22px" viewBox="0 0 24 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                fill="#fff" />
                        </svg>
                        افزودن آدرس
                    </button>

                    <div v-for="address in addresses" :key="address.id" class="border rounded-3 p-3 mt-3 bg-white">

                        <div class="mb-2">
                            <small class="text-muted">نام آدرس:</small><br>
                            <strong>@{{ address.name }}</strong>
                        </div>

                        <div class="mb-2">
                            <small class="text-muted">استان و شهر:</small><br>
                            <span>@{{ address.state.name }} - @{{ address.city.name }}</span>
                        </div>

                        <div class="mb-2">
                            <small class="text-muted">آدرس درون شهر:</small><br>
                            <span>@{{ strLimit(address.location, 50) }}</span>
                        </div>

                        <div class="text-end mt-3">
                            <button @click="resetForm, openEditModal(address.id)"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editAddress"
                                    class="btn btn-warning d-flex align-items-center justify-content-center w-100">
                                <i class="bi bi-pencil me-2"></i>
                                ویرایش
                            </button>
                        </div>
                    </div>
                </div>

            </div>
            <div v-else>
                <div class="text-center d-flex align-items-center justify-content-center flex-column">
                    <div style="width: 64px;height: 64px;"
                        class="bg-white rounded-circle text-primary border d-flex justify-content-center align-items-center">
                        <svg style="width: 24px;height: 24px;" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                        </svg>
                    </div>
                    <p class="mb-2 fw-bold mt-3 fs-5">آدرسی وجود ندارد</p>
                    <p class="mb-3 pb-1">میتوانید از این بخش آدرس های خود را وارد کنید</p>
                    <button class="btn btn-site border-0 d-flex gap-1 align-items-center" data-bs-toggle="modal"
                        data-bs-target="#Address">
                        <svg style="width: 22px;height: 22px" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12.998H13V18.998H11V12.998H5V10.998H11V4.99799H13V10.998H19V12.998Z"
                                fill="#fff" />
                        </svg>
                        افزودن آدرس
                    </button>
                </div>

            </div>
            <form @submit.prevent="submitEditAddress" class="modal fade" id="editAddress" tabindex="-1"
                aria-labelledby="editAddressLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
                    <div class="modal-content" v-if="address_id">
                        <div class="modal-header p-4">
                            <p class="modal-title fs-6 fw-bold" id="AddressLabel">ویرایش آدرس</p>
                            <button type="button" class="btn-close p-2" data-bs-dismiss="modal"></button>
                        </div>
                        <div :class="'modal-body ' + (loading ? 'disabled' : '')">

                            <div class="border border-danger text-danger rounded-3 p-2 mb-3" style="background: #ffecec" v-if='currentAddress().no_edit'>
                                <small>شما توانایی ویرایش این آدرس را ندارید زیرا سفارشی در حال ارسال به این آدرس است اگر آدرس اشتباه است با پشتیبانی تماس بگیرید و این موضوع را اطلاع دهید !</small>
                            </div>
                            <div :class="currentAddress().no_edit ? 'disabled' : null">
                            <input v-model="form.name" class="form-control" placeholder="نام آدرس" />
                            <small class="text-danger" v-if="errors.name">@{{ errors.name }}</small>

                            <div class="d-flex gap-2">
                                <div class="form-group w-100 mt-3 disabled">
                                    <label class="mb-1">استان</label>
                                    <input :value="currentAddress().state.name" class="form-control" />
                                </div>
                                <div class="form-group w-100 mt-3 disabled">
                                    <label class="mb-1">شهر</label>
                                    <input :value="currentAddress().city.name" class="form-control" />
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="mb-1">آدرس درون شهری</label>
                                <textarea v-model="form.location"
                                    placeholder="مثال :  تهران، تهرانسر، بلوار ... ، خیابان ... ، کوچه ... ، ساختمان ... ، طبقه ... واحد ..."
                                    class="form-control" rows="6"></textarea>
                            </div>
                            <small class="text-danger" v-if="errors.location">@{{ errors.location }}</small>

                            <input v-model="form.postal_code" class="form-control mt-3"
                                placeholder="کد پستی ( اختیاری )" />
                            <small class="text-danger" v-if="errors.postal_code">@{{ errors.postal_code }}</small>
                        </div>
                        </div>

                        <div :class="'modal-footer ' + ((loading || currentAddress().no_edit) ? 'disabled' : '')">
                            <button type="button" class="btn btn-p-site btn-secondary" data-bs-dismiss="modal">بیخیال
                                شدن</button>
                            <button type="submit" class="btn btn-site">ویرایش آدرس</button>
                        </div>
                    </div>
                </div>
            </form>
            <form @submit.prevent="submitAddress" class="modal fade" id="Address" tabindex="-1"
                aria-labelledby="AddressLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
                    <div class="modal-content">
                        <div class="modal-header p-4">
                            <p class="modal-title fs-6 fw-bold" id="AddressLabel">افزودن آدرس</p>
                            <button type="button" class="btn-close p-2" data-bs-dismiss="modal"></button>
                        </div>
                        <div :class="'modal-body ' + (loading ? 'disabled' : '')">

                            <input v-model="form.name" class="form-control" placeholder="نام آدرس" />
                            <small class="text-danger" v-if="errors.name">@{{ errors.name }}</small>

                            <div class="d-flex gap-2">

                                <div class="form-group w-100 mt-2">
                                    <label class="mb-1">استان</label>
                                    <v-select dir="rtl" :options="states" placeholder="استان را انتخاب کنید"
                                        label="name" :reduce="state => state.id" v-model="form.state_id"
                                        @input="fetchCities"></v-select>
                                    <small class="text-danger" v-if="errors.state_id">@{{ errors.state_id }}</small>
                                </div>

                                <div :class="'form-group w-100 mt-2 ' + (!String(form.state_id).length ? 'disabled' : '')">
                                    <label class="mb-1">شهر</label>
                                    <v-select dir="rtl" :options="cities" placeholder="شهر را انتخاب کنید"
                                        label="name" :reduce="city => city.id" v-model="form.city_id"></v-select>
                                    <small class="text-danger" v-if="errors.city_id">@{{ errors.city_id }}</small>
                                </div>

                            </div>
                            <div class="mt-3">
                                <label class="mb-1">آدرس درون شهری</label>
                                <textarea v-model="form.location"
                                    placeholder="مثال :  تهران، تهرانسر، بلوار ... ، خیابان ... ، کوچه ... ، ساختمان ... ، طبقه ... واحد ..."
                                    class="form-control" rows="6"></textarea>
                            </div>
                            <small class="text-danger" v-if="errors.location">@{{ errors.location }}</small>

                            <input v-model="form.postal_code" class="form-control mt-3"
                                placeholder="کد پستی ( اختیاری )" />
                            <small class="text-danger" v-if="errors.postal_code">@{{ errors.postal_code }}</small>

                        </div>

                        <div :class="'modal-footer ' + (loading ? 'disabled' : '')">
                            <button type="button" class="btn btn-p-site btn-secondary" data-bs-dismiss="modal">بیخیال
                                شدن</button>
                            <button type="submit" class="btn btn-site">افزودن آدرس</button>
                        </div>
                    </div>
                </div>

            </form>
        </div>

    </div>
@endsection
@section('js')
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('site/js/vue-select.min.js') }}"></script>
    <script>

        Vue.component('v-select', VueSelect.VueSelect);
        new Vue({
            el: '#address-manager',
            data: {
                addresses: [],
                states: [],
                cities: [],
                loading: false,
                errors: [],
                address_id: null,
                form: {
                    name: '',
                    state_id: '',
                    city_id: '',
                    location: '',
                    postal_code: '',
                }
            },
            async mounted() {
                this.fetchAddresses();
                this.fetchStates();
            },
            methods: {
                strLimit(text, limit = 60, end = '...') {
                    if (text.length <= limit) return text;
                    return text.slice(0, limit) + end;
                },
                async fetchAddresses() {
                    const res = await axios.get('{{ url('panel/address/get') }}');
                    this.addresses = res.data.data;
                },
                async fetchStates() {
                    const res = await axios.get(
                        '{{ url('panel/address/states') }}'); // فرض بر اینکه چنین API داری
                    this.states = res.data.data;
                },
                async fetchCities() {
                    if (!this.form.state_id) return;

                    const res = await axios.get(`{{ url('panel/address/cities') }}/${this.form.state_id}`);
                    this.form.city_id = null,
                        this.cities = res.data.data;
                },
                openEditModal(id) {
                    this.address_id = id;
                    let address = this.currentAddress();
                    this.form = {
                        name: address.name,
                        location: address.location,
                        postal_code: (address.postal_code ?? ''),
                    };

                },
                validateForm(is_edit = false) {
                    this.errors = {}; // پاک کردن خطاهای قبلی
                    let isValid = true;

                    if (!this.form.name) {
                        this.errors.name = 'نام الزامی است.';
                        isValid = false;
                    }

                    if (!this.form.state_id && !is_edit) {
                        this.errors.state_id = 'لطفاً یک استان انتخاب کنید.';
                        isValid = false;
                    }

                    if (!this.form.city_id && !is_edit) {
                        this.errors.city_id = 'لطفاً یک شهر انتخاب کنید.';
                        isValid = false;
                    }
                    const selectedCity = this.cities.find(city => city.id === this.form.city_id);
                    if (!selectedCity && !is_edit) {
                        this.errors.city_id = 'شهر انتخاب شده معتبر نیست یا به استان انتخابی تعلق ندارد.';
                        isValid = false;
                    }

                    if (!this.form.location) {
                        this.errors.location = 'آدرس دقیق الزامی است.';
                        isValid = false;
                    }
                    if (this.form.postal_code.length) {
                        if (!/^\d+$/.test(this.form.postal_code)) {
                            this.errors.postal_code = 'کد پستی فقط باید شامل ارقام باشد.';
                            isValid = false;
                        } else if (this.form.postal_code.length !== 10) {
                            this.errors.postal_code = 'کد پستی باید دقیقاً ۱۰ رقم باشد.';
                            isValid = false;
                        } else if (this.form.postal_code.startsWith('0')) {
                            this.errors.postal_code = 'کد پستی نمی‌تواند با صفر شروع شود.';
                            isValid = false;
                        }
                    }
                    return isValid;
                },
                async submitAddress() {
                    if (!this.validateForm()) return;
                    this.loading = true;
                    try {
                        const response = await axios.post('{{ url('panel/address/add') }}', this.form);
                        await this.fetchAddresses();
                        this.closeModal('Address');
                        this.resetForm();
                    } catch (err) {
                        error_submit = true;
                        new swal("خطا", "خطایی در افزودن رخ داده", "error");
                    }
                    this.loading = false;
                },
                closeModal(id){
                    bootstrap.Modal.getInstance(document.getElementById(id)).hide();
                    // // حذف کلاس‌های نمایشی از مودال
                    // modalEl.classList.remove('show');
                    // modalEl.classList.remove('d-block');
                    // modalEl.setAttribute('aria-hidden', 'true');
                    // modalEl.style.display = 'none';

                    // // حذف کلاس modal-open از body
                    // document.body.classList.remove('modal-open');

                    // // حذف backdrop اگه وجود داره
                    // const backdrop = document.querySelector('.modal-backdrop');
                    // if (backdrop) {
                    //     backdrop.remove();
                    // }
                },
                async submitEditAddress() {

                    if (!this.validateForm(true)) return;
                    this.loading = true;
                    // try {
                        const response = await axios.post('{{ url('panel/address/edit') }}/'+this.address_id, this.form);
                        await this.fetchAddresses();
                        this.closeModal('editAddress');

                        this.resetForm();
                    // } catch (err) {
                    //     error_submit = true;
                    //     new swal("خطا", "خطایی در افزودن رخ داده", "error");
                    // }
                    this.loading = false;
                },
                resetForm() {
                    this.errors = {};
                    this.form = {
                        name: '',
                        state_id: '',
                        city_id: '',
                        location: '',
                        postal_code: '',
                    };
                    this.cities = [];
                },
                currentAddress() {
                    return this.addresses.find(item => item.id == this.address_id);
                },
            }
        });
    </script>
@endsection
