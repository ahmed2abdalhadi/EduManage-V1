<!DOCTYPE html>
<html>
<body style="direction:rtl; float:right; text-align: center;">

<h1 style="text-align:center;">اضافة الدول</h1>


 {{-- دالة اظهار الخطاء  --}}

@if ($errors->any())
 <div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
 </div>
@endif


<form action="{{ route('storeCountry') }}" method="POST" >
    @csrf
  <label for="fname">اسم الدول</label><br>
  <input type="text" id="name" name="name" value="">
<br>

  @error('name')
  <span style="color: red;">{{$message}}</span>
  @enderror

  <br>
<br>
  <input type="submit" value="اضف ">
</form>

</body>
</html>


