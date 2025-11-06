<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use Illuminate\Http\Request;
use App\Http\Requests\CreateCourseValidationRequest;
use App\Traits\GeneralTraits;


class CoursesController extends Controller
{

    use GeneralTraits;


    public function index()
    {
        //   GeneralTraits
        // $this->ahmedTraits();

        $data= Courses::all();
      return view('courses.index',['data'=>$data]);
    }


    public function create()
    {
     return view('courses.create');
    }


    public function store(CreateCourseValidationRequest $request)
    {

    //  نريد ان نضيف شرط في حال تكرر الاسم يعيد التوجي لشي اخر
      $counter=Courses::where('name','=',$request->name)->count();
      if($counter>0)
        //  يمكن لي ان احدد مدى التكرار
        return redirect()->back()->with(['error'=>'عفوا الاسم مسجل مسبقا '])->withInput();



        // الحالة العادية
             $courses = new Courses();
            $courses->name =$request->name;
            $courses->active =$request->active;
            $courses->save();
           return redirect()->route('courses.index')->with(['success'=>'تم اضافة البيانات بنجاح ']);


    }


    public function show(Courses $courses)
    {
        //
    }


    public function edit($id)
    {

    $data = Courses::find($id);
    if(empty($data)){
     return redirect()->route('courses.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
    }

 return view('courses.edit',['data'=>$data]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreateCourseValidationRequest $request,$id)
    {
            $courses = Courses::findOrFail($id);
            $courses->name =$request->name;
            $courses->active =$request->active;
            $courses->save();
           return redirect()->route('courses.index')->with(['success'=>'تم تحديث البيانات بنجاح ']);
            }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // 1111
        //  $courses = Courses::find($id);
        //  $courses->delete();
        //    return redirect()->route('courses.index')->with(['success'=>'تم حذف البيانات بنجاح ']);

        //22222
    //  Courses::where("id","=",$id)->delete();
    //  return redirect()->route('courses.index')->with(['success'=>'تم حذف البيانات بنجاح ']);

// ------------------------------------------------


          $courses = Courses::find($id);
          if(empty($courses)){
          return redirect()->route('courses.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
          }
          $courses->delete();
         return redirect()->route('courses.index')->with(['success'=>'تم حذف البيانات بنجاح ']);





    }
}
