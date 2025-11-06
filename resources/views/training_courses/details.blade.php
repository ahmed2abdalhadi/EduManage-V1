@extends('Main_layout')

@section('title', 'تفاصيل الدورة')

@section('content')
<div class="col-12" style="background-color: white; padding: 15px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title text-center w-100">تفاصيل الدورة</h3>
        </div>



     @if(Session::has('success'))
               <div class="alert alert-success" role= "alert">
             {{  Session::get('success')}}
             </div>
               @endif
             @if(Session::has('error'))
               <div class="alert alert-error" role= "alert">
             {{  Session::get('error')}}
             </div>
               @endif












        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>اسم الكورس</th>
                    <td>{{ $data['course_name']}}</td>
                    {{-- <td>{{ $data->course_name}}</td> --}}
                    {{-- <td>{{ $data->course_name ?? 'غير محدد' }}</td> --}}
                    {{-- <td>{{ $data->course->name ?? 'غير محدد' }}</td> --}}
                </tr>
                <tr>
                    <th>سعر الدورة</th>
                    <td>{{ $data->price }}</td>
                </tr>
                <tr>
                    <th>تاريخ البداية</th>
                    <td>{{ $data->start_date }}</td>
                </tr>
                <tr>
                    <th>تاريخ الانتهاء</th>
                    <td>{{ $data->end_date }}</td>
                </tr>
                <tr>
                    <th>ملاحظات</th>
                    <td>{{ $data->notes }}</td>
                </tr>
                <tr>
                    <th>تاريخ الإضافة</th>
                    <td>{{ $data->created_at }}</td>
                </tr>
                <tr>
                    <th>تاريخ التحديث</th>
                    <td>{{ $data->updated_at }}</td>
                </tr>


                {{-- -------------------------------- --}}
                <tr>
                    <th> عدد لطلاب المسجلين في الدورة </th>
                    <td>{{ $data['StudnetCounter']*1}}</td>
                    {{-- <td>{{ $data->StudnetCounter }}</td> --}}
                </tr>

             <tr>
                   <td colspan="2">

                        <a href="{{ route('training.add_student',$data['id']) }}" class="button" style="background-color:rgb(0, 23, 99);color: white; padding: 10px;margin: 2px; ">اضف طالب لدورة     </a>
                         <a href="{{ route('training.index') }}" class="btn btn-secondary">رجوع</a>
                    </td>
          </tr>

            </table>

            {{-- ---------------------------------------------------------------------------------------------------- --}}


                    @if(@isset($Training_courses_enrolments) and !@empty($Training_courses_enrolments) and @count($Training_courses_enrolments)>0)
                <table  id="example2" class="table table-bordered table-hover">
                {{-- <table class="table table-head-fixed"> --}}
                  <thead>
                    <tr>
                      <th style="width:20%">اسم الطالب  </th>
                      {{-- <th>  اسم الطالب   </th> --}}
                      <th>  تاريخ التسجيل   </th>
                      <th>   تاريخ الاضافة    </th>
                      <th>التحكم </th>
                    </tr>


                  </thead>
                  <tbody>
                    @foreach ( $Training_courses_enrolments as $info )

                    <tr>
                      <td>{{ $info->student_name}}</td>
                      <td>{{ $info->enrolments_date}}</td>
                      <td>{{ $info->created_at}}</td>

                      <td style="width:17%;">
                        <a href="{{ route('training.delete_from_student',$info->id) }}" class="button" style="background-color:red;color: white; padding: 10px;margin: 2px; ">حذف  </a>

                    </td>


                    </tr>

               @endforeach

                  </tbody>
                </table>



                 @else
                 <p style="text-align: center;color: brown;margin-top: 10px;">عفوا لا توجد بيانات لعرضها </p>
                @endif







        </div>
    </div>
</div>
@endsection
