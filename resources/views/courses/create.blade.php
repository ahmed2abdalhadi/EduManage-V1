@extends('Main_layout')

@section('title')
اضافة كورس جديد @endsection


@section('content')
<div class="col-md-12">
   <form method="POST" action="{{ route('courses.store') }}" style="with:80%; margin: 0 auto;background-color:white; ">
@csrf

             <div class="card-body">

            @if(Session::has('error'))
               <div class="alert alert-error" role= "alert">
             {{  Session::get('error')}}
             </div>

               @endif
                  <div class="form-group">
                    <label for="name">ادخل اسم الكورس </label>
                    <input type="text"  name="name" class="form-control" id="name" value="{{ old('name') }}" placeholder="اسم الكورس ">

                 @error('name')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror

                </div>

                  <div class="form-group">
               <label for=""> حالة التفعيل  </label>

                <select name="active" id="active" class="form-control">
                    <option value="">اخترالحالة  </option>
                    <option value="1"   @if(old('active')==1) selected @endif >مفعل </option>
                   {{-- في بعض الاحيان يعتبر  الفراغ صفر   --}}
                    <option value="0"  @if(old('active')==0 and old('active')!='') selected @endif>معطل </option>

                </select>

                 @error('active')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                   </div>

                <div class="form-group">
                  <button type="submit" class="btn btn-primary" >اضف </button>
                </div>
              </form>
</div>
              @endsection
