 {{-- اورث كل صفحة     --}}
@extends('Main_layout')

 {{-- غير المحتوى   و النافبار   و العنوان   --}}



     {{-- وغير  كل من التالي  الذي محجوز له مكان ب yield  --}}
@section('title')
الرئيسية
@endsection


@section('content')

<div class=""  style=" background-size:cover;  height: 550px; width: 85%; margin:0 auto;background-image: url('{{ asset("admin/images/layout.jpg") }}')"></div>

@endsection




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





