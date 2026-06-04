@extends('layouts.admin.master')
@section('title', 'مشخصات ' . $base_product->title)
@section('content')

    <div class="card mb-6">
        <div class="card-header px-2 px-lg-5 d-flex justify-content-between align-items-center pb-3">
            <h5 class="mb-0 px-2 px-lg-3">@yield('title')</h5>
        </div>
        <div class="card-body px-2 px-lg-5">
            <div id="spec-manager">
                <!-- فرم افزودن مشخصه جدید -->
                <form @submit.prevent="addSpec" class="mb-3 d-flex gap-2">
                    <input v-model.trim="newSpec.key" class="form-control" placeholder="مشخصه (مثلاً رنگ)" />
                    <input v-model.trim="newSpec.value" class="form-control" placeholder="مقدار (مثلاً آبی)" />
                    <button class="btn btn-success">افزودن</button>
                </form>

                <!-- لیست قابل Drag & Drop -->
                <ul ref="specList" class="list-group">
                    <li v-for="(spec, index) in specs" :key="spec.id"
                        class="list-group-item ps-2 d-flex align-items-center gap-2">
                        <span class="drag-handle bx bx-move px-3" style="cursor:grab"></span>
                        <input @blur="syncSpecs" v-model="spec.key" class="form-control w-25" placeholder="مشخصه" />
                        <span> : </span>
                        <input @blur="syncSpecs" v-model="spec.value" class="form-control w-25" placeholder="مقدار" />

                        <button class="btn btn-danger btn-sm ms-auto" @click="removeSpec(index)">
                            حذف
                        </button>
                    </li>
                </ul>
                <p v-if="looding" class="text-success mb-0 mt-3">در حال ثبت اطلاعات</p>
                <!-- خروجی نهایی (برای تست) -->
            </div>

        </div>
    </div>

@endsection
@section('js')

    <script src="{{ asset('admin/js/sort.js') }}"></script>
    <script>
        new Vue({
            el: '#spec-manager',
            data: {
                specs: JSON.parse('@json($base_product->specs ?? [])'),
                newSpec: {
                    key: '',
                    value: ''
                },
                looding: false,
            },
            mounted() {
                this.sortable = new Sortable(this.$refs.specList, {
                    handle: '.drag-handle',
                    animation: 150,
                    onEnd: this.onDragEnd
                });
            },
            methods: {
                addSpec() {
                    if (!this.newSpec.key || !this.newSpec.value) return;

                    this.specs.push({
                        id: Date.now(),
                        key: this.newSpec.key,
                        value: this.newSpec.value
                    });

                    this.newSpec.key = '';
                    this.newSpec.value = '';

                    this.syncSpecs(); // سینک بعد از افزودن
                },
                removeSpec(index) {
                    Swal.fire({
                        title: 'آیا مطمئن هستید؟',
                        text: "آیا از حذف این مشخصه مطمئن هستید؟",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'بله، حذف کن!',
                        cancelButtonText: 'لغوش کن'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.specs.splice(index, 1);
                            this.syncSpecs(); // سینک بعد از حذف
                        }
                    });
                },
                onDragEnd(evt) {
                    const moved = this.specs.splice(evt.oldIndex, 1)[0];
                    this.specs.splice(evt.newIndex, 0, moved);
                    this.syncSpecs(); // سینک بعد از تغییر ترتیب
                },
                syncSpecs() {
                    this.looding = true;
                    axios.post('{{ route("admin.base-product.specs",$base_product->id) }}', this.specs)
                    .then(response => {
                        this.looding = false;
                    })
                    .catch(error => {
                        this.looding = false;
                        new swal("خطا",'خطا در ثبت اطلاعات','error');
                    });
                }
            }
        });
    </script>

@endsection
