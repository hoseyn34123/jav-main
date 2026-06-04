<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Color;
use App\Models\Product;
use App\Models\StaticPage;

class StaticPageController extends Controller
{

    public function show($url){
        $static_page = StaticPage::where("url",$url)->firstOrFail();
        return view("site.static-page",compact('static_page'));
    }
    public function categories($url){

    }
}
