<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StaticPageRequest;
use App\Library\UploaderImage;
use App\Models\Language;
use App\Models\StaticPage;
use Illuminate\Http\Request;

class StaticPageController extends Controller
{

    public function index(Request $request)
    {
        $query = StaticPage::query();

        // if (strlen($request->get('title'))) {
        //    $query->where('title','like',"%".$request->get('title')."%");
        // }
        // if (strlen($request->get('url'))) {
        //     $query->where('url','like',"%".$request->get('url')."%");
        //  }
        $list = $query->orderBy("id","desc")->paginate(10)->appends(request()->query());

        return view('admin.static-page.index',compact('list'));
    }

    public function add($lang_url){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        return view('admin.static-page.add',compact("lang"));
    }

    public function create($lang_url,StaticPageRequest $request){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $static_page = StaticPage::create($request->only('url'));
        $static_page->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo"
        ]),$lang->id);
        return redirect()->route('admin.static-page.index')
        ->with('success', 'صفحه ایستا مورد نظر با موفقیت افزوده شد');
    }

    public function edit($lang_url,$id){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = StaticPage::findOrFail($id);
        return view('admin.static-page.edit',compact('data','lang'));
    }

    public function update($lang_url,$id, StaticPageRequest $request){
        $input = $request->all();
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = StaticPage::findOrFail($id);
        if ($data->is_static) {
            unset($input['url']);
        }
        $data->update($input);
        $data->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo"
        ]),$lang->id);
        return redirect()->route('admin.static-page.index')
        ->with('success', 'صفحه ایستا مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id){
        StaticPage::where('is_static',0)->findOrFail($id)->delete();

        return redirect()->back()->with('success', 'صفحه ایستا مورد نظر با موفقیت حذف شد');
    }

}
