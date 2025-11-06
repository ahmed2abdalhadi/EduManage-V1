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

    #customers tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    #customers tr:hover {
      background-color: #ddd;
    }

    #customers th {
      padding-top: 12px;
      padding-bottom: 12px;
      text-align: left;
      background-color: #04AA6D;
      color: white;
    }

    .button {
      background-color: #e9743a;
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

  <h1 style="text-align:center;">جدول الرحلات</h1>

  @if (session('success'))
    <div class="alert alert-success text-center">
      {{ session('success') }}
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger text-center">
      {{ session('error') }}
    </div>
  @endif

  <a href="{{ route('flights.create') }}" class="button">اضافة جديد</a>

  <table dir="rtl" id="customers">
    <tr>
      <th style="text-align:center;">الاسم</th>

      <th style="text-align:center;">ملاحظات  </th>

      <th style="text-align:center;">الوجه الثابتة</th>





      <th style="text-align:center;">تاريخ الاضافة</th>
      <th style="text-align:center;">تعديل</th>
      <th style="text-align:center;">حذف</th>
      <th style="text-align:center;">حذف جزئي</th>
      <th style="text-align:center;">استرجاع المحذوف</th>
    </tr>

    @if(@isset($data) and !@empty($data))
      @foreach ($data as $info)
        <tr>

          <td style="text-align:center;">{{ $info->name }}</td>

          <td style="text-align:center;">{{ $info->notes }}</td>

          <td style="text-align:center;">
              {{-- @if(!@empty($info->destination)) --}}
            {{-- {{ $info->destination->destination }} --}}
            {{-- @endif --}}
        {{ $info->destination->destination ?? '' }}

        </td>


          <td style="text-align:center;">{{ $info->created_at }}</td>
          <td style="text-align:center;">
            <a href="{{ route('flights.edit', $info->id) }}" class="button">تعديل</a>
          </td>


          <td style="text-align:center;">
              <form action="{{ route('flightsforceDelete', $info->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرحلة نهائي ؟');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="button btn btn-danger">حذف نهائي</button>
                </form>
            </td>



            <td style="text-align:center;">
                    @if ($info->deleted_at == null)
                <form action="{{ route('flights.destroy', $info->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرحلة موقت عادي ؟');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button btn btn-danger">حذف موقت</button>
                </form>
                    @endif
            </td>





            <td style="text-align:center;">
               {{-- تحقق مما إذا كانت القيمة deleted_at ليست null --}}
              @if ($info->deleted_at != null)
                <a href="{{ route('flightsRestore', $info->id) }}" class="button">استرجاع المحذوف</a>
              @endif
            </td>
        </tr>
      @endforeach
    @endif
  </table>

  {{ $data->links() }}

</body>
</html>
