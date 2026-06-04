<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Library\MakeTree;
use App\Library\UploaderImage;
use App\Models\Language;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

    public function index(Request $request)
    {
        $query = Article::query();

        // if (strlen($request->get('title'))) {
        //    $query->where('title','like',"%".$request->get('title')."%");
        // }
        // if (strlen($request->get('url'))) {
        //     $query->where('url','like',"%".$request->get('url')."%");
        // }
        $list = $query->orderBy("id","desc")->paginate(10)->appends(request()->query());

        return view('admin.article.index',compact('list'));
    }

    public function add($lang_url){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $article_categories = ArticleCategory::orderBy("id","desc")->get();


        $article_categories = ArticleCategory::orderBy("id","desc")->get()->toArray();
        if (!empty($article_categories)) {
            MakeTree::getData($article_categories);
            $article_categories = MakeTree::GenerateArray(array('separator' => ' -- '),0,'default_title');
        }

        return view('admin.article.add',compact("lang",'article_categories','related_articles'));
    }

    public function create($lang_url,ArticleRequest $request){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $input = $request->only('url',"image",'category_id','related_articles');
        $input['image'] = UploaderImage::save(@$input['image'],'article',Article::$image_size['image']);

        $item = Article::create($input);
        $item->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo","little_description"
        ]),$lang->id);
        $item->related_articles()->sync($input['related_articles'] ?? []);
        return redirect()->route('admin.article.index')
        ->with('success', 'مقاله مورد نظر با موفقیت افزوده شد');
    }

    public function edit($lang_url,$id){
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = Article::findOrFail($id);
        $related_articles = Article::where("id","!=",$id)->orderBy("id","desc")->get();


        $article_categories = ArticleCategory::orderBy("id","desc")->get()->toArray();
        if (!empty($article_categories)) {
            MakeTree::getData($article_categories);
            $article_categories = MakeTree::GenerateArray(array('separator' => ' -- '),0,'default_title');
        }

        return view('admin.article.edit',compact('data','lang','article_categories','related_articles'));
    }

    public function update($lang_url,$id, ArticleRequest $request){
        $input = $request->all();
        $lang = Language::where("en_name",$lang_url)->firstOrFail();
        $data = Article::findOrFail($id);

        $input['image'] = UploaderImage::save(@$input['image'],'article',Article::$image_size['image'],@$data->image);

        $data->update($input);
        $data->setTextFieldForLanguage($request->only([
            "title","description","description_seo","title_seo","little_description"
        ]),$lang->id);
        $data->related_articles()->sync($input['related_articles'] ?? []);

        return redirect()->route('admin.article.index')
        ->with('success', 'مقاله مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id){
        Article::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'مقاله مورد نظر با موفقیت حذف شد');
    }

}
