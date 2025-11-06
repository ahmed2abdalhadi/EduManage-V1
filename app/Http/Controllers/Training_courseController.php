<?php

namespace App\Http\Controllers;

use App\Http\Requests\Createtraingcourse;
use App\Http\Requests\trainingAddStudent;
use App\Models\Courses;
use App\Models\Student;
use App\Models\Training_course;
use Illuminate\Http\Request;
use App\Models\Training_courses_enrolments;

class Training_courseController extends Controller
{

    public function index()
    {
    $data= Training_course::all();
    if(!empty($data)){
        foreach($data as $info){
            $info->course_name=Courses::where('id','=',$info->courseID)->value('name');
        // هذا الحقل course_name غير موجود في قاعدة البيانات، بل هو مؤقت لتستخدمه في العرض فقط داخل Blade.
        }
    }

      return view('training_courses.index',['data'=>$data]);    }



    public function create()
    {
             $courses=Courses::select("id","name")->where("active",1)->get();
         return view('training_courses.create', compact('courses'));

        }



    public function store(Createtraingcourse $request)
    {

             $training_course = new Training_course();
            $training_course->courseID =$request->courseID;
            $training_course->start_date =$request->start_date;
            $training_course->end_date =$request->end_date;
            $training_course->price =$request->price;
            $training_course->notes =$request->notes;
            $training_course->save();
           return redirect()->route('training.index')->with(['success'=>'تم اضافة البيانات بنجاح ']);
    }






    public function edit($id)
    {
    $data = Training_course::find($id);

    if(empty($data)){
     return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
    }

    //  احضار الكورسات المفعلة
             $courses=Courses::select("id","name")->where("active",1)->get();



        return view('training_courses.edit',['data'=>$data ,'courses'=>$courses]);    }


    /**
     * Update the specified resource in storage.
     */
 public function update(Createtraingcourse $request, $id)
{
    // 1. جلب الطالب أو عرض رسالة خطأ إن لم يوجد
    $data_training_course = Training_course::find($id);

    if (!$data_training_course) {
        return redirect()->route('students.index')->with('error', 'عفوا، غير قادر على الوصول للبيانات المطلوبة.');
    }

            $data_training_course->courseID =$request->courseID;
            $data_training_course->start_date =$request->start_date;
            $data_training_course->end_date =$request->end_date;
            $data_training_course->price =$request->price;
            $data_training_course->notes =$request->notes;
            $data_training_course->save();

    return redirect()->route('training.index')->with('success', 'تم تحديث البيانات بنجاح.');
}




    public function destroy($id)
    {
      $training_course = Training_course::find($id);
          if(empty($training_course)){
          return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
          }
          $training_course->delete();
         return redirect()->route('training.index')->with(['success'=>'تم حذف البيانات بنجاح ']);


    }
    public function details($id)

    {
    //         $data = Training_course::find($id);
    //             if(empty($data)){
    //             return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
    //             }
    // //  احضار الكورسات المفعلة
    //          $courses=Courses::select("id","name")->where("active",1)->get();
    //     return view('training_courses.details',['data'=>$data ,'courses'=>$courses]);



       $dataTraining = Training_course::find($id);
           if(empty($dataTraining)){
               return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
                }

        $dataTraining['course_name']= Courses::where('id','=' ,$dataTraining['courseID'])->value('name');
        //   $dataTraining['StudnetCounter']=Training_courses_enrolments::where('training_courses_id','=',$id);   خطا
              $dataTraining['StudnetCounter'] = Training_courses_enrolments::where('training_courses_id', $id)->count();

            // --------------------------
         $Training_courses_enrolments=Training_courses_enrolments::select("*")->where('training_courses_id','=',$id)->get();
         if(!empty($Training_courses_enrolments)){

            foreach($Training_courses_enrolments as $info){

                $info->student_name =Student::where('id','=',$info->StudentID)->value('name');

            }
         }

              return view('training_courses.details',['data'=>$dataTraining,'Training_courses_enrolments'=>$Training_courses_enrolments]);




    }







     public function training_add_student($id){

       $dataTraining = Training_course::find($id);
           if(empty($dataTraining)){
               return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
                }

        $student=Student::select("id","name")->where("active",1)->get();
        return view('training_courses.add_student', ['student'=>$student,'data'=>$dataTraining]);
          // return view('training_courses.add_student', compact('student'));

        }


    public function training_do_add_student(trainingAddStudent $request,$id){

           $dataTraining = Training_course::find($id);
           if(empty($dataTraining)){
               return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
                }



         $studnetCounter= Training_courses_enrolments::where('training_courses_id', '=',$id)->where('StudentID','=',$request->StudentID)->count();
        if($studnetCounter > 0){

           return redirect()->route('training.details',$id)->with(['error'=>'عفوا هذا الطالب مسجل من قبل     ']);

        }


        $dataToInsert['training_courses_id']=$id;
        $dataToInsert['StudentID']=$request->StudentID;
        $dataToInsert['enrolments_date']=$request->enrolments_date;
        Training_courses_enrolments::create($dataToInsert);
           return redirect()->route('training.details',$id)->with(['success'=>'      تم اضافة الطالب بنجاح      ']);










    }




    public function training_delete_from_student($id){

     $data_training_courses_enrolments = Training_courses_enrolments::find($id);
           if(empty($data_training_courses_enrolments)){
               return redirect()->route('training.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
                }



      $data_training_courses_enrolments->delete();

           return redirect()->route('training.details',$data_training_courses_enrolments['training_courses_id'])->with(['success'=>'      تم حذف  الطالب  بنجاح      ']);





    }




















}
