@extends('layouts.admin.master')
@section('title', 'مرتب‌سازی دسته‌بندی‌های صفحه اول')
@section('content')

<div class="card mb-6">
    <div class="card-header d-flex justify-content-between align-items-center pb-3">
        <h5 class="mb-0">مدیریت دسته‌بندی‌ها</h5>
    </div>
    <div class="card-body" id="category-sorter">
        <form @submit.prevent="addCategory" class="mb-3 d-flex gap-2">
            <select v-model="selectedCategoryId" class="form-select">
                <option value="" disabled>انتخاب دسته‌بندی</option>
                <option v-for="cat in allCategories" :value="cat.id" :disabled="selectedCategories.includes(cat.id)">
                    @{{ cat.title }}
                </option>
            </select>
            <button class="btn btn-success">افزودن</button>
        </form>

        <ul ref="categoryList" class="list-group">
            <li v-for="(id, index) in selectedCategories" :key="id" class="list-group-item d-flex align-items-center gap-2">
                <span class="drag-handle bx bx-move px-3" style="cursor: grab"></span>
                <span>@{{ getCategoryTitle(id) }}</span>
                <button class="btn btn-danger btn-sm ms-auto" @click="removeCategory(index)">حذف</button>
            </li>
        </ul>

        <p v-if="loading" class="text-success mt-3">در حال ثبت اطلاعات...</p>
    </div>
</div>

@endsection

@section('js')
<script src="{{ asset('admin/js/sort.js') }}"></script>
<script>
    new Vue({
        el: '#category-sorter',
        data: {
            selectedCategoryId: '',
            selectedCategories: @json($selected_categories ?? []),
            allCategories: @json($all_categories),
            loading: false,
            autoSaveTimeout: null
        },
        mounted() {
            this.sortable = new Sortable(this.$refs.categoryList, {
                handle: '.drag-handle',
                animation: 150,
                onEnd: this.onDragEnd
            });
        },
        methods: {
            addCategory() {
                const id = parseInt(this.selectedCategoryId);
                if (!id || this.selectedCategories.includes(id)) return;

                this.selectedCategories.push(id);
                this.selectedCategoryId = '';
                this.triggerSave();
            },
            removeCategory(index) {
                this.selectedCategories.splice(index, 1);
                this.triggerSave();
            },
            getCategoryTitle(id) {
                const found = this.allCategories.find(cat => cat.id == id);
                return found ? found.title : 'نامشخص';
            },
            onDragEnd(evt) {
                const moved = this.selectedCategories.splice(evt.oldIndex, 1)[0];
                this.selectedCategories.splice(evt.newIndex, 0, moved);
                this.triggerSave();
            },
            triggerSave() {
                clearTimeout(this.autoSaveTimeout);
                this.autoSaveTimeout = setTimeout(this.saveCategories, 500);
            },
            saveCategories() {
                this.loading = true;
                axios.post(`{{ route('admin.setting.first-page-categories') }}`, {
                    categories: this.selectedCategories
                }).then(() => {
                    this.loading = false;
                    console.log("Saved.");
                }).catch(() => {
                    this.loading = false;
                    Swal.fire('خطا!', 'مشکلی در ذخیره دسته‌بندی‌ها پیش آمد.', 'error');
                });
            }
        }
    });
</script>
@endsection
