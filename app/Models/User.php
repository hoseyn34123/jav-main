<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\URL;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'role_id',
        'password'
    ];
    protected $hidden = [
        'password',
    ];

    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function basket(){
        return $this->hasOne(Basket::class)->latestOfMany();
    }
    public function orders(){
        return $this->hasMany(Order::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class)->where("status",'completed');
    }
    public function addresses(){
        return $this->hasMany(UserAddress::class);
    }
    public function replacing_basket_cookie_with_a_user(){
        if (@$_COOKIE['cookie_id'] != null && \Auth::check()) {
            $cookieId = $_COOKIE['cookie_id'];
            Basket::where('cookie_id', $cookieId)->update([
                'user_id' => \Auth::id(),
                'cookie_id' => null,
            ]);
        }
    }
    public function hasRole($routeName)
    {
        $keys = explode(".",$routeName);
        $hasRole = array_search(@$keys[2],@$this->role->permission[$keys[1]] ?? []) !== false;
        if (URL::current() == url("admin/") && url("admin/") == route($routeName)) {
            $hasRole = true;
        }
        if (URL::current() == url('admin/dashboard') && @$this->role->id) {
            $hasRole = true;
        }
        return $hasRole;
    }
    public function hasAnyRole($routeNames){
        if (!is_array($routeNames)) {
            $routeNames = [$routeNames];
        }
        foreach ($routeNames as $routeName) {
            if ($this->hasRole($routeName)) {
                return true;
            }
        }
        return false;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */

}
