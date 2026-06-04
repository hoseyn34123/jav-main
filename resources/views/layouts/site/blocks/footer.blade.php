<footer class="footer bg-white border-top mt-4 py-4">
    <div class="container pt-2">
      <div class="row gy-4">
        <!-- بخش برند -->
        <div class="col-md-4">
          <img src="{{ asset('uploads/setting/'.@$setting::getValue('logo')) }}" alt="Cottonmod" class="mb-2" style="max-width: 140px;" />
          <p class="text-description small mt-2">
            {{ @$setting::getValue('footer_description') }}
          </p>
          <div class="d-flex gap-3 mt-3">
            @if (strlen(trim(@$setting::getValue('whatsapp'))))
            <a href="{{ App\Library\Helper::normalizeUrl(@$setting::getValue('whatsapp')) }}" class="text-primary fs-5"><i class="bi bi-whatsapp"></i></a>
            @endif
            @if (strlen(trim(@$setting::getValue('instagram'))))
            <a href="{{ App\Library\Helper::normalizeUrl(@$setting::getValue('instagram')) }}" class="text-primary fs-5"><i class="bi bi-instagram"></i></a>
            @endif
            @if (strlen(trim(@$setting::getValue('telegram'))))
            <a href="{{ App\Library\Helper::normalizeUrl(@$setting::getValue('telegram')) }}" class="text-primary fs-5"><i class="bi bi-telegram"></i></a>
            @endif
          </div>
        </div>

        <!-- لینک‌های مهم -->
        <div class="col-6 col-md-2">
          <h6 class="fw-bold text-black mb-3">دسترسی سریع</h6>
          <ul class="list-unstyled small text-description">
            <li><a href="{{ url('/about-us') }}" class="text-decoration-none text-description d-flex gap-1 mb-2">
                <i class="bi bi-arrow-up-right text-primary d-flex m-0 p-0 align-self-center"></i>
                درباره ما
            </a></li>
            <li><a href="{{ url('/contact-us') }}" class="text-decoration-none text-description d-flex gap-1 mb-2">
                <i class="bi bi-arrow-up-right text-primary d-flex m-0 p-0 align-self-center"></i>
                تماس با ما
            </a></li>
            <li><a href="{{ url('/products') }}" class="text-decoration-none text-description d-flex gap-1 mb-2">
                <i class="bi bi-arrow-up-right text-primary d-flex m-0 p-0 align-self-center"></i>
                همه محصولات
            </a></li>
            <li><a href="{{ url('/rules') }}" class="text-decoration-none text-description d-flex gap-1 mb-2">
                <i class="bi bi-arrow-up-right text-primary d-flex m-0 p-0 align-self-center"></i>
                قوانین سایت
            </a></li>
          </ul>
        </div>

        <!-- پشتیبانی -->
        <div class="col-6 col-md-3">
          <h6 class="fw-bold text-black mb-3">پشتیبانی</h6>
          <p class="small text-description mb-1">شماره تماس:</p>
          @if (strlen(trim(@$setting::getValue('mobile_support'))))
          <a href="tel:{{ @$setting::getValue('mobile_support') }}" class="fw-bold text-black">{{ @$setting::getValue('mobile_support') }}</a>
          @endif
          @if (strlen(trim(@$setting::getValue('working_hours'))))
          <p class="small text-muted pt-2">پاسخ‌گویی : {{ @$setting::getValue('working_hours') }}</p>
          @endif
        </div>

        <!-- نماد اعتماد -->
        <div class="col-md-3">
        @if (strlen(@$setting::getValue('enamad')))
        <h6 class="fw-bold text-black mb-3">اعتماد شما</h6>
        <div class="d-flex gap-2 flex-wrap">
          {!! @$setting::getValue('enamad') !!}
          
      </div>
        @endif
        </div>
      </div>

      <hr class="my-4" />

      <div class="d-flex flex-wrap justify-content-center justify-content-lg-between small text-description">
        <p class="mb-2 mb-lg-0">طراحی شده توسط تیم <a href="tel:09961461228" class="fw-bold text-primary">وبراچی</a></p>
        <p class="mb-0">© 2025 Cottonmod. تمام حقوق محفوظ است.</p>
      </div>
    </div>
  </footer>
