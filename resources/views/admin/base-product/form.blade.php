<x-admin-input count="255" title="عنوان مدل محصول" name="title" value="{{ @$data->title }}" />
<x-admin-input title="دسته بندی" name="category_id" optionTitle="title" value="{{ @$data->category_id }}" type="select"
    :options="@$product_categories ?? []" />

<div id="box_input_size_model_id" class="col-12 col-md-6 col-lg-4 p-2 pb-3">
    <div class="form-group ">
        <div class="d-flex w-100 align-items-center mb-1"><label for="input_size_model_id" class="form-label ">
                نوع سایز
            </label></div>
            <select v-model='size_model_id' @change="getSizes" name="size_model_id" id="input_size_model_id" class="form-select"
            style="padding-top: 9px; padding-bottom: 9px;">
            <option value="">نوع سایز را انتخاب کنید</option>
            @foreach ($size_models as $size_model)
            <option value="{{ $size_model->id }}" @selected(old('size_model_id') ? ($size_model->id == old('size_model_id')) : ($size_model->id == @$data->size_model_id))>{{ $size_model->title }}</option>
            @endforeach

        </select>
    </div>
</div>
{{-- <div class="col-12 col-md-6 col-lg-4 p-2 pb-3">
    <label class="form-label pb-1">
        <span>سایز های محصول</span>
    </label>

    <div class="checkbox-container">
        <label class="checkbox-option" v-for="size in sizes" :key="size.id">
            <input type="checkbox" name="sizes[]" :id="'size-' + size.id" :value="size.id"
                v-model="selectedSizes">
            <p class="m-0" :for="'size-' + size.id">@{{ size.name }}</p>
        </label>
    </div>
</div> --}}
<x-admin-input count="255" title="عنوان سئو" name="title_seo" value="{{ @$data->title_seo }}" />
<x-admin-input count="255" title="توضیحات سئو" name="description_seo" type="textarea"
    value="{{ @$data->description_seo }}" />

<div class="col-12 p-2">
    <x-admin-input :grid="false" title="توضیحات محصول" name="description" type="ckeditor"
        value="{{ @$data->description }}" />
</div>
{{-- @section('js')
    <style>
        .checkbox-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 0.75rem;
            background: #f8f9fa;
            border: 1px solid #dce1e5;
            border-radius: 0.5rem;
            padding: 1rem;
        }

        .checkbox-option {
            border: 1px solid #dce1e5;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            background: #fff;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .checkbox-option:hover,
        .checkbox-option:has(input:checked) {
            border-color: #7cabf0;
            background: #f1f7ff;
        }

        .checkbox-option input[type="checkbox"] {
            margin-left: 0.5rem;
            accent-color: #0d6efd;
        }

        /* استایل وقتی انتخاب شده */
        .checkbox-option-selected {
            background: #e7f1ff;
            border-color: #0d6efd;
            font-weight: bold;
        }
</style>
<script>
    document.querySelector('#input_size_model_id').addEventListener("change",()=>{
        formSubmitVue.getSizes();
    });
    const formSubmitVue = new Vue({
      el: '#formSubmit',
      data: {
        selectedSizes: [],
        sizes: [],
        isLoadingSizes: false
      },
      methods: {
        async getSizes() {
          this.isLoadingSizes = true;
          console.log(2343234);
          try {
            const response = await axios.get('{{ url('/admin/base-product/get-size-model/') }}/' + this.size_model_id); // آدرس API رو درست بذار
            this.sizes = response.data;
            console.log(this.sizes);
          } catch (error) {
            console.error('خطا در دریافت دسته‌بندی‌ها:', error);
          } finally {
            this.isLoadingSizes = false;
          }
        }
      }
    });
    </script>

@endsection --}}
