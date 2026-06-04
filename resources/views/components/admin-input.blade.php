@if (($type == 'ckeditor' && !App\Library\Helper::isMobile()) || $type != 'ckeditor')

    @if ($grid)
        <div id="box_input_{{ $name }}" class="col-12 col-md-6 col-lg-4 p-2 pb-3">
    @endif
    <div @if (!$grid) id="box_input_{{ $name }}" @endif
        class="form-group {{ $class }}">
        @if ($type !== 'checkbox')
            <div dir="rtl" class="d-flex w-100 align-items-center mb-1">
                <label class="form-label {{ @$rules['required'] || $required ? 'required' : null }}"
                    for="{{ $id ?? 'input_' . $name }}">
                    {{ $title }} <span id="{{ $id ?? 'input_' . $name }}_span"></span>
                    @if ($isStaticField)
                        <span class="fw-bold text-primary fs-tiny">( در همه زبان ها یکی است )</span>
                    @endif
                </label>
                @if ($count && $type !== 'password')
                    <p class="m-auto me-1" id="{{ $id ?? 'input_' . $name }}_counter" dir="ltr">
                        {{ mb_strlen(trim(@old($name) ?? (@$value ?? ''))) }} / {{ $count }}</p>
                @endif
                @if ($type == 'image')
                    <button type="button"
                        class="btn p-0 d-flex m-auto me-1 @if (file_exists('uploads/' . $src . '/' . @$value['name']) && @$value['name']) text-danger @else text-primary @endif"
                        style="font-size: 15px" data-bs-toggle="modal"
                        data-bs-target="#{{ $id ?? 'input_' . $name }}_modal">
                        جزئیات بیشتر
                    </button>
                @endif
                @if ($type == 'img' && @$value && file_exists('uploads/' . $src . '/main/' . @$value))
                    <button type="button"
                        class="btn p-0 d-flex m-auto me-1 @if (file_exists('uploads/' . $src . '/' . @$value) && @$value) text-danger @else text-primary @endif"
                        style="font-size: 15px" data-bs-toggle="modal"
                        data-bs-target="#{{ $id ?? 'input_' . $name }}_modal">
                        مشاهده عکس
                    </button>
                @endif
            </div>
        @endif

        @switch($type)
            @case('text')
                <input {{ $space }}
                    @if ($count) oninput="str_counter_input({{ $count }})" @endif
                    name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}" class="form-control" type="text"
                    value="{{ @old($name) ?? @$value }}">
            @break

            @case('image')
                <input {{ $space }} name="{{ $name }}[file]" accept="image/*"
                    id="{{ $id ?? 'input_' . $name }}" class="form-control" style="padding-top:9.5px;padding-bottom:9.5px;"
                    type="file">
                <div class="modal fade" id="{{ $id ?? 'input_' . $name }}_modal" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                <p class="modal-title text-dark" id="exampleModalLabel">جزئیات بیشتر عکس</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-6 pb-0">
                                @if (file_exists('uploads/' . $src . '/main/' . @$value['name']) && @$value['name'])
                                    <div class="d-flex justify-content-center mb-4">
                                        <img src="{{ asset('uploads/' . $src . '/main/' . @$value['name']) }}"
                                            class="rounded-1" width="250px" />
                                    </div>
                                @endif
                                <x-admin-input count="255" value="{{ @old($name)['title'] ?? @$value['title'] }}"
                                    title="عنوان عکس" name="{{ $name }}[title]" class="mb-3" :grid="false" />
                                <x-admin-input count="255" value="{{ @old($name)['alt'] ?? @$value['alt'] }}"
                                    title="alt عکس" name="{{ $name }}[alt]" class="mb-3" :grid="false" />
                            </div>
                            <div class="modal-footer px-6 pb-6 d-flex gap-3">
                                @if (Route::current()->parameter('id') &&
                                        @$value['name'] &&
                                        file_exists('uploads/' . $src . '/main/' . @$value['name']) &&
                                        @$value['name']
                                )
                                    <a href="{{ url("admin/$src/delete-image/" . Route::current()->parameter('id') . '/' . $name) }}"
                                        class="btn btn-danger px-5 py-3 m-0">حذف عکس</a>
                                @endif
                                <button type="button" data-bs-dismiss="modal" aria-label="Close"
                                    class="btn btn-primary px-5 py-3 m-0">تایید کردن</button>
                            </div>
                        </div>
                    </div>
                </div>
            @break

            @case('img')
                <input {{ $space }} name="{{ $name }}" accept="image/*" id="{{ $id ?? 'input_' . $name }}"
                    class="form-control" style="padding-top:9.5px;padding-bottom:9.5px;" type="file">
                <div class="modal fade" id="{{ $id ?? 'input_' . $name }}_modal" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                <p class="modal-title text-dark" id="exampleModalLabel">جزئیات بیشتر عکس</p>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-6 py-4">
                                @if (file_exists('uploads/' . $src . '/main/' . @$value) && @$value)
                                    <div class="d-flex justify-content-center py-4">
                                        <img src="{{ asset('uploads/' . $src . '/main/' . @$value) }}" width="250px" />
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @break

            @case('password')
                <input {{ $space }} name="{{ $name }}" class="form-control d-none" type="password">
                <input {{ $space }} name="{{ $name }}"autocomplete="off" id="{{ $id ?? 'input_' . $name }}"
                    class="form-control" type="password" placeholder="برای امنیت رمز نشان داده نمیشود">
            @break

            @case('checkbox')
                <label class="switch d-flex switch-primary mr-3 py-2" for="{{ $name }}">
                    <div class="switch-button switch-button-yesno">
                        <input {{ $space }} type="checkbox" @if ($value) checked @endif
                            value="1" name="{{ $name }}" id="{{ $name }}">
                        <span><label for="{{ $name }}"></label></span>
                    </div>&nbsp;
                    <span> {{ $title }} </span>
                </label>
            @break

            @case('checkbox-list')
                <div class="checkbox-container d-block p-2">
                    @foreach ($options as $keyItem => $item)
                        <label class="checkbox-option {{ $keyItem > 0 ? "mt-1" : '' }}">
                            <input {{ in_array($item[$optionKey],(@old($name) ?? @$value)) ? 'checked' : null }}
                             type="checkbox" name="{{ $name }}[]" id="{{ $id ?? 'input_' . $name . '_' . ($keyItem + 1) }}"
                                value="{{ $item[$optionKey] }}">
                            <p class="m-0" for="{{ $id ?? 'input_' . $name . '_' . ($keyItem + 1) }}">
                                {{ $item[$optionTitle] }}</p>
                        </label>
                    @endforeach

                </div>
            @break

            @case('select')
                <select dir="rtl" {{ $space }} name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}"
                    style="padding-top:9px;padding-bottom:9px;" class="form-select">
                    <option value="">{{ $title }} را انتخاب کنید</option>
                    @foreach ($options as $item)
                        <option {{ $item[$optionKey] == (@old($name) ?? @$value) ? 'selected' : null }}
                            value="{{ $item[$optionKey] }}">
                            {{ $item[$optionTitle] }}</option>
                    @endforeach
                </select>
            @break

            @case('price')
                <input {!! $space !!} name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}"
                    class="price_input form-control" type="text" value="{{ @old($name) ?? @$value }}">
            @break

            @case('textarea')
                <textarea @if ($count) oninput="str_counter_input({{ $count }})" @endif
                    name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}" class="form-control" rows="5">{{ @old($name) ?? @$value }}</textarea>
            @break

            @case('ckeditor')
                <textarea name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}" class="form-control ckeditor"
                    rows="10">{!! @old($name) ?? @$value !!}</textarea>
            @break

            @case('number')
                <input {{ $space }}
                    @if ($count) oninput="str_counter_input({{ $count }})" @endif
                    name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}" class="number_checker form-control"
                    type="text" value="{{ @old($name) ?? @$value }}">
            @break

            @case('email')
                <input {{ $space }} name="{{ $name }}" class="form-control d-none" type="email">
                <input {{ $space }}
                    @if ($count) oninput="str_counter_input({{ $count }})" @endif
                    name="{{ $name }}" autocomplete="off" id="{{ $id ?? 'input_' . $name }}" class="form-control"
                    type="email" value="{{ @old($name) ?? @$value }}">
            @break
        @endswitch

    </div>
    @if ($grid)
        </div>
    @endif
    @push('form')
        @foreach ($rules ?? [] as $key => $rule)
            {{ $key }}('{{ $id ?? 'input_' . $name }}',"{{ $rule }}"),
        @endforeach
    @endpush
@else
    <textarea name="{{ $name }}" id="{{ $id ?? 'input_' . $name }}" class="position-fixed end-0 top-0"
        style="width: 0px;height: 0px;" rows="10">{!! @old($name) ?? @$value !!}</textarea>

@endif
