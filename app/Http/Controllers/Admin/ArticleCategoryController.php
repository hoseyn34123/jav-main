<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleCategoryRequest;
use App\Library\MakeTree;
use App\Library\UploaderImage;
use App\Models\Language;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;

class ArticleCategoryController extends Controller
{

    public function index(Request $request)
    {
        $query = ArticleCategory::query();

        // if (strlen($request->get('title'))) {
        //    $query->where('title','like',"%".$request->get('title')."%");
        // }
        // if (strlen($request->get('url'))) {
        //     $query->where('url','like',"%".$request->get('url')."%");
        // }
        $list = $query->orderBy("id","desc")->paginate(10)->appends(request()->query());

        return view('admin.article-category.index',compact('list'));
    }

    public function add($lang_url){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $article_categories = ArticleCategory::orderBy("id","desc")->get()->toArray();
        if (!empty($article_categories)) {
            MakeTree::getData($article_categories);
            $article_categories = MakeTree::GenerateArray(array('separator' => ' -- '),0,'default_title');
        }
        return view('admin.article-category.add',compact("lang",'article_categories'));
    }

    public function create($lang_url,ArticleCategoryRequest $request){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $input = $request->only('url',"image",'parent_id');
        $input['image'] = UploaderImage::save(@$input['image'],'article-category',ArticleCategory::$image_size['image']);

        $item = ArticleCategory::create($input);
        $item->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo","little_description"
        ]),$lang->id);
        return redirect()->route('admin.article-category.index')
        ->with('success', 'دسته بندی مقاله مورد نظر با موفقیت افزوده شد');
    }

    public function edit($lang_url,$id){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = ArticleCategory::findOrFail($id);

        $article_categories = ArticleCategory::whereNotIn("id",@$data->children())->orderBy("id","desc")->get()->toArray();
        if (!empty($article_categories)) {
            MakeTree::getData($article_categories);
            $article_categories = MakeTree::GenerateArray(array('separator' => ' -- '),0,'default_title');
        }

        return view('admin.article-category.edit',compact('data','lang','article_categories'));
    }

    public function update($lang_url,$id, ArticleCategoryRequest $request){
        $input = $request->all();
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = ArticleCategory::findOrFail($id);

        if(in_array($input['parent_id'],@$data->children() ?? [])){
            return redirect()->back()->with('error', 'این دسته بندی قابل انتخاب نیست !')->withInput($input);
        }

        $input['image'] = UploaderImage::save(@$input['image'],'article-category',ArticleCategory::$image_size['image'],@$data->image);

        $data->update($input);
        $data->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo","little_description"
        ]),$lang->id);
        return redirect()->route('admin.article-category.index')
        ->with('success', 'دسته بندی مقاله مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id){
        ArticleCategory::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'دسته بندی مقاله مورد نظر با موفقیت حذف شد');
    }

}
