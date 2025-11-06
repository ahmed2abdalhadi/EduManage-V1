<!DOCTYPE html>
<html>
<body style="direction:rtl; float:right; text-align: center;">

<h1 style="text-align:center;">اضافة الرحلات</h1>


 {{-- دالة اظهار الخطاء  --}}

{{-- @if ($errors->any())
 <div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
 </div>
@endif --}}





<form action="{{ route('flights.store') }}" method="POST" >
    @csrf
  <label for="fname">اسم الرحلة</label><br>
  <input type="text" id="name" name="name" value="{{ old('name') }}">
<br>
  @error('name')
  <span style="color: red;">{{$message}}</span>
  @enderror

<br>


  <label for="notes">ملاحظات ان وجدت  </label><br>
  <input type="text" id="notes" name="notes" value="{{ old('notes') }}">
  <br>
  <input type="submit" value="اضف ">
</form>

</body>
</html>


