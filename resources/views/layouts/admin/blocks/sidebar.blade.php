<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
        </a>
    </div>

    <ul class="menu-inner py-1 pt-4 mb-4">
        <!-- Dashboards -->
        <li class="menu-item">
            <a href="{{ url('/') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-arrow-to-right"></i>
                <div class="text-truncate" data-i18n="Support">بازگشت به سایت</div>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Support">داشبورد</div>
            </a>
        </li>


        @if (Auth::user()->hasAnyRole(['admin.static-page.index', 'admin.static-page.create', 'admin.slider.index']))
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text ">بخش تولید محتوا</span>
            </li>
            @if (Auth::user()->hasAnyRole(['admin.static-page.index', 'admin.static-page.create']))
                <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-book-content"></i>

                        <div class="text-truncate" data-i18n="Layouts">صفحات ایستا</div>
                    </a>
                    <ul class="menu-sub">
                        @if (Auth::user()->hasRole('admin.static-page.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.static-page.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">لیست صفحات</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.static-page.create'))
                            <li class="menu-item">
                                <a href="{{ route('admin.static-page.create', $default_language->en_name) }}"
                                    class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">افزودن صفحه</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if (Auth::user()->hasAnyRole(['admin.article-category.index', 'admin.article.index']))
                <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-book"></i>
                        <div class="text-truncate" data-i18n="Layouts">مقالات سایت</div>
                    </a>
                    <ul class="menu-sub">
                        @if (Auth::user()->hasRole('admin.article-category.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.article-category.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">دسته بندی ها</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.article.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.article.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">لیست مقالات</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            {{-- @if (Auth::user()->hasRole('admin.slider.index'))
            <li class="menu-item">
                <a href="{{ route('admin.slider.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-tv"></i>
                    <div class="text-truncate" data-i18n="Support">اسلایدر</div>
                </a>
            </li>
            @endif --}}

        @endif
        @if (Auth::user()->hasAnyRole(['admin.product-category.index', 'admin.product-category.create']))
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text ">بخش محصول</span>
            </li>
            @if (Auth::user()->hasAnyRole(['admin.product-category.index', 'admin.product-category.create']))
                <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bxs-grid"></i>
                        <div class="text-truncate" data-i18n="Layouts">دسته بندی محصول</div>
                    </a>
                    <ul class="menu-sub">

                        @if (Auth::user()->hasRole('admin.product-category.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.product-category.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">مشاهده لیست</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.product-category.create'))
                            <li class="menu-item">
                                <a href="{{ route('admin.product-category.create', $default_language->en_name) }}"
                                    class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">افزودن دسته بندی</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if (Auth::user()->hasRole('admin.product.index'))
                <li class="menu-item">
                    <a href="{{ route('admin.product.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-package"></i>
                        <div class="text-truncate" data-i18n="Support">محصولات</div>
                    </a>
                </li>
            @endif
            @if (Auth::user()->hasAnyRole(['admin.specification.index', 'admin.specification.edit', 'admin.specification.delete']))
                <li class="menu-item">
                    <a href="{{ route('admin.specification.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-list-ul"></i>
                        <div class="text-truncate" data-i18n="Support">مشخصات</div>
                    </a>
                </li>
            @endif
        @endif

        @if (Auth::user()->hasAnyRole([
                'admin.role.index',
                'admin.admin-user.index',
                'admin.user.index',
                'admin.language.index',
                // 'admin.contact.index',
            ]))
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text ">بخش ارتباط با کاربران</span>
            </li>
            @if (Auth::user()->hasAnyRole(['admin.role.index', 'admin.admin-user.index', 'admin.user.index']))
                <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-user-pin"></i>
                        <div class="text-truncate" data-i18n="Layouts">مدیریت کاربران</div>
                    </a>
                    <ul class="menu-sub">
                        @if (Auth::user()->hasRole('admin.user.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.user.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">کاربران سایت</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.admin-user.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.admin-user.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">مدیران سایت</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.role.index'))
                            <li class="menu-item">
                                <a href="{{ route('admin.role.index') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">سطوح دسترسی</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif
            @if (Auth::user()->hasRole('admin.language.index'))
                <li class="menu-item">
                    <a href="{{ route('admin.language.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-globe"></i>
                        <div class="text-truncate" data-i18n="Support">زبان‌ها</div>
                    </a>
                </li>
            @endif

            {{-- @if (Auth::user()->hasAnyRole(['admin.product-comment.index']))
                <li class="menu-item">
                    <a href="{{ route('admin.product-comment.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-chat"></i>
                        <div class="text-truncate" data-i18n="Support">نظرات کاربران
                            <span
                                class="badge bg-primary py-1 px-2 ms-1">{{ App\Models\ProductComment::where('status', 'pending')->count() }}</span>
                        </div>
                    </a>
                </li>
            @endif --}}
            {{-- @if (Auth::user()->hasAnyRole(['admin.contact.index']))
                <li class="menu-item">
                    <a href="{{ route('admin.contact.index') }}" class="menu-link">
                        <i class="menu-icon tf-icons bx bx-phone-call"></i>
                        <div class="text-truncate" data-i18n="Support">درخواست های تماس</div>
                    </a>
                </li>
            @endif --}}
        @endif
        {{-- @if (Auth::user()->hasAnyRole(['admin.setting.information', 'admin.setting.first-page-categories']))
            <li class="menu-header small text-uppercase">
                <span class="menu-header-text ">بخش تنظیمات</span>
            </li>

            @if (Auth::user()->hasAnyRole(['admin.setting.information', 'admin.setting.first-page-categories']))
                <li class="menu-item">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <i class="menu-icon tf-icons bx bx-cog"></i>
                        <div class="text-truncate" data-i18n="Layouts">اطلاعات سایت</div>
                    </a>
                    <ul class="menu-sub">
                        @if (Auth::user()->hasRole('admin.setting.information'))
                            <li class="menu-item">
                                <a href="{{ route('admin.setting.information') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">اطلاعات کلی</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.setting.sensitive-information'))
                            <li class="menu-item">
                                <a href="{{ route('admin.setting.sensitive-information') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">اطلاعات حساس</div>
                                </a>
                            </li>
                        @endif
                        @if (Auth::user()->hasRole('admin.setting.first-page-categories'))
                            <li class="menu-item">
                                <a href="{{ route('admin.setting.first-page-categories') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Without menu">دسته بندی خانه</div>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

        @endif --}}
        <div class="pb-5 pb-lg-0 mb-5 mb-lg-0"></div>
    </ul>
</aside>
