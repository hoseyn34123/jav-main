@extends('layouts.admin.master')

@section('title', 'موجودی محصولات')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<div id="app" class="card mb-6">
    <div class="card-header px-5 d-md-flex justify-content-between align-items-center pb-3">
        <div class="mb-3 pb-md-0">
            <h5 class="mb-1">@yield('title') {{ $product->default_title }}</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-primary text-white py-2 px-3 px-sm-4" @click="openAddModal">
                <i class="bx bx-plus me-sm-1"></i>
                <p class="mb-0 d-none d-sm-inline">افزودن موجودی</p>
            </button>
            <a href="{{ route('admin.product.index') }}" class="btn btn-secondary text-white py-2 px-3 px-sm-4">
                <i class="bx bx-arrow-right me-sm-1"></i>
                <span>بازگشت</span>
            </a>
        </div>
    </div>
    <div class="card-body px-2 px-lg-5">
        <div class="table-responsive text-nowrap">
            <table class="table" v-if="list.length">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>SKU</th>
                        <th>قیمت</th>
                        <th>موجودی</th>
                        <th>مشخصات</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in list" :key="item.id">
                        <td class="text-black">@{{ item.id }}</td>
                        <td class="text-black">@{{ item.sku || '—' }}</td>
                        <td class="text-black">@{{ Number(item.price).toLocaleString() }} تومان</td>
                        <td class="text-black">@{{ item.stock_count }}</td>
                        <td>
                            <span v-for="(spec, i) in item.specifications" :key="spec.id">
                                <span class="badge bg-label-info me-1">@{{ spec.group_title }}: @{{ spec.title }}</span>
                            </span>
                            <span v-if="!item.specifications.length" class="text-muted">—</span>
                        </td>
                        <td>
                            <div class="d-flex gap-3">
                                <button type="button" class="btn btn-icon btn-warning" @click="openEditModal(item)">
                                    <span class="icon-base bx bx-pencil"></span>
                                </button>
                                <button type="button" class="btn btn-icon btn-danger" @click="deleteVariant(item.id, index)">
                                    <span class="icon-base bx bx-trash"></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="m-auto max-content text-center pb-6 mb-5 mt-4">
                <img src="{{ asset('admin/img/empty-list.png') }}" width="300px" alt="">
                <p class="color-description text-center">موجودی ثبت نشده است</p>
            </div>
        </div>
    </div>

    <div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                    <p class="modal-title text-dark">@{{ editMode ? 'ویرایش موجودی' : 'افزودن موجودی' }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-6">
                    <div class="row">
                        <div class="col-6 mb-4">
                            <label class="form-label">SKU</label>
                            <input type="text" class="form-control" v-model="form.sku" placeholder="کد محصول">
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label">قیمت (تومان)</label>
                            <input type="text" class="form-control price_input" v-model="form.price" placeholder="0">
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label">موجودی</label>
                            <input type="text" class="form-control number_checker" v-model="form.stock_count" placeholder="0">
                        </div>
                    </div>
                    <div v-if="specGroups.length" class="mt-3">
                        <hr>
                        <p class="fw-bold mb-3">مشخصات</p>
                        <div v-for="group in specGroups" :key="group.group_id" class="mb-4">
                            <label class="form-label">@{{ group.group_title }}</label>
                            <select class="form-select" v-model="form.spec_map[group.group_id]">
                                <option value="">انتخاب کنید</option>
                                <option v-for="val in group.values" :key="val.id" :value="val.id">@{{ val.title }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-6 pb-6 d-flex gap-3">
                    <button type="button" class="btn btn-secondary px-5 py-3 m-0" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-primary px-5 py-3 m-0" @click="saveVariant">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
<script>
axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

new Vue({
    el: '#app',
    data: {
        list: [],
        specGroups: [],
        editMode: false,
        editId: null,
        form: {
            sku: '',
            price: '',
            stock_count: '',
            spec_map: {},
        },
    },
    methods: {
        load() {
            var self = this;
            axios.get('{{ route('admin.product.api-variants', $product->id) }}').then(function(res) {
                self.list = Array.isArray(res.data) ? res.data : [];
            }).catch(function() {
                self.list = [];
            });
        },
        loadSpecs() {
            var self = this;
            axios.get('{{ route('admin.product.api-variant-specs', $product->id) }}').then(function(res) {
                self.specGroups = Array.isArray(res.data) ? res.data : [];
            }).catch(function() {
                self.specGroups = [];
            });
        },
        resetForm() {
            this.form = { sku: '', price: '', stock_count: '', spec_map: {} };
            this.editMode = false;
            this.editId = null;
        },
        openAddModal() {
            this.resetForm();
            $('#variantModal').modal('show');
        },
        openEditModal(item) {
            this.editMode = true;
            this.editId = item.id;
            var spec_map = {};
            var self = this;
            if (item.spec_ids && item.spec_ids.length) {
                self.specGroups.forEach(function(g) {
                    var found = null;
                    item.spec_ids.forEach(function(sid) {
                        g.values.forEach(function(v) {
                            if (v.id == sid) found = sid;
                        });
                    });
                    if (found) spec_map[g.group_id] = found;
                });
            }
            this.form = {
                sku: item.sku || '',
                price: item.price || '',
                stock_count: item.stock_count || '',
                spec_map: spec_map,
            };
            $('#variantModal').modal('show');
        },
        saveVariant() {
            var self = this;
            if (!this.form.price || Number(this.form.price) <= 0) {
                alert('قیمت را وارد کنید');
                return;
            }
            var spec_ids = [];
            for (var gid in this.form.spec_map) {
                if (this.form.spec_map[gid]) {
                    spec_ids.push(this.form.spec_map[gid]);
                }
            }
            var data = {
                sku: this.form.sku,
                price: this.form.price,
                stock_count: this.form.stock_count || 0,
                specification_ids: spec_ids.length ? spec_ids : null,
            };
            var request;
            if (this.editMode) {
                request = axios.put('{{ route('admin.product.api-variants-update', '') }}/' + this.editId, data);
            } else {
                request = axios.post('{{ route('admin.product.api-variants-create', $product->id) }}', data);
            }
            request.then(function() {
                $('#variantModal').modal('hide');
                self.load();
            }).catch(function(err) {
                if (err.response && err.response.data && err.response.data.errors) {
                    var msgs = [];
                    for (var k in err.response.data.errors) {
                        msgs = msgs.concat(err.response.data.errors[k]);
                    }
                    alert(msgs.join('\n'));
                }
            });
        },
        deleteVariant(id, index) {
            if (!confirm('حذف شود؟')) return;
            var self = this;
            axios.delete('{{ route('admin.product.api-variants-delete', '') }}/' + id).then(function() {
                self.list.splice(index, 1);
            });
        },
    },
    mounted() {
        this.load();
        this.loadSpecs();
    },
});
</script>
@endsection
