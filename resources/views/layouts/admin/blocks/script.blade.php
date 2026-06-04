<script src="{{ asset('admin/js/sweetalert.min.js') }}"></script>
@include('message-swal')

<script src="{{asset('admin/js/sweetalert2@11.js')}}"></script>
<script src="{{ asset('admin/js/axios.min.js') }}"></script>
<script src="{{ asset('admin/js/vue.js') }}"></script>
<script src="{{ asset('admin/js/style.js') }}"></script>
<script src="{{asset('admin/ckeditor/ckeditor.js')}}"></script>
<script src="{{ asset('admin/js/validations.js') }}"></script>
<script>
    const submitForm = (formElement = 'formSubmit') => {
            document.querySelectorAll('.validation-error').forEach(item => {
                item.remove()
            })
            let isSubmit = true;
            let checkerInputs = [
                @stack('form')
            ]
            checkerInputs.forEach(isValid => {
                if (isSubmit && !isValid) {
                    isSubmit = false;
                }
            });
            if (isSubmit) {
                document.getElementById(formElement).submit()
            }
        }
</script>
<script>
      var cks = document.querySelectorAll('.ckeditor');
        Array.from(cks).forEach((el) => {
        // console.log(el)
        CKEDITOR.replace(el, {
        language: '@yield("language-ckeditor","fa")',
        filebrowserUploadUrl: "{{route('admin.ckeditor.upload', ['_token' => csrf_token() ])}}",
        filebrowserUploadMethod: 'form',
        toolbar: [
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
            { name: 'links', items: ['Link', 'Unlink'] },
            { name: 'insert', items: ['Image', 'Table'] },
            { name: 'styles', items: ['Format'] },
            { name: 'clipboard', items: ['Undo', 'Redo'] }
        ]
});
  });

</script>
@yield('js')

<script src="{{ asset('admin') }}/vendor/libs/jquery/jquery.js"></script>
<script src="{{ asset('admin') }}/vendor/libs/popper/popper.js"></script>
<script src="{{ asset('admin') }}/vendor/js/bootstrap.js"></script>
<script src="{{ asset('admin') }}/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="{{ asset('admin') }}/vendor/js/menu.js"></script>


<!-- Vendors JS -->
<script src="{{ asset('admin') }}/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="{{ asset('admin') }}/js/main.js"></script>

<!-- Page JS -->
<script src="{{ asset('admin') }}/js/dashboards-analytics.js"></script>

<!-- Place this tag before closing body tag for github widget button. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
