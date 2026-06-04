<x-admin-input count="255" title="عنوان مدل سایز" name="title" value="{{ @$data->title }}" />
    <div class="col-12 p-2">
        <x-admin-input :grid="false" title="راهنمای سایز" name="guide" type="ckeditor"
        value="{{ @$data->guide }}" />
    </div>
