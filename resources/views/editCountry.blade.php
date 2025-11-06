<!DOCTYPE html>
<html>
<body style="direction:rtl; float:right; text-align: center;">

<h1 style="text-align:center;">تعديل الدول </h1>

<form action="{{ route('updateCountry', $country->id) }}" method="POST" >
    @csrf
   @method('PUT')

  <label for="fname">اسم الرحلة</label><br>
  <input type="text" id="name" name="name" value="{{ $country->name }}">

<br>
  <input type="submit" value="تحديث ">
</form>

</body>
</html>


