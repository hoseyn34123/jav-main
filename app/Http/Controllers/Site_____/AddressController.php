<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use App\Models\City;
use App\Models\Order;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // گرفتن آدرس‌های کاربر لاگین‌شده
    public function getUserAddresses()
    {
        $list = UserAddress::where('user_id', auth()->id())->select("id","name","city_id","state_id","location",'postal_code')->orderBy("id","desc")->get();

        $addresses = [];

        foreach ($list as $key => $item) {
           $addresses[] = [
            "id" => @$item->id,
            "name" => @$item->name,
            'no_edit' => Order::where("address_id",$item->id)->where("status",2)->count() ? true : false,
            "city" => @$item->city,
            "state" => @$item->state,
            "location" => @$item->location,
            "postal_code" => @$item->postal_code,
           ];
        }
        return response()->json([
            'status' => true,
            'data' => $addresses
        ]);
    }
    public function getAddresses(){
        return view("site.panel.address");
    }
    public function getStates()
    {
        $states = State::all();
        return response()->json([
            'status' => true,
            'data' => $states
        ]);
    }

    public function getCitiesByStateId($stateId)
    {
        $cities = City::where('state_id', $stateId)->get();
        return response()->json([
            'status' => true,
            'data' => $cities
        ]);
    }

    public function addAddress(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'city_id' => 'required|exists:cities,id',
            'location' => 'required|string',
            'postal_code' => '',
        ]);

        $data['user_id'] = auth()->id();
        $address = UserAddress::create($data);

        return response()->json([
            'status' => true,
            'message' => 'آدرس با موفقیت ثبت شد.',
            'data' => $address
        ]);
    }
    public function editAddress(Request $request,$id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'postal_code' => '',
        ]);
        $address = Auth::user()->addresses()->findOrFail($id);
        if (!Order::where("address_id",$address->id)->where("status",2)->count()) {
            $address->update($data);
            return response()->json([
                'status' => true,
                'message' => 'آدرس با موفقیت ویرایش شد.',
                'data' => $address
            ]);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'آدرس در حال استفاده است و نمیتوان ان را ویرایش کرد.',
            ]);
        }
    }
    // حذف آدرس کاربر
    // public function deleteUserAddress($id)
    // {
    //     $address = UserAddress::where('id', $id)
    //         ->where('user_id', auth()->id())
    //         ->first();

    //     if (!$address) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'آدرس یافت نشد یا متعلق به شما نیست.'
    //         ], 404);
    //     }

    //     $address->delete();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'آدرس با موفقیت حذف شد.'
    //     ]);
    // }
}
