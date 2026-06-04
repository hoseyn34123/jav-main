<x-admin-input count="255" title="نام کاربر" name="name" value="{{ @$data->name }}" />
<x-admin-input count="255" title="ایمیل" type="email" name="email" value="{{ @$data->email }}" />
<x-admin-input count="255" title="رمز عبور" type="password" name="password" />
<x-admin-input count="255" title="تکرار رمز عبور" type="password" name="repeat_password" />
