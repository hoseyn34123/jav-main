<x-admin-input count="255" title="عنوان" name="title"
    value="{{ @$data ? $data->getTextByLanguage('title', $lang->id) : '' }}" />
<x-admin-input :is-static-field="true" count="255" title="لینک محصول" name="url"
    value="{{ @$data->url }}" />
<x-admin-input :is-static-field="true" title="دسته بندی" name="category_id" optionTitle="default_title"
    value="{{ @$data->category_id }}" type="select" :options="@$product_categories ?? []" />
<x-admin-input count="60" title="عنوان سئو" name="title_seo"
    value="{{ @$data ? $data->getTextByLanguage('title_seo', $lang->id) : '' }}" />
<x-admin-input count="160" title="توضیحات سئو" name="description_seo" type="textarea"
    value="{{ @$data ? $data->getTextByLanguage('description_seo', $lang->id) : '' }}" />
<div class="col-12 p-2">
    <x-admin-input :grid="false" title="توضیحات" name="description" type="ckeditor"
        value="{{ @$data ? $data->getTextByLanguage('description', $lang->id) : '' }}" />
</div>
<x-admin-input :is-static-field="true" title="منتشر شده" name="status" type="checkbox"
    :value="@$data ? $data->status == 'published' : true" />
