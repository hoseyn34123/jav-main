<?php

namespace App\Library;

use App\Models\Setting;
use App\Models\User;

class Sms
{

    public static function confirmCode($mobile,$code){
        self::send($mobile,$code,'confirmCode');
    }
    public static function order_registration($order){
        if ($order->user && @$order->user->mobile) {
            self::send($order->user->mobile,$order->id,'orderRegistration');
        }
    }
    public static function orderCanceledForCustomer($order){
        if ($order->user && @$order->user->mobile) {
            self::send($order->user->mobile,$order->id,'orderCanceledForCustomer');
        }
    }
    public static function send($mobile,$token,$template){

        $api_key = Setting::getValue("kavenegar_key");
        if ($api_key) {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://api.kavenegar.com/v1/'.$api_key.'/verify/lookup.json?receptor='.$mobile.'&token='.$token.'&template='.$template,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);

            curl_close($curl);
        }

    }
}
