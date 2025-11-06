@extends('Main_layout')

@section('title')
تعديل بيانات الطالب
 @endsection


@section('content')
<div class="col-md-12">
   <form method="POST" action="{{ route('students.update',$data['id']) }}" enctype="multipart/form-data"  style="with:80%; margin: 0 auto;background-color:white; ">
@csrf
{{-- @method('PUT') --}}

{{-- value="{{old('name',$data ['name'])}}" --}}
             <div class="card-body">
            @if(Session::has('error'))
               <div class="alert alert-error" role= "alert">
             {{  Session::get('error')}}
             </div>
               @endif

                  <div class="form-group">
                    <label for="name">ادخل اسم الطالب  </label>
                    <input type="text"  name="name" class="form-control" id="name" value="{{old('name',$data ['name'])}}">
                 @error('name')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>
                {{-- ---------------------------------------- --}}

                  <div class="form-group">
                    <label for="phones">ادخل رقم الهاتف  </label>
                    <input type="text"  name="phones" class="form-control" id="phones" value="{{old('phones',$data ['phones'])}}">
                 @error('phones')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>
                {{-- ---------------------------------------- --}}
                  <div class="form-group">
                    <label for="address">ادخل العنوان  </label>
                    <input type="text"  name="address" class="form-control" id="address" value="{{old('address',$data ['address'])}}">
                 @error('address')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>
                {{-- ---------------------------------------- --}}


                  <div class="form-group">
                    <label for="nationalID">ادخل رقم الهوية  </label>
                    <input type="text"  name="nationalID" class="form-control" id="nationalID" value="{{old('nationalID',$data ['nationalID'])}}">
                 @error('nationalID')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>
                {{-- ---------------------------------------- --}}
                  <div class="form-group">
                    <label for="notes">ادخل  ملاحظة  </label>
                    <input type="text"  name="notes" class="form-control" id="notes" value="{{old('notes',$data ['notes'])}}">
                 @error('notes')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>
                {{-- ---------------------------------------- --}}

                   <div class="form-group">
                    <label for="">دولة الطالب</label>
                    <select name="country_id" id="country_id" class="form-control select2">
                        <option value="">اختر الدولة</option>
                        @foreach ($country ?? [] as $info)
                            <option value="{{ $info->id }}"@if(old('country_id',$data['country_id']==$info->id)) selected @endif>{{ $info->name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <span style="color: red;"> {{$message}}</span>
                    @enderror
                </div>

                   {{-- ---------------------------------------- --}}


                  <div class="form-group">
               <label for=""> حالة التفعيل  </label>

                <select name="active" id="active" class="form-control">
                    <option value="">اخترالحالة  </option>
                    <option value="1"   @if(old('active',$data['active'])==1) selected @endif >مفعل </option>
                   {{-- في بعض الاحيان يعتبر  الفراغ صفر   --}}
                    <option value="0"  @if(old('active')==0) selected @endif>معطل </option>
                </select>


                 @error('active')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                   </div>
                {{-- ---------------------------------------- --}}








                  <div class="form-group">
                    <label for="">  قم يارفاق صورة فيحالة تغيرها  </label>

                     <img src="{{ asset('uploads/'.$data['image']) }}" style="width:200px; height:200px;" alt="">
                        <br>   <br>
                     <input type="file" name="photo" class="form-control" id="photo" accept="image/*">
                    @error('photo')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror

                   </div>


                <div class="form-group">
                  <button type="submit" class="btn btn-primary" >تحديث  </button>
                </div>
              </form>
</div>
              @endsection
