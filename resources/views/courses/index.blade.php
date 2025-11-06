@extends('Main_layout')

@section('title')
كورسات
@endsection


@section('content')
          <div class="col-12"  style="background-color: white; padding: 15px;">
          {{-- <div class="col-12" style="margin-top: 50px; background-color: white;"> --}}
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center;float: none;">بيانات الكورسات  </h3>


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


              <!-- /.card-header -->
              <div class="card-body table-responsive p-0" style="height: 300px;">
               <a href="{{ route('courses.create') }}" class="btn btn-sm btn-info pull-right" style="margin-bottom: 10px;"> اضافة كورس جديد </a>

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


                    @if(@isset($data) and !@empty($data) and @count($data)>0)
                <table  id="example2" class="table table-bordered table-hover">
                {{-- <table class="table table-head-fixed"> --}}
                  <thead>
                    <tr>
                      <th>اسم الكورس  </th>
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
                      <td>@if($info->active==1) مفعل  @else معطل @endif</td>
                      {{-- <td>{{ $info->active}}</td> --}}
                      <td>{{ $info->created_at}}</td>
                      <td>{{ $info->updated_at}}</td>
                      <td>
                        <a href="{{ route('courses.edit',$info->id) }}" class="button" style="background-color:green;color: white; padding: 10px; ">تعديل </a>
                        <a href="{{ route('courses.destroy',$info->id) }}" class="button" style="background-color:red;color: white; padding: 10px; ">حذف نهائي </a>
                      </td>


                    </tr>

               @endforeach

                  </tbody>
                </table>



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



