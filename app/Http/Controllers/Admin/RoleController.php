<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{

    public function index(){
        $list = Role::orderBy("id","DESC")->paginate(10)->appends(request()->query());
        return view("admin.role.index",compact('list'));
    }
    public function add(){
        $list = Role::getList();
        $key_fs = \Config::get("site.words_fs");
        return view("admin.role.add",compact("list","key_fs"));
    }
    public function create(Request $request){
          $input = $request->all();
        if (!strlen(trim($input['name']))) {
            return back()->with("error",'نام سطح دسترسی اجباری است');
        }
        $Role = [] ;
        foreach (@$input["permission"] ?? [] as $key => $value) {
            $Role["$key"] = array_keys($input["permission"][$key]);
        }
        $input["permission"] = $Role;
        Role::create($input);
        return redirect(route("admin.role.index"))->with("success","با موفقیت افزوده شد");
    }
    public function edit($id){
        $item = Role::findOrFail($id);
        $list = Role::getList();
        $key_fs = \Config::get("site.words_fs");
        return view("admin.role.edit",compact("list","key_fs","item"));
    }
    public function update(Request $request,$id){
        $input = $request->all();
        if (!strlen(trim($input['name']))) {
            return back()->with("error",'نام سطح دسترسی اجباری است');
        }
        $Role = [];
        foreach ($input["permission"] as $key => $value) {
            $Role["$key"] = array_keys($input["permission"][$key]);
        }
        $input["permission"] = $Role;
        Role::findOrFail($id)->update($input);
        return redirect(route("admin.role.index"))->with("success","با موفقیت ویرایش شد");
    }
    public function delete($id){
        $item = Role::findOrFail($id);
        if ($item->isDeletable()) {
            $item->delete();
            return redirect(route("admin.role.index"))->with("success","با موفقیت حذف شد");
        }else{
            return redirect()->back()->with('error', 'توانایی حذف ندارد');
        }
    }
}
