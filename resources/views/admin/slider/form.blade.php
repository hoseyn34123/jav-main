@foreach ($all_languages as $language)
<x-admin-input count="255" class="dir-{{ $language->dir }}" title="عنوان عکس ( {{ $language->name }} )" name="title[{{ $language->en_name }}]" value="{{ @$data?->getTextByLanguage('title',$language->id) }}" />
@endforeach
<hr>
<x-admin-input title="تصویر کامپیوتر" name="image" src="slider/main" type='img' :value="@$data->image" />
<x-admin-input title="تصویر موبایل" name="mobile_image" src="slider/main" type='img' :value="@$data->mobile_image" />
<x-admin-input count="255" title="لینک" name="link" value="{{ @$data->link }}" />
<x-admin-input :grid="false" title="نمایش در سایت" name="status" type="checkbox"
    value="{{ @$data->status ?? 1 }}" />
