<?php

namespace App\Library;

use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Spatie\Image\Image;

class UploaderImage
{
    public static function save($image_file,$ptah,$sizes, $preImage = null)
    {
        if (@$image_file !== null) {
            $fileName = self::uploadFile($image_file, $ptah,$sizes);
            if ($fileName != null) {
                if (@$preImage) {
                    self::delete($ptah,$preImage,$sizes);
                }
            }
        } else {
            $fileName = $preImage;
        }



        return $fileName;
    }

    public static function uploadFile($image_file, $ptah, $sizes){

        $fileName = self::setFileName();

        foreach ($sizes as $sizeName => $size) {
            self::resizeAndConvert($image_file,$size,$ptah.'/'.$sizeName,$fileName);
        }
        return $fileName;
    }
    public static function setFileName(){
        return md5(microtime()).'.webp';
    }
    public static function resizeAndConvert($image_file, $width, $path, $fileName)
    {
        $file = file_get_contents($image_file->getRealPath());

        $destinationPath = public_path('uploads/'.$path);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true); // true برای ایجاد پوشه‌های تو در تو
        }

        $tempPath = $destinationPath . '/' . 'temp_'.$fileName;
        $finalPath = $destinationPath . '/' . $fileName;

        file_put_contents($tempPath, $file);

        Image::load($tempPath)
            ->width($width)
            ->format('webp')
            ->save($finalPath);

        unlink($tempPath);

        return $fileName;
    }
    public static function delete($src,$name,$sizes){
        $list = [];
        foreach ($sizes as $key => $value) {
            $list[] = "uploads/$src/$key/$name";
        }
        File::delete($list);
    }
}
