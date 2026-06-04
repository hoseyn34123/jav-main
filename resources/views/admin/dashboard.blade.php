@extends('layouts.admin.master')

@section("title",'داشبورد')

@section('content')

<p>راهنمای استفاده از پنل ادمین</p>

<!-- Accordion اصلی -->
<div class="accordion" id="adminHelpAccordion">

    {{-- <!-- بخش مدیریت محصولات -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingProducts">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProducts" aria-expanded="false" aria-controls="collapseProducts">
          <i class="bx bx-box me-2"></i> مدیریت محصولات
        </button>
      </h2>
      <div id="collapseProducts" class="accordion-collapse collapse" aria-labelledby="headingProducts" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <!-- آکاردئون تو در تو برای سوالات مربوط به محصولات -->
          <div class="accordion" id="productsInnerAccordion">

            <!-- سوال ۱: افزودن محصول جدید -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="productHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#productCollapse1" aria-expanded="false" aria-controls="productCollapse1">
                  چطور محصول جدید اضافه کنم؟
                </button>
              </h2>
              <div id="productCollapse1" class="accordion-collapse collapse" aria-labelledby="productHeading1" data-bs-parent="#productsInnerAccordion">
                <div class="accordion-body">
                  برای افزودن محصول جدید، مراحل زیر رو دنبال کن:
                  <ol class="mb-0">
                    <li>ابتدا از منوی "رنگ‌ها و سایزها"، رنگ‌ها و سایزهای مورد نظر رو تعریف کن (بخش‌های بعدی رو ببین).</li>
                    <li>از منوی "مدل های محصولات"، گزینه "افزودن مدل محصول" رو انتخاب کن.</li>
                    <li>اطلاعات محصول مثل عنوان، دسته‌بندی (مثل لباس زنانه یا مردانه)، مدل سایز (مثل پیراهن یا شلوار) و توضیحات رو وارد کن.</li>
                    <li>بعد از ذخیره محصول کلی، به بخش "افزودن حالت محصول" برو و حالت‌های مختلف (مثل زرد-XL) رو با قیمت و تخفیف مشخص کن.</li>
                    <li>تصاویر محصول رو در بخش "تصاویر محصول" آپلود کن. می‌تونی برای هر رنگ تصاویر جداگونه آپلود کنی.</li>
                    <li>در نهایت، موجودی هر حالت محصول (مثل زرد-XL) رو در بخش "مدیریت موجودی" مشخص کن.</li>
                    <li>برای مشخصات محصول روی دکمه <span class="icon-base bx bx-list-ul text-black"></span> کنار محصول کلیک کنید.</li>
                  </ol>
                </div>
              </div>
            </div>

            <!-- سوال ۲: ویرایش یا حذف محصول -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="productHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#productCollapse2" aria-expanded="false" aria-controls="productCollapse2">
                  چطور محصول رو ویرایش یا حذف کنم؟
                </button>
              </h2>
              <div id="productCollapse2" class="accordion-collapse collapse" aria-labelledby="productHeading2" data-bs-parent="#productsInnerAccordion">
                <div class="accordion-body">
                  <ul class="mb-0">
                    <li>برای ویرایش: از منوی "مدل های محصولات"، محصول مورد نظر رو پیدا کن و روی دکمه "ویرایش" کلیک کن. می‌تونی عنوان، قیمت، تخفیف، تصاویر یا توضیحات رو تغییر بدی.</li>
                    <li>برای حذف: کنار محصول، دکمه "حذف" رو بزن. توجه کن که حذف محصول، تمام حالت‌ها و تصاویر مرتبط رو هم حذف می‌کنه.</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- بخش رنگ‌ها و سایزها -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingColorsSizes">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseColorsSizes" aria-expanded="false" aria-controls="collapseColorsSizes">
          <i class="bx bx-color-fill me-2"></i> رنگ‌ها و سایزها
        </button>
      </h2>
      <div id="collapseColorsSizes" class="accordion-collapse collapse" aria-labelledby="headingColorsSizes" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <!-- آکاردئون تو در تو برای سوالات رنگ و سایز -->
          <div class="accordion" id="colorsSizesInnerAccordion">

            <!-- سوال ۱: افزودن رنگ جدید -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="colorsSizesHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colorsSizesCollapse1" aria-expanded="false" aria-controls="colorsSizesCollapse1">
                  چطور رنگ جدید اضافه کنم؟
                </button>
              </h2>
              <div id="colorsSizesCollapse1" class="accordion-collapse collapse" aria-labelledby="colorsSizesHeading1" data-bs-parent="#colorsSizesInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "رنگ‌ها و سایزها"، گزینه "افزودن رنگ" رو انتخاب کن.</li>
                    <li>نام رنگ (مثل "قرمز") و کد هگز (مثل #FF0000) رو وارد کن.</li>
                    <li>دکمه "ذخیره" رو بزن. این رنگ برای انتخاب در محصولات در دسترس خواهد بود.</li>
                  </ol>
                </div>
              </div>
            </div>

            <!-- سوال ۲: افزودن سایز جدید -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="colorsSizesHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colorsSizesCollapse2" aria-expanded="false" aria-controls="colorsSizesCollapse2">
                  چطور سایز جدید اضافه کنم؟
                </button>
              </h2>
              <div id="colorsSizesCollapse2" class="accordion-collapse collapse" aria-labelledby="colorsSizesHeading2" data-bs-parent="#colorsSizesInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "رنگ‌ها و سایزها"، گزینه "افزودن مدل سایز" رو انتخاب کن و یه مدل سایز (مثل "پیراهن" یا "شلوار") تعریف کن.</li>
                    <li>بعد به بخش "افزودن سایز" برو و سایزهای مربوط به اون مدل (مثل S, M, L, XL) رو وارد کن.</li>
                    <li>می‌تونی راهنمای سایز (مثل جدول اندازه‌گیری) رو هم اضافه کنی.</li>
                    <li>دکمه "ذخیره" رو بزن تا سایزها برای محصولات در دسترس باشن.</li>
                  </ol>
                </div>
              </div>
            </div>

            <!-- سوال ۳: مدیریت موجودی برای رنگ و سایز -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="colorsSizesHeading3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#colorsSizesCollapse3" aria-expanded="false" aria-controls="colorsSizesCollapse3">
                  چطور موجودی رنگ و سایز رو مدیریت کنم؟
                </button>
              </h2>
              <div id="colorsSizesCollapse3" class="accordion-collapse collapse" aria-labelledby="colorsSizesHeading3" data-bs-parent="#colorsSizesInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "موجودی کالا"، محصول مورد نظر رو انتخاب کن.</li>
                    <li>حالت محصول (مثل زرد-XL) رو پیدا کن و مقدار موجودی (مثل 10 عدد) رو اضافه کن.</li>
                    <li>برای افزایش موجودی، از گزینه‌ "افزایش موجودی" استفاده کن.</li>
                    <li>دکمه "ذخیره" رو بزن تا تغییرات ثبت بشه.</li>
                  </ol>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

     <!-- بخش مدیریت سفارشات -->
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOrders">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOrders" aria-expanded="false" aria-controls="collapseOrders">
        <i class="bx bx-cart me-2"></i> مدیریت سفارشات
      </button>
    </h2>
    <div id="collapseOrders" class="accordion-collapse collapse" aria-labelledby="headingOrders" data-bs-parent="#adminHelpAccordion">
      <div class="accordion-body">
        <!-- آکاردئون تو در تو برای سوالات سفارشات -->
        <div class="accordion" id="ordersInnerAccordion">

          <!-- سوال ۱: مشاهده سفارشات -->
          <div class="accordion-item border">
            <h2 class="accordion-header" id="ordersHeading1">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ordersCollapse1" aria-expanded="false" aria-controls="ordersCollapse1">
                چطور لیست سفارشات رو ببینم؟
              </button>
            </h2>
            <div id="ordersCollapse1" class="accordion-collapse collapse" aria-labelledby="ordersHeading1" data-bs-parent="#ordersInnerAccordion">
              <div class="accordion-body">
                <ol class="mb-0">
                  <li>از منوی "سفارشات"، گزینه "لیست سفارشات" رو انتخاب کن.</li>
                  <li>لیست سفارشات با اطلاعات مثل شماره سفارش، نام مشتری، تاریخ، وضعیت نمایش داده می‌شه.</li>
                  <li>برای فیلتر کردن، می‌تونی از وضعیت‌های مختلف استفاده کنی.</li>
                  <li>روی هر سفارش کلیک کن تا جزئیات مثل آدرس، اقلام سفارش و کد پیگیری رو ببینی.</li>
                </ol>
              </div>
            </div>
          </div>

          <!-- سوال ۲: روند ثبت و پردازش سفارش -->
          <div class="accordion-item border">
            <h2 class="accordion-header" id="ordersHeading2">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ordersCollapse2" aria-expanded="false" aria-controls="ordersCollapse2">
                روند ثبت و پردازش سفارش چطوره؟
              </button>
            </h2>
            <div id="ordersCollapse2" class="accordion-collapse collapse" aria-labelledby="ordersHeading2" data-bs-parent="#ordersInnerAccordion">
              <div class="accordion-body">
                <p>روند ثبت و پردازش سفارش به این صورته:</p>
                <ol class="mb-0">
                  <li><strong>ثبت سفارش توسط مشتری:</strong> مشتری از سایت محصول رو انتخاب می‌کنه، اطلاعات آدرس (استان، شهر، کد پستی) و روش پرداخت رو وارد می‌کنه و سفارش رو ثبت می‌کنه. وضعیت سفارش در این مرحله "در حال پرداخت" خواهد بود.</li>
                  <li><strong>تأیید پرداخت:</strong> بعد از پرداخت موفق (مثلاً از طریق درگاه زرین‌پال)، وضعیت سفارش به "پرداخت شده" تغییر می‌کنه. اگه پرداخت ناموفق باشه، سفارش "لغوشده" می‌شه.</li>
                  <li><strong>بسته‌بندی سفارش:</strong>
                    <ul>
                      <li>از لیست سفارشات، سفارش رو پیدا کن و روی "جزئیات" کلیک کن.</li>
                      <li>محصولات سفارش رو از انبار جمع‌آوری کن و بسته‌بندی کن. مطمئن شو که رنگ و سایز درست باشه .</li>
                    </ul>
                  </li>
                  <li><strong>انتخاب شرکت پستی و کد پیگیری:</strong>
                    <ul>
                      <li>بعد از بسته‌بندی، شرکت پستی (مثل پست ایران، تیپاکس یا چاپار) رو انتخاب کن.</li>
                      <li>کد پیگیری پستی (یا شماره مرسوله) رو در بخش "کد پیگیری" وارد کن.</li>
                      <li>وضعیت سفارش میره روی "در حال ارسال" بعد از اینکه کد پیگیری و شرکتش رو وارد کردی.</li>
                    </ul>
                  </li>
                  <li><strong>چاپ QR Code:</strong>
                    <ul>
                      <li>برای هر سفارش، می‌تونی یه QR Code تولید کنی که توش لینک تایید پرداخت هست .</li>
                      <li>از بخش "چاپ QR Code" توی سفارش، کد رو چاپ کن و روی بسته بچسبون.</li>
                      <li>مشتری باید این QR Code رو با گوشی اسکن کنه تا تحویل سفارش تأیید بشه. این کار وضعیت سفارش رو به "تحویل داده شده" تغییر می‌ده.</li>
                    </ul>
                  </li>
                  <li><strong>لغو سفارش:</strong>
                    <ul>
                      <li>اگه مشتری سفارش رو لغو کنه یا مشکلی پیش بیاد، می‌تونی از گزینه "لغو سفارش" استفاده کنی.</li>
                      <li>در این حالت، موجودی محصولات به انبار برمی‌گرده و مبلغ به کیف پول مشتری واریز می‌شه .</li>
                      <li>البته توجه داشته باش مشتری فقط تا 30 دقیقه بعد از ثبت سفارش توانایی لغو سفارش رو داره .</li>
                    </ul>
                  </li>
                </ol>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div> --}}

    <!-- بخش کاربران -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingUsers">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
          <i class="bx bx-user me-2"></i> مدیریت کاربران
        </button>
      </h2>
      <div id="collapseUsers" class="accordion-collapse collapse" aria-labelledby="headingUsers" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <!-- آکاردئون تو در تو برای سوالات کاربران -->
          <div class="accordion" id="usersInnerAccordion">

            <!-- سوال ۱: مشاهده و ویرایش کاربران -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="usersHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#usersCollapse1" aria-expanded="false" aria-controls="usersCollapse1">
                  چطور کاربران رو مدیریت کنم؟
                </button>
              </h2>
              <div id="usersCollapse1" class="accordion-collapse collapse" aria-labelledby="usersHeading1" data-bs-parent="#usersInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "کاربران"، گزینه "لیست کاربران" رو انتخاب کن.</li>
                    <li>برای ویرایش، روی دکمه "ویرایش" کنار کاربر کلیک کن و اطلاعات مثل نام، شماره موبایل یا نقش (مثل ادمین یا مشتری) رو تغییر بده.</li>
                    <li>برای حذف کاربر، دکمه "حذف" رو بزن. توجه کن که این کار قابل بازگشت نیست.</li>
                  </ol>
                </div>
              </div>
            </div>

            <!-- سوال ۲: افزودن نقش کاربری -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="usersHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#usersCollapse2" aria-expanded="false" aria-controls="usersCollapse2">
                  چطور نقش کاربری جدید تعریف کنم؟
                </button>
              </h2>
              <div id="usersCollapse2" class="accordion-collapse collapse" aria-labelledby="usersHeading2" data-bs-parent="#usersInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "کاربران"، گزینه "نقش‌ها" رو انتخاب کن.</li>
                    <li>روی "افزودن نقش" کلیک کن و نام نقش (مثل "ادمین" یا "تولیدکننده محتوا") رو وارد کن.</li>
                    <li>مجوزهای مورد نظر (مثل دسترسی به محصولات یا سفارشات) رو انتخاب کن و ذخیره کن.</li>
                    <li>برای اختصاص نقش به کاربر، به بخش ویرایش کاربر برو و نقش رو انتخاب کن.</li>
                  </ol>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- بخش اسلایدر و صفحات ثابت -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSlidersPages">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSlidersPages" aria-expanded="false" aria-controls="collapseSlidersPages">
          <i class="bx bx-image me-2"></i>
          {{-- اسلایدر و --}}
          صفحات ثابت
        </button>
      </h2>
      <div id="collapseSlidersPages" class="accordion-collapse collapse" aria-labelledby="headingSlidersPages" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <!-- آکاردئون تو در تو برای سوالات اسلایدر و صفحات -->
          <div class="accordion" id="slidersPagesInnerAccordion">

            {{-- <!-- سوال ۱: افزودن بنر -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="slidersPagesHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#slidersPagesCollapse1" aria-expanded="false" aria-controls="slidersPagesCollapse1">
                  چطور بنر به صفحه اصلی اضافه کنم؟
                </button>
              </h2>
              <div id="slidersPagesCollapse1" class="accordion-collapse collapse" aria-labelledby="slidersPagesHeading1" data-bs-parent="#slidersPagesInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "اسلایدر"، گزینه "افزودن اسلایدر" رو انتخاب کن.</li>
                    <li>تصویر بنر (برای دسکتاپ و موبایل) رو آپلود کن.</li>
                    <li>عنوان، لینک (مثل لینک به یه محصول یا دسته‌بندی) و ترتیب نمایش رو وارد کن.</li>
                    <li>وضعیت رو روی "فعال" بذار و دکمه "ذخیره" رو بزن.</li>
                  </ol>
                </div>
              </div>
            </div> --}}

            <!-- سوال ۲: ایجاد صفحات ثابت -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="slidersPagesHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#slidersPagesCollapse2" aria-expanded="false" aria-controls="slidersPagesCollapse2">
                  چطور صفحه ایستا مثل "درباره ما" ایجاد کنم؟
                </button>
              </h2>
              <div id="slidersPagesCollapse2" class="accordion-collapse collapse" aria-labelledby="slidersPagesHeading2" data-bs-parent="#slidersPagesInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "صفحات ایستا"، گزینه "افزودن صفحه" رو انتخاب کن.</li>
                    <li>عنوان (مثل "درباره ما")، آدرس URL (مثل about-us) و توضیحات رو وارد کن.</li>
                    <li>گزینه "صفحه ایستا" رو فعال کن و ذخیره کن.</li>
                    <li>برای ویرایش یا حذف، از لیست صفحات ایستا استفاده کن.</li>
                    <li>توجه داشته باش که صفحاتی مثل "قوانین" و "درباره ما" رو نمیشه حذف کرد.</li>
                  </ol>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    {{-- <!-- بخش تنظیمات کلی -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSettings">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSettings" aria-expanded="false" aria-controls="collapseSettings">
          <i class="bx bx-cog me-2"></i> تنظیمات کلی
        </button>
      </h2>
      <div id="collapseSettings" class="accordion-collapse collapse" aria-labelledby="headingSettings" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <!-- آکاردئون تو در تو برای سوالات تنظیمات -->
          <div class="accordion" id="settingsInnerAccordion">

            <!-- سوال ۱: تغییر اطلاعات سایت -->
            <div class="accordion-item border">
              <h2 class="accordion-header" id="settingsHeading1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#settingsCollapse1" aria-expanded="false" aria-controls="settingsCollapse1">
                  چطور اطلاعات سایت مثل شماره تماس رو تغییر بدم؟
                </button>
              </h2>
              <div id="settingsCollapse1" class="accordion-collapse collapse" aria-labelledby="settingsHeading1" data-bs-parent="#settingsInnerAccordion">
                <div class="accordion-body">
                  <ol class="mb-0">
                    <li>از منوی "تنظیمات"، گزینه "اطلاعات سایت" رو انتخاب کن.</li>
                    <li>اطلاعاتی مثل شماره تماس، ایمیل، آدرس، لینک شبکه‌های اجتماعی (مثل اینستاگرام) یا لوگو رو ویرایش کن.</li>
                    <li>دکمه "ذخیره" رو بزن تا تغییرات اعمال بشه.</li>
                  </ol>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div> --}}

    <!-- بخش نکات امنیتی -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSecurity">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSecurity" aria-expanded="false" aria-controls="collapseSecurity">
          <i class="bx bx-lock me-2"></i> نکات امنیتی
        </button>
      </h2>
      <div id="collapseSecurity" class="accordion-collapse collapse" aria-labelledby="headingSecurity" data-bs-parent="#adminHelpAccordion">
        <div class="accordion-body">
          <ul class="mb-0">
            <li>هیچ‌وقت اطلاعات ورود رو با کسی به اشتراک نذار.</li>
            <li>بعد از اتمام کار، حتماً از دکمه "خروج" استفاده کن تا اگه کسی پای دستگاهت اومد به ادمین دسترسی نداشته باشه ( البته این پیشنهاده ! ).</li>
            <li>نقش‌های کاربری (مثل ادمین یا تولیدکننده محتوا) رو با دقت انتخاب کن و فقط به افراد مورد اعتماد دسترسی بده.</li>
            {{-- <li>کلیدهای API (مثل زرین‌پال یا کاوه‌نگار) رو محرمانه نگه دار و در جای امن ذخیره کن.</li> --}}
          </ul>
        </div>
      </div>
    </div>

  </div>

@endsection
