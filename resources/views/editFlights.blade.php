<!DOCTYPE html>
<html>
<body style="direction:rtl; float:right; text-align: center;">

<h1 style="text-align:center;">اضافة الرحلات</h1>

{{-- <form action="{{ route('flights.update',$flight) }}" method="POST" > --}}
<form action="{{ route('flights.update',$flight->id) }}" method="POST" >
    @csrf
   @method('PUT')

  <label for="name">اسم الرحلة</label><br>
  {{-- <input type="text" id="name" name="name" value="{{ $data['name'] }}"><br> --}}
  <input type="text" id="name" name="name" value="{{ $flight->name }}">

<br>
  <label for="notes">ملاحظة </label><br>
  <input type="text" id="notes" name="notes" value="{{ $flight->notes }}">

<br>
  <input type="submit" value="تحديث ">
</form>

</body>
</html>


