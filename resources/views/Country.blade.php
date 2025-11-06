<!DOCTYPE html>
<html>
<head>
<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
  .button {
  background-color: #e9743a; /* Green */
  border: none;
  color: white;
  padding: 11px 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  float: right;
}

</style>
</head>
<body>

<h1 style="text-align:center;">جدول الدول </h1>
<a  href="{{ route('createCountry') }}" class="button">اضافة جديد </a>


<table dir="rtl"id="customers">
  <tr>
    <th style="text-align:center;">الاسم</th>
    <th style="text-align:center;">تاريخ الاضافة </th>

    <th style="text-align:center;">تعديل  </th>
    <th style="text-align:center;">حذف  </th>
  </tr>


 @if(@isset($data) and !@empty($data))
 @foreach ( $data as $info )
     <tr>
    <td style="text-align:center;">{{$info->name}}</td>
    <td style="text-align:center;">{{$info->created_at}}</td>

    <td style="text-align:center;"><a  href="{{ route('editCountry',$info->id) }}" class="button">تعديل  </a></td>
    <td style="text-align:center;"><a  href="{{ route('destroyCountry',$info->id) }}" class="button">حذف  </a>




  </tr>
 @endforeach


 @endif




</table>

{{-- {{$data->links()}} --}}


</body>
</html>


