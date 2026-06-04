<x-admin-input count="255" title="عنوان" name="title"
    value="{{ @$data ? $data->getTextByLanguage('title', $lang->id) : '' }}" />
<x-admin-input :is-static-field="true" title="تصویر کاور" name="image" src="article-category" type='img'
    :value="@$data->image" />
<x-admin-input :is-static-field="true" title="دسته بندی" name="category_id" optionTitle="default_title"
    value="{{ @$data->category_id }}" type="select" :options="@$article_categories ?? []" />
<x-admin-input count="255" :is-static-field="true" title="لینک صفحه" name="url"
    class="url_box {{ @$data->is_static ? 'disable' : null }}" value="{{ @$data->url }}" />
<x-admin-input count="60" title="عنوان سئو" name="title_seo"
    value="{{ @$data ? $data->getTextByLanguage('title_seo', $lang->id) : '' }}" />
<x-admin-input count="160" title="توضیحات سئو" name="description_seo" type="textarea"
    value="{{ @$data ? $data->getTextByLanguage('description_seo', $lang->id) : '' }}" />
<x-admin-input count="255" title="توضیح کوتاه" name="little_description" type="textarea"
    value="{{ @$data ? $data->getTextByLanguage('little_description', $lang->id) : '' }}" />


<x-admin-input :is-static-field="true" title="مقالات مرتبط" name="related_articles" type="checkbox-list"
    optionTitle="default_title" :value="@$data?->related_articles()->pluck('articles.id')->toArray() ?? []" :options="@$related_articles ?? []" />

<div class="col-12 p-2">
    <x-admin-input :grid="false" title="توضیحات" name="description" type="ckeditor"
        value="{{ @$data ? $data->getTextByLanguage('description', $lang->id) : '' }}" />
</div>
