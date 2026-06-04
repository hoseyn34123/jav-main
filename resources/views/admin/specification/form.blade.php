@foreach ($all_languages as $language)
<x-admin-input count="255" class="dir-{{ $language->dir }}" title="عنوان مشخصه ( {{ $language->name }} )" name="title[{{ $language->en_name }}]" value="{{ @$data?->getTextByLanguage('title',$language->id) }}" />
@endforeach
