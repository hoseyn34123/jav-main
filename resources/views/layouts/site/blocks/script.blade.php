<script src="{{ asset('site/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset("site/js/sweetalert.min.js") }}"></script>
<script src="{{ asset('site/js/axios.min.js') }}"></script>
<script src="{{ asset('site/js/vue.js') }}"></script>
<script>
    addEventListener("load",()=>{
        setTimeout(() => {
            document.getElementById('looding-box').remove();
        document.getElementById('looding-back').remove();
        }, 300);
    })
    function goBackOrRedirect(defaultUrl = '/',defaultFilter = '{{ url('/') }}') {
    const referrer = document.referrer;
    if (
        referrer &&
        referrer !== location.href &&
        (referrer.includes(defaultFilter))
    ) {
        // استفاده از history.replaceState به جای location.replace
        history.replaceState(null, '', referrer);
        location.href = referrer;
    } else {
        history.replaceState(null, '', defaultUrl);
        location.href = defaultUrl;
    }
}
</script>
@yield('script')
<script>
    new Vue({
        el: "#search-vue",
        data: {
            text: '',
            isLoading: false,
            isOpenSection: false,
            products: [],
        },
        methods: {
            async fetchProducts() {
                try {
                    this.products = [];
                    this.isLoading = true;
                    const response = await axios.get('{{ url('api-search/') }}/' + this.text);
                    this.products = response.data;
                    this.isLoading = false;
                } catch (error) {
                    console.error('خطا در دریافت محصولات:', error)
                }
            },
            search() {
                if (this.text.trim().length) {
                    this.isOpenSection = true;
                    this.fetchProducts();
                } else {
                    this.closeSearch();
                }
            },
            closeSearch() {
                this.isOpenSection = false;
                this.isLoading = false;
                this.text = '';
                this.products = false;
            }
        },
    })
    new Vue({
        el: "#search-vue-mobile",
        data: {
            text: '',
            isLoading: false,
            isOpenSection: false,
            products: [],
        },
        methods: {
            async fetchProducts() {
                try {
                    this.products = [];
                    this.isLoading = true;
                    const response = await axios.get('{{ url('api-search/') }}/' + this.text);
                    this.products = response.data;
                    this.isLoading = false;
                } catch (error) {
                    console.error('خطا در دریافت محصولات:', error)
                }
            },
            search() {
                if (this.text.trim().length) {
                    this.isOpenSection = true;
                    this.fetchProducts();
                }
            },
            openSearch() {
                this.isOpenSection = true;
                setTimeout(function () {
                    document.querySelector("#search-vue-mobile-input").focus();
                },100);
            },
            closeSearch() {
                this.isOpenSection = false;
                this.isLoading = false;
                this.text = '';
                this.products = false;
            }
        },
    })
</script>
