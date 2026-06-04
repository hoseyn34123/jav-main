

@if(session('success'))
<script>
new swal("موفق", "{!!Session::get('success')!!}", "success")
</script>
@endif
@if(session('error'))
<script>
new swal("خطا", "{!!Session::get('error')!!}", "error")
</script>
@endif
@if($errors->all())
<script>
    @foreach ($errors->all() as $error)
new swal("خطا", "{{ $error }}", "error")
    @endforeach
</script>
@endif
