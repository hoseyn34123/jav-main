<?php

namespace App\Library;



class Helper
{

    public static function calculateDiscountPercentage($originalPrice, $finalPrice)
    {
        if ($originalPrice <= 0) return 0;
        $discount = (($originalPrice - $finalPrice) / $originalPrice) * 100;
        return round($discount);
    }
    public static function formatPhoneNumber($phoneNumber){
        $phoneNumber = preg_replace('/\s+/', '', $phoneNumber);
        if (str_starts_with($phoneNumber, '0')) {
            $phoneNumber = '+98' . substr($phoneNumber, 1);
        }
        return $phoneNumber;
    }
    public static function isMobile(): bool
    {
        $userAgent = $_SERVER["HTTP_USER_AGENT"] ?? '';

        $mobileKeywords = [
            'android',
            'iphone',
            'ipad',
            'blackberry',
            'windows phone',
            'kindle',
            'symbian',
            'webos',
            'opera mini',
            'opera mobi',
            'ucbrowser',
            'iemobile',
            'palm',
            'maemo',
            'meego',
            'bada',
            'fennec',
            'nokia',
            'motorola',
            'sonyericsson',
            'lg',
            'samsung',
            'htc',
            'zte',
            'huawei'
        ];

        foreach ($mobileKeywords as $keyword) {
            if (stripos($userAgent, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }
    public static function normalizeUrl($url)
    {
        if (!preg_match('~^(?:f|ht)tps?://~i', $url)) {
            $url = 'https://' . $url;
        }
        return $url;
    }

}
