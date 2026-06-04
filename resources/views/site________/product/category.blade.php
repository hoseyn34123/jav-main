@extends('layouts.site.master')
@section('title_seo', $cat->title)
@section('css')
    <style>
        .product-item {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .product-item img {
            max-width: 100%;
            height: auto;
        }

        .product-item h3 {
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            /* تعداد خطوط مجاز */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .loading {
            text-align: center;
            font-size: 18px;
        }

        .pagination {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination button {
            padding: 5px 10px;
            cursor: pointer;
        }

        .pagination button:disabled {
            cursor: not-allowed;
            opacity: 0.5;
        }

        @media(max-width: 576px) {
            .product-item {
                background: none !important;
                border-width: 0px !important;
                padding: 0px;
            }

            .product-item * {
                font-size: 14px;
            }

            .product-item img {
                border: 1px solid var(--border);
            }

            .box-filters {
                top: 71px !important;
            }
        }

        @media(max-width: 992px) {
            .drop-box {
                margin-bottom: 75px;
            }

            .box-filters {
                overflow-x: auto;
            }
        }

        .box-filters {
            position: sticky;
            top: 120px;
            z-index: 3;
        }

        .filters {
            background: var(--background);
            width: max-content;
        }
        .drop-box .d-flex.
    </style>
@endsection

@section('content')
    <div id="product-search">
        <div class="menu menu-mobile w-100 d-lg-none py-3 inset-0">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <input v-model="searchTitle" class="form-control" placeholder="جستجوی عنوان محصول" @input="onTitleInput" />
                    <button onclick="goBackOrRedirect()" class="btn border-0 border-0 p-1 pe-0 ms-2">
                        <svg style="width: 20px;height: 20px;" width="24" height="24" viewBox="0 0 24 24"
                            fill="var(--black)" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.89954 12H20.8995M2.89954 12L8.89954 18M2.89954 12L8.89954 6" stroke="var(--black)"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="container px-2 px-sm-1">
            <div class="d-lg-flex justify-content-between align-items-center px-3 px-lg-2 mt-2 pt-3 w-100">
                <div class="w-100">
                    <h1 class="m-0 h5 fw-bold">@yield('title_seo')</h1>
                </div>
                <nav aria-label="breadcrumb" class="w-100 overflow-x-auto mb-1 mt-2 text-lg-end">
                    <ol class="breadcrumb m-0 justify-content-lg-end">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">خانه</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/products') }}">همه محصولات</a></li>
                        @if (@$cat->parent->id)
                            <li class="breadcrumb-item"><a
                                    href="{{ route('product-category.show', $cat->parent->url) }}">{{ @$cat->parent->title }}</a>
                            </li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $cat->title }}</li>
                    </ol>
                </nav>
            </div>
            @if (count($cat->children_first ?? []))
                <div class="px-3 px-lg-2 py-3">
                <div class="swiper swiper-categories">
                    <div class="swiper-wrapper">
                        @foreach ($cat->children_first as $catego)
                        <a href="{{ route("product-category.show",$catego->url) }}" class="swiper-slide" style="width: 160px">
                            <div class="text-center bg-white rounded-3 border p-2">
                                <img class="w-100 rounded-2" src="{{ $catego->get_image() }}" alt="{{ $catego->title }}">
                                <p class="mb-0 mt-2 pt-1 mb-1 fw-semibold text-black">{{ $catego->title }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                </div>
            @endif
            <div class=""></div>
            <div class="box-filters px-3 px-lg-2 py-2 w-100 bg-body">
                <div class="filters d-flex">
                    <div class="d-flex gap-2 py-1">
                        <input v-model="searchTitle" style="width: 300px" class="form-control bg-white d-none d-lg-block"
                            placeholder="جستجوی عنوان محصول" @input="onTitleInput" />
                        <div class="position-relative">
                            <button onclick="toggleDropBox('modal_lg_sort')"
                                class="form-control bg-white d-flex gap-2 align-items-center">
                                <i class="bi bi-sort-down d-flex m-0 p-0 align-self-center"></i>
                                مرتب سازی
                            </button>
                            <div id="back_modal_lg_sort" onclick="toggleDropBox('modal_lg_sort')" class="drop-box-back">
                            </div>
                            <div id="modal_lg_sort" class="drop-box pb-3">
                                <div class="d-flex justify-content-between align-items-center pb-3">
                                    <p class="m-0 fw-bold">ترتیب بر اساس :</p>
                                    <button onclick="toggleDropBox('modal_lg_sort')" class="btn p-0 m-0 border-0">
                                        <i class="bi bi-x fs-5 d-flex m-0 p-0 align-self-center"></i>
                                    </button>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" v-model='sort' onchange="toggleDropBox('modal_lg_sort')"
                                        @change="fetchProducts" value="created_at|desc" type="radio" name="sort"
                                        id="sort_lg_1">
                                    <label class="form-check-label" for="sort_lg_1">
                                        جدید ترین
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" v-model='sort' onchange="toggleDropBox('modal_lg_sort')"
                                        @change="fetchProducts" value="price|asc" type="radio" name="sort"
                                        id="sort_lg_2">
                                    <label class="form-check-label" for="sort_lg_2">
                                        ارزان ترین
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" v-model='sort' onchange="toggleDropBox('modal_lg_sort')"
                                        @change="fetchProducts" value="price|desc" type="radio" name="sort"
                                        id="sort_lg_3">
                                    <label class="form-check-label" for="sort_lg_3">
                                        گران ترین
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" v-model='sort' onchange="toggleDropBox('modal_lg_sort')"
                                        @change="fetchProducts" value="discount|desc" type="radio" name="sort"
                                        id="sort_lg_4">
                                    <label class="form-check-label" for="sort_lg_4">
                                        بیشترین تخفیف
                                    </label>
                                </div>

                            </div>
                        </div>
                        <div class="position-relative">
                            <button onclick="toggleDropBox('modal_lg_category_id')" class="form-control bg-white">
                                دسته‌بندی‌ ها
                            </button>
                            <div id="back_modal_lg_category_id" onclick="toggleDropBox('modal_lg_category_id')" class="drop-box-back">
                            </div>
                            <div id="modal_lg_category_id" class="drop-box">
                                <div class="d-flex justify-content-between align-items-center pb-2">
                                    <p class="m-0 fw-bold">دسته‌بندی‌ ها</p>
                                    <button onclick="toggleDropBox('modal_lg_category_id')" class="btn p-0 m-0 border-0">
                                        <i class="bi bi-x fs-5 d-flex m-0 p-0 align-self-center"></i>
                                    </button>
                                </div>
                                @foreach ($categories ?? [] as $category)
                                    <div class="form-check justify-content-between d-flex p-0 me-1">
                                        <label class="form-check-label" for="modal_lg_category_{{ $category['id'] }}">
                                            {!! str_replace('-', "<span class='ps-3'></span>", $category['title']) !!}
                                            @if ($category['product_count'])
                                                ({{ $category['product_count'] }})
                                            @endif
                                        </label>
                                        <input class="form-check-input" v-model="categoryIds" name="categoryIds[]"
                                            type="checkbox" value="{{ $category['id'] }}"
                                            id="modal_lg_category_{{ $category['id'] }}">
                                    </div>
                                @endforeach
                                <div class="d-flex mt-3 pt-2 gap-2">
                                    <button onclick="toggleDropBox('modal_lg_category_id')" @click="fetchProducts"
                                        class="btn btn-site w-100">
                                        اعمال فیلتر
                                    </button>
                                    <button onclick="toggleDropBox('modal_lg_category_id')" @click="cleerCategoryIds"
                                        class="btn btn-outline-danger w-100">
                                        حذف فیلتر
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="position-relative">
                            <button onclick="toggleDropBox('modal_lg_size_id')" class="form-control bg-white">
                                سایز ها
                            </button>
                            <div id="back_modal_lg_size_id" onclick="toggleDropBox('modal_lg_size_id')"
                                class="drop-box-back"></div>
                            <div id="modal_lg_size_id" class="drop-box">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="m-0 fw-bold">سایز ها</p>
                                    <button onclick="toggleDropBox('modal_lg_size_id')" class="btn p-0 m-0 border-0">
                                        <i class="bi bi-x fs-5 d-flex m-0 p-0 align-self-center"></i>
                                    </button>
                                </div>
                                @foreach ($sizeModels as $sizeModel)
                                    <div class="d-flex justify-content-between align-items-center pt-3">
                                        <span class="border-top w-100"></span>
                                        <span class="px-2" style="min-width: max-content">{{ $sizeModel->title }}</span>
                                        <span class="border-top w-100"></span>
                                        <hr>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 my-1">
                                        @foreach ($sizeModel->size ?? [] as $size)
                                            <div class="">
                                                <input type="checkbox" v-model="sizeIds" value="{{ $size->id }}"
                                                    class="btn-check" name="sizeIds[]" id="lg_size_{{ $size->id }}">
                                                <label class="btn btn-outline-primary px-3 py-1"
                                                    for="lg_size_{{ $size->id }}">
                                                    {{ $size->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                                <div class="d-flex mt-3 pt-2 gap-2">
                                    <button onclick="toggleDropBox('modal_lg_size_id')" @click="fetchProducts"
                                        class="btn btn-site w-100">
                                        اعمال فیلتر
                                    </button>
                                    <button onclick="toggleDropBox('modal_lg_size_id')" @click="cleerSizeIds"
                                        class="btn btn-outline-danger w-100">
                                        حذف فیلتر
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="position-relative">
                            <button onclick="toggleDropBox('modal_lg_color_id')" class="form-control bg-white">
                                رنگ ها
                            </button>
                            <div id="back_modal_lg_color_id" onclick="toggleDropBox('modal_lg_color_id')"
                                class="drop-box-back"></div>
                            <div id="modal_lg_color_id" class="drop-box">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="m-0 fw-bold">رنگ ها</p>
                                    <button onclick="toggleDropBox('modal_lg_color_id')" class="btn p-0 m-0 border-0">
                                        <i class="bi bi-x fs-5 d-flex m-0 p-0 align-self-center"></i>
                                    </button>
                                </div>
                                <div class="d-flex flex-wrap gap-2 my-3">
                                    @foreach ($colors ?? [] as $color)
                                        <div class="">
                                            <input type="checkbox" v-model="colorIds" value="{{ $color->id }}"
                                                class="btn-check" name="colorIds[]" id="lg_color_{{ $color->id }}">
                                            <label class="btn btn-outline-primary px-3 py-1"
                                                for="lg_color_{{ $color->id }}">
                                                <span class="btn p-2 me-1 border"
                                                    style="background: {{ $color->hex_code }}"></span>
                                                {{ $color->title }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="d-flex mt-3 pt-2 gap-2">
                                    <button onclick="toggleDropBox('modal_lg_color_id')" @click="fetchProducts"
                                        class="btn btn-site w-100">
                                        اعمال فیلتر
                                    </button>
                                    <button onclick="toggleDropBox('modal_lg_color_id')" @click="cleerColorIds"
                                        class="btn btn-outline-danger w-100">
                                        حذف فیلتر
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <input type="checkbox" @change="fetchProducts" v-model="hasStock" value="1"
                                class="btn-check" name="hasStock" id="hasStock">
                            <label class="btn btn-outline-primary px-3" for="hasStock">
                                کالا های موجود
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="loading" class="loading">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 px-2 px-md-0 w-100 m-0">
                    <div v-for="index in 10" :key="index" class="col p-2">
                        <div class="loading-product-box"></div>
                    </div>
                </div>
            </div>
            <div v-else-if="products.data.length == 0" class="">
                <div class="m-auto max-content pb-2" style="width: max-content">
                    <img src="{{ asset('site/img/empty-list.png') }}" width="300px" alt="! محصولی یافت نشد">
                    <p class="color-description text-center">محصولی یافت نشد !</p>
                </div>
            </div>
            <div v-else class="products-list">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 px-2 px-md-0 w-100 m-0">
                    <a v-for="product in products.data" :href="'{{ url('product/') }}/' + product.id"
                        :key="product.id" class="col p-2">
                        <div class="product-item bg-white rounded-3">
                            <div class="position-relative">
                                <img class="rounded-2 mb-2" :src="product.image" :alt="product.title" />
                                <span v-if="!product.stock"
                                    class="badge bg-danger position-absolute bottom-0 start-0  mb-3 ms-2 rounded-1">ناموجود</span>
                            </div>
                            <div class="px-sm-1 d-flex justify-content-between flex-column">
                                <h3 class="h6 fw-medium my-1 mb-sm-2 text-black">@{{ product.title }}</h3>
                                <p class="m-0 text-success mt-1 mb-sm-1 fw-bold text-sm-end"
                                    v-if="!product.discounted_price">
                                    @{{ product.price.toLocaleString('en-US') }}
                                    تومان
                                </p>
                                <p class="m-0 text-success mt-1 mb-sm-1 fw-bold text-sm-end" v-else><del
                                        class="text-description">@{{ product.price.toLocaleString('en-US') }}</del> -
                                    @{{ product.discounted_price.toLocaleString('en-US') }} تومان
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="custom-pagination mt-3" v-if="products.last_page > 1">
                <!-- قبلی -->
                <span v-if="products.current_page === 1" class="disabled">&laquo; قبلی</span>
                <a v-else @click.prevent="changePage(products.current_page - 1)">&laquo; قبلی</a>

                <!-- صفحات اطراف -->
                <template v-for="page in visiblePages">
                    <span v-if="page === products.current_page" class="current">@{{ page }}</span>
                    <a v-else @click.prevent="changePage(page)">@{{ page }}</a>
                </template>

                <!-- بعدی -->
                <a v-if="products.current_page < products.last_page"
                    @click.prevent="changePage(products.current_page + 1)">بعدی
                    &raquo;</a>
                <span v-else class="disabled">بعدی &raquo;</span>
            </div>
        </div>
        <div class="description container pt-3">
            {!! $cat->description !!}
        </div>
    </div>
@endsection
@section('footer-site')
    @include('layouts.site.blocks.bottom-mobile-sidebar')
    <div class="d-none d-lg-block">
        @include('layouts.site.blocks.footer')
    </div>
@endsection
@section('script')
    <script>
        async function toggleDropBox(id) {
            let oldModal = document.querySelector('.drop-box.show');
            if (oldModal && oldModal.id && oldModal.id != id) {
                toggleModalShow(oldModal.id, true);
                if (innerWidth <= 992) {
                    toggleModalShow('back_' + oldModal.id, true);
                }
            }
            toggleModalShow(id);
            if (innerWidth <= 992) {
                toggleModalShow('back_' + id);
            }
        }

        function toggleModalShow(id, fast = false) {
            let dropBox = document.getElementById(id);
            if (dropBox.classList.contains('show')) {
                dropBox.classList.remove('show');
                if (!fast) {
                    setTimeout(() => {
                        dropBox.style.display = 'none';
                    }, 400);
                } else {
                    dropBox.style.display = 'none';
                }

            } else {
                dropBox.style.display = 'block';
                // تریگر کردن انیمیشن با تاخیر کوتاه (برای اینکه transition کار کنه)
                if (!fast) {
                    setTimeout(() => {
                        dropBox.classList.add('show');
                    }, 10);
                } else {
                    dropBox.classList.add('show');
                }
            }
        }
    </script>
    <script src="{{ asset('site/js/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('site/js/axios.min.js') }}"></script>
    <script src="{{ asset('site/js/vue.js') }}"></script>
    <script src="{{ asset('site/js/swiper-bundle.min.js') }}"></script>
    <script>
        const productSearch = new Vue({
            el: '#product-search',
            data: {
                searchTitle: '',
                categoryIds: @json($cat->stringId() ?? []),
                sizeIds: [],
                colorIds: [],
                hasStock: 0,
                sort: 'created_at|desc',
                products: {
                    data: []
                },
                loading: false,
                debounceTimer: null,
            },
            methods: {
                fetchProducts(page = 1) {
                    this.loading = true;
                    let data_search = {
                        title: this.searchTitle,
                        categoryIds: this.categoryIds,
                        sizeIds: this.sizeIds,
                        colorIds: this.colorIds,
                        hasStock: this.hasStock,
                        sort: this.sort,
                        page: page,
                    };
                    axios.post('{{ url('api-search') }}', data_search)
                        .then(response => {
                            this.products = response.data.data;
                            this.changeUrl(data_search);
                            this.loading = false;
                        })
                        .catch(error => {
                            console.error('Error fetching products:', error);
                            this.loading = false;
                        });
                },
                changePage(page) {
                    this.fetchProducts(page);
                },
                onTitleInput() {
                    clearTimeout(this.debounceTimer);
                    this.debounceTimer = setTimeout(() => {
                        this.fetchProducts();
                    }, 1500);
                },
                cleerSizeIds() {
                    this.sizeIds = [];
                    this.fetchProducts();
                },
                cleerColorIds() {
                    this.colorIds = [];
                    this.fetchProducts();
                },
                cleerCategoryIds() {
                    this.categoryIds = [];
                    this.fetchProducts();
                },
                getDataAsUrl() {
                    const queryParams = new URLSearchParams(window.location.search);

                    this.searchTitle = queryParams.get('title') || '';

                    this.categoryIds = queryParams.getAll('categoryIds[]').map(Number).filter(id => !isNaN(id));
                    if (!this.categoryIds.length) {
                        this.categoryIds = @json($cat->stringId() ?? []);
                    }
                    this.sizeIds = queryParams.getAll('sizeIds[]').map(Number).filter(id => !isNaN(id));
                    this.colorIds = queryParams.getAll('colorIds[]').map(Number).filter(id => !isNaN(id));

                    this.hasStock = queryParams.get('hasStock') === 'true';

                    this.sort = queryParams.get('sort') || 'created_at|desc';

                    this.page = Number(queryParams.get('page')) || 1;
                },
                changeUrl(data) {
                    const query = {};

                    if (data.title) query.title = data.title;
                    if (data.categoryIds && data.categoryIds.length) query.categoryIds = data.categoryIds;
                    if (data.sizeIds && data.sizeIds.length) query.sizeIds = data.sizeIds;
                    if (data.colorIds && data.colorIds.length) query.colorIds = data.colorIds;
                    if (data.hasStock) query.hasStock = data.hasStock;
                    if (data.sort && data.sort != 'created_at|desc') query.sort = data.sort;
                    if (data.page && data.page !== 1 && Number(data.page)) query.page = data.page;

                    const queryString = new URLSearchParams();
                    Object.entries(query).forEach(([key, value]) => {
                        if (Array.isArray(value)) {
                            value.forEach(item => queryString.append(`${key}[]`, item));
                        } else {
                            queryString.append(key, value);
                        }
                    });

                    const newUrl = `${window.location.pathname}?${queryString.toString()}`;
                    window.history.replaceState({}, '', newUrl);
                },
            },
            async mounted() {
                await this.getDataAsUrl();
                await this.fetchProducts();
            },
            computed: {
                visiblePages() {
                    const current = this.products.current_page;
                    const last = this.products.last_page;
                    const start = Math.max(1, current - 2);
                    const end = Math.min(last, current + 2);
                    let pages = [];
                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }
                    return pages;
                }
            }
        });
    </script>
    <script>
        const swiper = new Swiper('.swiper-categories', {
            slidesPerView: "auto",
            spaceBetween: 12,
        });
    </script>
@endsection
