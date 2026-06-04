<x-admin-input count="60" title="نام زبان" name="name" value="{{ @$data->name }}" />
<x-admin-input count="60" title="نام زبان به انگلیسی" name="en_name" value="{{ @$data->en_name }}" />
<x-admin-input count="60" title="نام زبان به همان زبان" name="native_name" value="{{ @$data->native_name }}" />
<x-admin-input :grid="false" title="آیا زبان راستچین است ؟" name="dir" type="checkbox"
    value="{{ @$data->dir == 'rtl' ? 1 : 0 }}" />
        {{-- <x-admin-input title="تصویر کامپیوتر" name="image" src="slider/main" type='img' :value="@$data->image" />
<x-admin-input title="تصویر موبایل" name="mobile_image" src="slider" type='img' :value="@$data->mobile_image" />
<x-admin-input count="255" title="لینک" name="link" value="{{ @$data->link }}" />
<x-admin-input :grid="false" title="نمایش در سایت" name="status" type="checkbox"
    value="{{ @$data->status ?? 1 }}" /> --}}
