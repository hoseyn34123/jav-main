<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            [
                'key' => 'mobile_support',
                'title' => 'شماره تماس پشتیبانی',
                'value' => '09961461228',
            ],
            [
                'key' => 'email',
                'title' => 'ایمیل',
                'value' => 'hoseynfaramarzi16@gmail.com',
            ],
            [
                'key' => 'address',
                'title' => 'ادرس',
                'value' => '---',
            ],
            [
                'key' => 'seo_title',
                'title' => 'تایتل سئو',
                'value' => 'فروشگاه کتان مد',
            ],
            [
                'key' => 'seo_description',
                'title' => 'توضیخات سئو',
                'value' => 'فروشگاه کتان مد',
            ],
            [
                'key' => 'logo',
                'title' => 'لوگو سایت',
                'value' => '1d5861e873733fb474e8d58535a94ff9.png',
            ],
            [
                'key' => 'favicon',
                'title' => 'فو آیکون سایت',
                'value' => 'feb3b3acbc3c86592ba88ab3894c2aa1.webp',
            ],
            [
                'key' => 'footer_description',
                'title' => 'توضیحات فوتر',
                'value' => 'فروشگاه کتان مد : تجربه‌ی متفاوت از خرید لباس راحتی، با کیفیت، ساده و شیک',
            ],
            [
                'key' => 'code_map',
                'title' => 'کد نقشه ( کد نقشه را اینجا کپی کنید )',
                'value' => null,
            ],
            [
                'key' => 'working_hours',
                'title' => 'ساعات پاسخ گویی',
                'value' => 'از ۹ تا ۱۸ (غیر از روزهای تعطیل)',
            ],
            [
                'key' => 'whatsapp',
                'title' => 'لینک واتساپ',
                'value' => '',
            ],
            [
                'key' => 'instagram',
                'title' => 'لینک اینستاگرام',
                'value' => '',
            ],
            [
                'key' => 'telegram',
                'title' => 'لینک تلگرام',
                'value' => '',
            ],
            [
                'key' => 'contact_us_title_seo',
                'title' => 'عنوان سئو ی تماس با ما',
                'value' => null,
            ],
            [
                'key' => 'contact_us_description_seo',
                'title' => 'توضیحات سئو ی تماس با ما',
                'value' => null,
            ],
            [
                'key' => 'contact_us_description',
                'title' => 'توضیحات تماس با ما',
                'value' => null,
            ],
            [
                'key' => 'enamad',
                'title' => 'کد اینماد ( کد را اینجا کپی کنید )',
                'value' => null,
            ],
            [
                'key' => 'first_page_categories',
                'title' => 'دسته بندی های صفحه اول',
                'value' => '[]',
            ],
            [
                'key' => 'zarinpal_merchant_id',
                'title' => 'کلید api زرین پال',
                'value' => 'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx',
            ],
            [
                'key' => 'kavenegar_key',
                'title' => 'کلید api کاوه نگار',
                'value' => '',
            ],
        ];
        foreach ($settings as $setting) {
            \App\Models\Setting::firstOrCreate($setting);
        }
    }
}
