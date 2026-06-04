<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if (strlen($request->get('name'))) {
            $query->where('name', 'like', "%" . $request->get('name') . "%");
        }

        if (strlen($request->get('email'))) {
            $query->where('email', 'like', "%" . $request->get('email') . "%");
        }

        $list = $query->whereHas('role')->orderBy("id", "desc")->paginate(10)->appends(request()->query());

        return view('admin.admin-user.index', compact('list'));
    }

    public function add()
    {
        $roles = Role::orderBy("id", "DESC")->get();
        return view('admin.admin-user.add', compact('roles'));
    }

    public function create(AdminUserRequest $request)
    {
        $input = $request->except(['repeat_password']);

        $input['password'] = Hash::make($request->password);

        $user = User::create($input);

        return redirect()->route('admin.admin-user.index')
            ->with('success', 'مدیر مورد نظر با موفقیت افزوده شد');
    }

    public function edit($id)
    {
        $data = User::whereHas('role')->findOrFail($id);
        $roles = Role::orderBy("id", "DESC")->get();
        return view('admin.admin-user.edit', compact('data', 'roles'));
    }

    public function update($id, AdminUserRequest $request)
    {
        $input = $request->except(['repeat_password']);
        $data = User::whereHas('role')->findOrFail($id);

        if ($request->filled('password')) {
            $input['password'] = Hash::make($request->password);
        } else {
            unset($input['password']);
        }

        $data->update($input);

        return redirect()->route('admin.admin-user.index')
            ->with('success', 'مدیر مورد نظر با موفقیت ویرایش شد');
    }

    public function delete($id)
    {
        User::whereHas('role')->findOrFail($id)->delete();
        return redirect()->back()->with('success', 'مدیر مورد نظر با موفقیت حذف شد');
    }
}
