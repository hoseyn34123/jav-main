<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Library\Sms;
use App\Models\Basket;
use App\Models\ConfirmCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class LoginController extends Controller
{
    public function auth(Request $request)
    {
        return view("site.auth");
    }
    public function sendCode(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
            'mobile' => 'required|numeric|digits:11'
        ]);

        $user = User::where('mobile', $request->mobile)->latest()->first();
        $confirm_code = ConfirmCode::where('user_id', $user->id)->latest()->first();

        if ($request->code != $confirm_code->code) {
            return response()->json(['error' => 'کد ارسال شده نآدرست است'], 422);
        }

        if (!$user) {
            return response()->json(['error' => 'کاربر یافت نشد'], 404);
        }

        Auth::login($user);

        if (@$user) {
            @$user->replacing_basket_cookie_with_a_user();
        }

        return response()->json(['success' => true]);
    }
    public function setCode(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:11']);

        $user = User::where('mobile', $request->mobile)->latest()->first();
        if (!$user) {
            $user = User::create([
                'name' => 'کاربر سایت',
                'mobile' => $request->mobile,
            ]);
        }

        $confirm_code = ConfirmCode::where('user_id', $user->id)->latest()->first();

        $now = Carbon::now();

        if (@$confirm_code == null || Carbon::parse($confirm_code->created_at)->addMinutes(3)->isPast()) {

            $code = rand(10000, 99999);

            if (@$confirm_code) {
                $confirm_code->update([
                    'created_at' => Carbon::now(),
                    'code' => $code,
                ]);
            } else {
                ConfirmCode::create([
                    'user_id' => $user->id,
                    'code' => $code,
                ]);
            }

            Sms::confirmCode($request->mobile,$code);

            return response()->json([
                'status' => 'sent',
                'remaining_seconds' => 180 // چون کد تازه ارسال شده
            ]);
        }

        // محاسبه زمان باقی‌مانده
        $expiresAt = Carbon::parse($confirm_code->created_at)->addMinutes(3);
        $remainingSeconds = $now->diffInSeconds($expiresAt, false);

        return response()->json([
            'status' => 'wait',
            'remaining_seconds' => $remainingSeconds
        ]);
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin-login.show')->with('success', 'خروج موفقیت‌آمیز بود.');
    }
}
