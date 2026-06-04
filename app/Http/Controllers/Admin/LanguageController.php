<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LanguageRequest;
use App\Library\MakeTree;
use App\Library\UploaderImage;
use App\Models\Language;
use App\Models\LanguageCategory;
use App\Models\ProductCategory;
use App\Models\Size;
use App\Models\SizeModel;
use Illuminate\Http\Request;

class LanguageController extends Controller
{

    public function index(Request $request){
        $list = Language::get();
        return view('admin.language.index',compact('list'));
    }

    public function add(){
        return view('admin.language.add');
    }

    public function create(LanguageRequest $request){
        $input = $request->all();
        $input['dir'] = $request->has('dir') ? "rtl" : "ltr";
        Language::create($input);
        return redirect()->route('admin.language.index')
        ->with('success', 'زبان مورد نظر با موفقیت افزوده شد');
    }

    public function edit($id){
        $data = Language::findOrFail($id);

        return view('admin.language.edit',compact('data'));
    }

    public function update($id, LanguageRequest $request){
        $input = $request->all();
        $data = Language::findOrFail($id);

        $input['dir'] = $request->has('dir') ? "rtl" : "ltr";

        $data->update($input);
        return redirect()->route('admin.language.index')
        ->with('success', 'زبان مورد نظر با موفقیت ویرایش شد');
    }

    public function sort(Request $request){
        foreach ($request->all()['languageIds'] ?? [] as $sort => $id) {
            $item = Language::find($id);
            if ($item) {
                $item->update(['sort' => $sort]);
            }
        }
    }
    public function delete($id){
        Language::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'زبان مورد نظر با موفقیت حذف شد');
    }

}
