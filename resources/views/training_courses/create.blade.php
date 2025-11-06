@extends('Main_layout')

@section('title')
اضافة دورة  جديد @endsection

@section('content')
<div class="col-md-12">
   <form method="POST" action="{{ route('training.store') }}" style="with:80%; margin: 0 auto;background-color:white; ">
@csrf

             <div class="card-body">

            @if(Session::has('error'))
               <div class="alert alert-error" role= "alert">
             {{  Session::get('error')}}
             </div>
               @endif


                 <div class="form-group">
                 <label for="name">ادخل  الكورس المخصص لدورة     </label>
                  <select name="courseID" id="courseID" class="form-control select2">
                    <option value="">اخترالكورس </option>

                  @if(!@empty($courses))
                     @foreach ($courses ?? [] as $info)
                         {{-- <option value="{{ $info->id }}">{{ $info->name }}</option> --}}

                         {{-- <option value="{{ $info->id }}" @if(old('courseID'==$info->id)) selected @endif>{{ $info->name }}</option> --}}
                      <option value="{{ $info->id }}" @if(old('courseID') == $info->id) selected @endif>{{ $info->name }}</option>

                         @endforeach
                 @endif
                </select>

                     @error('courseID')
                     <span style="color: red;"> {{$message}}</span>
                      @enderror
                </div>


                {{-- ---------------------------------------- --}}


                  <div class="form-group">
                    <label for="price">ادخل سعر الكورس    </label>
                    <input type="text"  name="price" class="form-control"
                     oninput="this.value=this.value.replace(/[^0-9.]/g,'');"
                       id="price" value="{{ old('price') }}" placeholder=" السعر ">
                 @error('price')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>

                {{-- ---------------------------------------- --}}



                  <div class="form-group">
                    <label for="start_date">ادخل تاريخ البداية   </label>
                    <input type="date"  name="start_date" class="form-control" id="start_date" value="{{ old('start_date') }}" placeholder=" العنوان ">
                 @error('start_date')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>

                {{-- ---------------------------------------- --}}


                  <div class="form-group">
                    <label for="end_date">ادخل تاريخ الانتهاء  </label>
                    <input type="date"  name="end_date" class="form-control" id="end_date" value="{{ old('end_date') }}" placeholder=" الهوية ">
                 @error('end_date')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>


                {{-- ---------------------------------------- --}}

                  <div class="form-group">
                    <label for="notes">ادخل  ملاحظة  </label>
                    <input type="text"  name="notes" class="form-control" id="notes" value="{{ old('notes') }}" placeholder=" ملاحظة ">
                 @error('notes')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div>


                <div class="form-group">
                  <button type="submit" class="btn btn-primary" >اضف الدورة التدريبة   </button>
                </div>
              </form>
</div>
              @endsection
