<?php

namespace App\Library;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class RequestHelper
{
    public static function getValidetor($request){

        $list = ['required','numeric'];
        $items = [];

        if ($request !== null) {
        $request = new $request();
        foreach(@$request->rules() as $filed => $rules){
            foreach (explode("|",$rules) as $val) {
                $has = array_search($val,$list);
                $has = $has || $has === 0;
                if ($has) {
                    $items[$filed][$val] = @$request->messages()[$filed.".".$val];
                }
            }
        }
        }
        return $items;
    }
    public static function getRouteName($RouteName = null){
        if (!$RouteName) {
            $RouteName = Route::currentRouteName();
        }
        $RouteName = str_replace('.','|',$RouteName);

        return @self::getValidetor(Config::get('site.request-page-rules.'.$RouteName));
    }
}
