@extends('layouts.admin.master')

@section('title', 'مقادیر مشخصه')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<div id="app" class="card mb-6">
    <div class="card-header px-5 d-md-flex justify-content-between align-items-center pb-3">
        <div class="mb-3 pb-md-0">
            <h5 class="mb-1">@yield('title') {{ $specification->default_title }}</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <input type="text" class="form-control" placeholder="جستجو ..." v-model="search" @input="doSearch">
            <button type="button" class="btn btn-primary text-white py-2 px-3 px-sm-4" @click="openAddModal">
                <i class="bx bx-plus me-sm-1"></i>
                <p class="mb-0 d-none d-sm-inline">افزودن</p>
            </button>
            <a href="{{ route('admin.specification.index') }}" class="btn btn-secondary text-white py-2 px-3 px-sm-4">
                <i class="bx bx-arrow-right me-sm-1"></i>
                <span >بازگشت</span>
            </a>
        </div>
    </div>
    <div class="card-body px-2 px-lg-5">
        <div class="table-responsive text-nowrap">
            <table class="table" v-if="list.length">
                <thead>
                    <tr>
                        <th>#</th>
                        @foreach ($all_languages as $lang)
                            <th>عنوان {{ $lang->name }}</th>
                        @endforeach
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(item, index) in list" :key="item.id">
                        <td class="text-black">@{{ item.id }}</td>
                        @foreach ($all_languages as $lang)
                            <td class="text-black" v-text="(item.titles || {})['{{ $lang->en_name }}'] || '—'"></td>
                        @endforeach
                        <td>
                            <div class="d-flex gap-3">
                                <button type="button" class="btn btn-icon btn-warning" @click="openEditModal(item)">
                                    <span class="icon-base bx bx-pencil"></span>
                                </button>
                                <button type="button" class="btn btn-icon btn-danger" @click="deleteValue(item.id, index)">
                                    <span class="icon-base bx bx-trash"></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div v-else class="m-auto max-content text-center pb-6 mb-5 mt-4">
                <img src="{{ asset('admin/img/empty-list.png') }}" width="300px" alt="">
                <p class="color-description text-center">@{{ search ? 'نتیجه‌ای یافت نشد' : 'مقداری ثبت نشده است' }}</p>
            </div>
        </div>
    </div>

    <div class="modal fade" id="valueModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                    <p class="modal-title text-dark">@{{ editMode ? 'ویرایش مقدار' : 'افزودن مقدار' }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-6">
                    <div class="form-group mb-4">
                        <label class="form-label">مشخصه</label>
                        <input type="text" class="form-control" value="{{ $specification->default_title }}" disabled>
                    </div>
                    @foreach ($all_languages as $lang)
                        <div class="form-group mb-4">
                            <label class="form-label">عنوان {{ $lang->name }}</label>
                            <input type="text" class="form-control dir-{{ $lang->dir }}" v-model="form.titles['{{ $lang->en_name }}']">
                        </div>
                    @endforeach
                </div>
                <div class="modal-footer px-6 pb-6 d-flex gap-3">
                    <button type="button" class="btn btn-secondary px-5 py-3 m-0" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-primary px-5 py-3 m-0" @click="saveValue">ذخیره</button>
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
        search: '',
        timer: null,
        editMode: false,
        editId: null,
        form: { titles: {} },
    },
    methods: {
        load() {
            var url = '{{ route('admin.specification.api-values') }}?specification_id={{ $specification->id }}';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            axios.get(url).then(function(res) {
                this.list = Array.isArray(res.data) ? res.data : [];
            }.bind(this)).catch(function() {
                this.list = [];
            }.bind(this));
        },
        doSearch: function() {
            var self = this;
            clearTimeout(this.timer);
            this.timer = setTimeout(function() { self.load(); }, 300);
        },
        resetForm: function() {
            this.form = { titles: {} };
            this.editMode = false;
            this.editId = null;
        },
        openAddModal: function() {
            this.resetForm();
            $('#valueModal').modal('show');
        },
        openEditModal: function(item) {
            this.editMode = true;
            this.editId = item.id;
            this.form = { titles: Object.assign({}, item.titles || {}) };
            $('#valueModal').modal('show');
        },
        saveValue: function() {
            var has = false;
            for (var k in this.form.titles) { if (this.form.titles[k] && this.form.titles[k].trim()) { has = true; break; } }
            if (!has) { alert('حداقل یک عنوان وارد کنید'); return; }

            var data = { titles: this.form.titles, specification_id: {{ $specification->id }} };
            var request;
            if (this.editMode) {
                request = axios.put('{{ route('admin.specification.api-values-update', '') }}/' + this.editId, data);
            } else {
                request = axios.post('{{ route('admin.specification.api-values-create') }}', data);
            }
            var self = this;
            request.then(function() {
                $('#valueModal').modal('hide');
                self.load();
            }).catch(function(err) {
                if (err.response && err.response.data && err.response.data.errors) {
                    var msgs = [];
                    for (var k in err.response.data.errors) { msgs = msgs.concat(err.response.data.errors[k]); }
                    alert(msgs.join('\n'));
                }
            });
        },
        deleteValue: function(id, index) {
            if (!confirm('حذف شود؟')) return;
            var self = this;
            axios.delete('{{ route('admin.specification.api-values-delete', '') }}/' + id).then(function() {
                self.list.splice(index, 1);
            });
        },
    },
    mounted: function() {
        this.load();
    },
});
</script>
@endsection
