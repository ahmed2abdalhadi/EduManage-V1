@extends('Main_layout')

@section('title')
طلاب
@endsection


@section('content')
          <div class="col-12"  style="background-color: white; padding: 15px;">
          {{-- <div class="col-12" style="margin-top: 50px; background-color: white;"> --}}
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center;float: none;">{{ __('mycustom.StudentData')}} </h3>
                {{-- <h3 class="card-title" style="text-align: center;float: none;">بيانات الطلاب  </h3> --}}


                {{-- البحث   --}}
                {{-- <div class="card-tools">
                  <div class="input-group input-group-sm" style="width: 150px;">
                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                    <div class="input-group-append">
                      <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                </div>
              </div> --}}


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

                <a href="{{ route('students.create') }}" class="btn btn-sm btn-info pull-right" style="margin-bottom: 10px;"> {{ __('mycustom.ADDNEW')}}</a>
                {{-- <a href="{{ route('students.create') }}" class="btn btn-sm btn-info pull-right" style="margin-bottom: 10px;"> اضافة طالب جديد </a> --}}


      {{-- lang  --}}


      <a href="{{ route('ar') }}">AR</a>
      <a href="{{ route('en') }}">EN</a>


                 {{-- البحث --}}
            <div class="col-md-3">
              <label for=""> بحث باسم الطالب </label>

            <input type="text" class="form-control" name="searchByName"  id="searchByName"  placeholder="بحث باسم الطالب  " >
            </div>

                            {{-- 80 البحث --}}
            <div class="col-md-3">
                    <div class="form-group">
                    <label for=""> البحث بحالة التفعيل  </label>
                    <select name="active_search" id="active_search" class="form-control select2">
                    <option value="all">بحث بالكل  </option>
                    <option value="1">مفعل  </option>
                    <option value="0">معطل </option>

                    </select>
                    </div>
                    </div>
{{-- ------------------------------------------------------------------------------------------------------------------------------------------------------ --}}

              <!-- /.card-header -->
              <div class="card-body table-responsive p-0" style="height: 300px;" id="ajax_responce_div" >

                    @if(@isset($data) and !@empty($data) and @count($data)>0)
                <table  id="example2" class="table table-bordered table-hover">
                {{-- <table class="table table-head-fixed"> --}}
                  <thead>
                    <tr>
                      <th>اسم الكورس  </th>
                      <th> الهاتف </th>
                      <th> العنوان </th>
                      <th> صورة  </th>
                      <th> رقم الهوية  </th>
                      <th> ملاحظة  </th>
                      <th> المدينة:ID </th>

                      <th>حالة التفعيل </th>
                      <th>تارخ الاضافة </th>
                      <th>تاريح التحديث</th>
                      <th>-</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ( $data as $info )

                    <tr>
                      <td>{{ $info->name}}</td>
                      <td>{{ $info->phones}}</td>
                      <td>{{ $info->address}}</td>
                      {{-- <td>{{ $info->image}}</td> --}}
                      <td><img src="{{asset('uploads/' .$info->image) }}" alt="" style="width:70px; height:70px;"></td>
                      <td>{{ $info->nationalID}}</td>
                      <td>{{ $info->notes}}</td>
                      <td>{{ $info->country_id}}</td>
                      {{-- <td>{{ $info->country_id}}</td> --}}
                    {{-- <td>{{ $info->country->name ?? 'دولة غير معروفة' }}</td> --}}

                      <td>@if($info->active==1) مفعل  @else معطل @endif</td>
                      <td>{{ $info->created_at}}</td>
                      <td>{{ $info->updated_at}}</td>
                      <td style="width:17%;">
                        <a href="{{ route('students.edit',$info->id) }}" class="button" style="background-color:green;color: white; padding: 10px;margin: 2px; ">تعديل </a>
                        <br><br>

                        <a href="{{ route('students.destroy',$info->id) }}" class="button" style="background-color:red;color: white; padding: 10px;margin: 2px; ">حذف  </a>
                      </td>


                    </tr>

               @endforeach

                  </tbody>
                </table>


                        {{-- // paginate 77   index -> بدون id  --}}

                  <div class="col-md-12">
                        <br>
                        {{ $data->links('pagination::bootstrap-4') }}
                    </div>


                 @else
                 <p style="text-align: center;color: brown;margin-top: 10px;">عفوا لا توجد بيانات لعرضها </p>
                @endif



              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
@endsection


{{--
@section('breadcrumb')

    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
           <div class="col-sm-6">
            <h1 class="m-0 text-dark">الرئيسية</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية  </a></li>
              <li class="breadcrumb-item active">عرض </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
@endsection

 --}}



@section('scripts')
{{-- مشكلة في حفظ  --}}
{{-- <script>
//   دالة البحث
$(document).ready(function(){
    $(document).on('input',"#searchByName",function(e){
      var name= $(this).val();
      jQuery.ajax({
        url:'{{ route('students.ajax_search') }}',
        type:'post',
        dataType:'html',
        cache:false,
        data:{"_token":'{{ csrf_token() }}',name:name},
        success:function(data){

// بدل الجدول
// اي ضع الملفات بدب الجدول


$("#ajax_responce_div").html(data);
        },
        error:function(){

        }
      });

    });

    $(document).on('click', '#ajax_pagination_in_search a ', function(e) {
        e.preventDefault();

        // عند الضغط على الترقيم
        // alert();


            var name= $(this).val();

             var url = $(this).attr("href");

            jQuery.ajax({
            url:url,
            type:'post',
            dataType:'html',
            cache:false,
            data:{"_token":'{{ csrf_token() }}',name:name},
            success:function(data){
            $("#ajax_responce_div").html(data);
            },
            error:function(){

            }
            });














});






});






</script> --}}

{{-- بدون بحث متعدد  --}}
{{-- <script>
$(document).ready(function(){
    let currentSearchTerm = ''; // ✅ متغير لتخزين الكلمة التي يبحث عنها المستخدم

    // دالة البحث عند الكتابة
    $(document).on('input', "#searchByName", function(e){
        currentSearchTerm = $(this).val(); // ✅ خزّن الكلمة هنا

        $.ajax({
            url: '{{ route("students.ajax_search") }}',
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض النتائج في الجدول
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا إن أردت
            }
        });
    });

    // دالة الترقيم داخل نتائج البحث
    $(document).on('click', '#ajax_pagination_in_search a', function(e){
        e.preventDefault();
        var url = $(this).attr("href");

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm // ✅ استخدم الكلمة الحالية في البحث
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض الصفحة الجديدة
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا أيضًا
            }
        });
    });
});
</script> --}}


{{-- مع بحث متعدد  --}}
{{-- <script>
$(document).ready(function(){
    let currentSearchTerm = ''; // ✅ متغير لتخزين الكلمة التي يبحث عنها المستخدم
    let active_serchTerm = '';


 function make_search() {

        currentSearchTerm = $(#searchByName).val(); // ✅ خزّن الكلمة هنا
        active_serchTerm = $(#active_search).val();

        $.ajax({
            url: '{{ route("students.ajax_search") }}',
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm,
                active_search: active_serchTerm,
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض النتائج في الجدول
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا إن أردت
            }
        });


  }

// active_search

    // دالة البحث عند الكتابة
    $(document).on('input', "#searchByName", function(e){
        make_search();
    });

    $(document).on('change', "#active_search", function(e){
        // alert();
        make_search();
    });







    // دالة الترقيم داخل نتائج البحث
    $(document).on('click', '#ajax_pagination_in_search a', function(e){
        e.preventDefault();
          currentSearchTerm = $(#searchByName).val(); // ✅ خزّن الكلمة هنا
        active_serchTerm = $(#active_search).val();

        var url = $(this).attr("href");

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm ,
                 active_search: active_serchTerm,
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض الصفحة الجديدة
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا أيضًا
            }
        });
    });
});
</script> --}}


<script>
$(document).ready(function(){
    let currentSearchTerm = ''; // ✅ متغير لتخزين الكلمة التي يبحث عنها المستخدم
    let active_serchTerm = ''; // ✅ متغير لتخزين الحالة (active)

    function make_search() {
        currentSearchTerm = $("#searchByName").val(); // ✅ خزّن الكلمة هنا
        active_serchTerm = $("#active_search").val(); // ✅ خزّن حالة التفعيل

        $.ajax({
            url: '{{ route("students.ajax_search") }}',
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm,
                active: active_serchTerm, // ✅ عدلنا الاسم ليتوافق مع PHP
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض النتائج في الجدول
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا إن أردت
            }
        });
    }

    // active_search

    // دالة البحث عند الكتابة
    $(document).on('input', "#searchByName", function(e){
        make_search();
    });

    // دالة البحث عند تغيير حالة التفعيل
    $(document).on('change', "#active_search", function(e){
        make_search();
    });

    // دالة الترقيم داخل نتائج البحث
    $(document).on('click', '#ajax_pagination_in_search a', function(e){
        e.preventDefault();
        currentSearchTerm = $("#searchByName").val(); // ✅ خزّن الكلمة هنا
        active_serchTerm = $("#active_search").val();

        var url = $(this).attr("href");

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'html',
            cache: false,
            data: {
                "_token": '{{ csrf_token() }}',
                name: currentSearchTerm,
                active: active_serchTerm, // ✅ عدلنا الاسم ليتوافق مع PHP
            },
            success: function(data){
                $("#ajax_responce_div").html(data); // ✅ عرض الصفحة الجديدة
            },
            error: function(){
                // يمكنك عرض رسالة خطأ هنا أيضًا
            }
        });
    });
});
</script>







@endsection
