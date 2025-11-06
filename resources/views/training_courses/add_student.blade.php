@extends('Main_layout')

@section('title')
اضافة طالب لدورة
 @endsection

@section('content')
<div class="col-md-12">
   <form method="POST" action="{{ route('training.do_add_student',$data['id']) }}" style="with:80%; margin: 0 auto;background-color:white; ">
@csrf

             <div class="card-body">

            @if(Session::has('error'))
               <div class="alert alert-error" role= "alert">
             {{  Session::get('error')}}
             </div>
               @endif


                 <div class="form-group">
                 <label for="name">    اضافة طالب لدورة     </label>
                  <select name="StudentID" id="StudentID" class="form-control select2">
                    <option value="">اختر الطالب   </option>

                  @if(!@empty($student))
                     @foreach ($student ?? [] as $info)
                         {{-- <option value="{{ $info->id }}">{{ $info->name }}</option> --}}

                         {{-- <option value="{{ $info->id }}" @if(old('courseID'==$info->id)) selected @endif>{{ $info->name }}</option> --}}
                      <option value="{{ $info->id }}" @if(old('StudentID') == $info->id) selected @endif>{{ $info->name }}</option>

                         @endforeach
                 @endif
                </select>

                     @error('StudentID')
                     <span style="color: red;"> {{$message}}</span>
                      @enderror
                </div>


                {{-- ---------------------------------------- --}}

                @php
                    $defaultDate = old('enrolments_date') ?? date('Y-m-d');
                @endphp

                <div class="form-group">
                    <label for="enrolments_date">ادخل تاريخ التسجيل بالدورة</label>
                    <input type="date" name="enrolments_date" class="form-control" id="enrolments_date"
                        value="{{ $defaultDate }}" placeholder="العنوان">

                    @error('enrolments_date')
                        <span style="color: red;">{{ $message }}</span>
                    @enderror
                </div>





                {{-- ---------------------------------------------------------- --}}
                  {{-- <div class="form-group">
                    <label for="enrolments_date">ادخل تاريخ التسجيل بالدورة     </label>
                    <input type="date"  name="enrolments_date" class="form-control" id="enrolments_date"

                    {{-- وضع كود php لكتابة تاريخ اليوم بشمل ديفولت  --}}
                    {{-- @php echo date("Y-m-d");@endphp
                    value="{{ old('enrolments_date') }}" placeholder=" العنوان ">


                    @error('enrolments_date')
                     <span style="color: red;"> {{$message}}</span>
                 @enderror
                </div> --}}

                {{-- ---------------------------------------- --}}



                <div class="form-group">

                    <button type="submit" class="btn btn-primary" >اضف  الطالب لدورة     </button>
                  <a href="{{ route('training.details',$data['id']) }}" class="button" style="background-color:rgb(253, 73, 50);color: white; padding: 10px;margin: 2px; ">تراجع     </a>

                </div>
              </form>
</div>
              @endsection




