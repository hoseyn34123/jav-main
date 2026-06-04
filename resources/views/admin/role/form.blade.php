
    <div class="px-3">
        <input type="text" name="name" value="{{@$item ? $item->name : old("name")}}" class="form-control shadow-none mb-4" placeholder="نام سطح دسترسی را وارد کنید">
        <div class="form-check mt-3">
            <input class="form-check-input"id="flex-" type="checkbox" onchange="document.querySelectorAll('input').forEach(item => {
                item.checked = event.target.checked;
            })">
            <label class="form-check-label" for="flex-">
                انتخاب همه
            </label>
        </div>
    </div>

        @foreach ($list as $box_name => $box)
        <div class="col-12 col-sm-6 col-xl-3 p-3">
            <div class="card border">
                <div class="card-body d-flex flex-column">
                    <p class="fw-bold mb-0"> دسترسی به {{@$key_fs["$box_name"] ? $key_fs["$box_name"] : $box_name}}</p>
                    @foreach ($box as $word)
                    <div class="form-check mt-3 mb-0">
                        <input class="form-check-input" type="checkbox" {{ (array_search($word,@$item["permission"][$box_name] ?? []) !== false)  ? "checked" : null }} name="permission[{{$box_name}}][{{$word}}]" id="flex-{{$box_name}}-{{$word}}">
                        <label class="form-check-label" for="flex-{{$box_name}}-{{$word}}">
                            {{@$key_fs["$word"] ? $key_fs["$word"] : $word}}
                        </label>
                      </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
