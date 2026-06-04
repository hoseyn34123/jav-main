<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Route;

class Role extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'name',
        'permission',
    ];
    protected $casts  = [
        "permission" => "array"
    ];
    public function users(){
        return $this->hasMany(User::class);
    }
    public static function getList()
    {
        $routes = Route::getRoutes()->get();
        $adminRoutes = [];

        foreach ($routes as $route) {
            $action = $route->action;

            // بررسی وجود نام و میدل‌ور نقش
            if (
                isset($action['as']) &&
                isset($action['middleware']) &&
                is_array($action['middleware']) &&
                in_array('role', $action['middleware'])
            ) {
                $routeName = str_replace('admin.', '', $action['as']);

                if (!empty($routeName)) {
                    $parts = explode('.', $routeName);
                    $box = array_shift($parts); // اولین بخش به‌عنوان کلید اصلی

                    if (!empty($parts)) {
                        $adminRoutes[$box][] = implode('.', $parts);
                        $adminRoutes[$box] = array_unique($adminRoutes[$box]);
                    }
                }
            }
        }

        return $adminRoutes;
    }

    public function isDeletable(){
        if ($this->users()->count()) {
            return false;
        }
        return true;
    }
}
