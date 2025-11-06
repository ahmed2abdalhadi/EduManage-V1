<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Country;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Notifications\CreateStudent;
use App\Http\Requests\CreateStudentRequest;
use Illuminate\Support\Facades\Notification;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

               // customHelpers
               //    ahmed();
       //    lang
    session()->put('locale','ar');

     // $data= Student::all();
        // paginate 77
         $data= Student::paginate(3);

    // -احضار الدولة بوجود ال ايدي
    // جلب اسم الدولة بناءً على country_id لكل طالب

    if(!empty($data)){
        foreach($data as $info){
            $info->country_name=Country::where('id','=',$info->country_id)->value('name');
        }
    }

    // بديل افضل لتقليل عمليات الاستعلامات
    //   $data = Student::with('country')->get();
      // يجلب الطلاب مع بيانات الدولة المرتبطة مباشرة

      return view('student.index',['data'=>$data]);    }


    public function create()
    {
            // $country = Country::all(); // جلب كل الدول من جدول countries
     $country=country::select("id","name")->where("active",1)->get();

         return view('student.create', compact('country'));
    }


//     public function store(CreateStudentRequest $request)
//     {
//    //  نريد ان نضيف شرط في حال تكرر الاسم يعيد التوجي لشي اخر
//       $counter=Student::where('name','=',$request->name)->count();
//       if($counter>0)
//         //  يمكن لي ان احدد مدى التكرار
//         return redirect()->back()->with(['error'=>'عفوا الاسم مسجل مسبقا '])->withInput();



//         // الحالة العادية
//              $student = new Student();
//             $student->name =$request->name;
//             $student->phones =$request->phones;
//             $student->address =$request->address;
//             // $student->image =$request->image;
//             $student->nationalID =$request->nationalID;
//             $student->notes =$request->notes;
//             $student->country_id =$request->country_id;
//             $student->active =$request->active;

//             // upload image

//         //     if($request->has('photo')){
//         //    $image=$request->photo;
//         //    $extension=strtolower($image->extension());
//         //    $filenname=time().rand(1,1000).".".$extension;
//         //    $image->move("uploads",$filenname);
//         //    $student->image=$filenname;

//         //     }

//             if ($request->hasFile('photo')) {
//                 $image = $request->file('photo');
//                 $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
//                 $image->move(public_path('uploads'), $filename);
//                 $student->image = $filename;
//             }
//             $student->save();

//          //   ارسال اشعار لكل المستخدمين  بالنظام  بايتام عملية اضافة طالب جديد

//             $user=User::select("id")->get();
//             $content="تم اضافة طالب  جديد باسم ".$request->name;
//             Notification::send($users,new CreateStudent($request->name,$content));

//            return redirect()->route('students.index')->with(['success'=>'تم اضافة البيانات بنجاح ']);
//     }



public function store(CreateStudentRequest $request)
{
    //  نريد ان نضيف شرط في حال تكرر الاسم يعيد التوجي لشي اخر
    $counter = Student::where('name', '=', $request->name)->count();
    if ($counter > 0)
        //  يمكن لي ان احدد مدى التكرار
        return redirect()->back()->with(['error' => 'عفوا الاسم مسجل مسبقا '])->withInput();


    // الحالة العادية
    $student = new Student();
    $student->name = $request->name;
    $student->phones = $request->phones;
    $student->address = $request->address;
    // $student->image =$request->image;
    $student->nationalID = $request->nationalID;
    $student->notes = $request->notes;
    $student->country_id = $request->country_id;
    $student->active = $request->active;


    // upload image

    //     if($request->has('photo')){
    //    $image=$request->photo;
    //    $extension=strtolower($image->extension());
    //    $filenname=time().rand(1,1000).".".$extension;
    //    $image->move("uploads",$filenname);
    //    $student->image=$filenname;

    //     }

    if ($request->hasFile('photo')) {
        $image = $request->file('photo');
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads'), $filename);
        $student->image = $filename;
    }

    $student->save();


    //   ارسال اشعار لكل المستخدمين  بالنظام  بايتام عملية اضافة طالب جديد

    $users = User::select('id')->get(); // ← تعديل الاسم من $user إلى $users
    $content = "تم اضافة طالب  جديد باسم " . $request->name;
    Notification::send($users, new CreateStudent($request->name, $content));

    return redirect()->route('students.index')->with(['success' => 'تم اضافة البيانات بنجاح ']);
}


    public function show(Student $student)
    {
        //
    }

    public function edit($id)
    {
    $data = Student::find($id);

    if(empty($data)){
     return redirect()->route('students.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
    }

            // احضار الدول
        //   $country = Country::all(); // جلب كل الدول من جدول countries
        //  222 جلب الدول الاكتيف
            $country=country::select("id","name")->where("active",1)->get();

        return view('student.edit',['data'=>$data ,'country'=>$country]);    }



 public function update(CreateStudentRequest $request, $id)
{
    // 1. جلب الطالب أو عرض رسالة خطأ إن لم يوجد
    $dataStudent = Student::find($id);

    if (!$dataStudent) {
        return redirect()->route('students.index')->with('error', 'عفوا، غير قادر على الوصول للبيانات المطلوبة.');
    }

    // 2. تحديث الحقول النصية مباشرة
    $dataStudent->name        = $request->name;
    $dataStudent->phones      = $request->phones;
    $dataStudent->address     = $request->address;
    $dataStudent->nationalID  = $request->nationalID;
    $dataStudent->notes       = $request->notes;
    $dataStudent->country_id  = $request->country_id;
    $dataStudent->active      = $request->active;

    // 3. التحقق من رفع صورة جديدة
    if ($request->hasFile('photo')) {
        $image = $request->file('photo');

        // اسم فريد للملف
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        // رفع الملف إلى public/uploads
        $image->move(public_path('uploads'), $filename);

        // حذف الصورة القديمة إذا وجدت
        if ($dataStudent->image && file_exists(public_path('uploads/' . $dataStudent->image))) {
            unlink(public_path('uploads/' . $dataStudent->image));
        }

        // حفظ الاسم الجديد
        $dataStudent->image = $filename;
    }

    // 4. حفظ التعديلات
    $dataStudent->save();

    return redirect()->route('students.index')->with('success', 'تم تحديث البيانات بنجاح.');
}


    public function destroy($id)
    {
      $courses = Student::find($id);
          if(empty($courses)){
          return redirect()->route('students.index')->with(['error'=>'عفوا غير قادر للوصول للبيانات المطلوبة  ']);
          }
          $courses->delete();
         return redirect()->route('students.index')->with(['success'=>'تم حذف البيانات بنجاح ']);


    }



//  public function students_ajax_search(Request $request){


// if($request->ajax()){

//     $name =$request->name;
//     // paginate 77
//     $data = Student::where('name','LIKE',"%{$name}%")->paginate(2);
//     // $data = Student::where('name','LIKE',"%{$name}%")->get();

//     if (!empty($data)){

//         foreach ($data as $info){

// $info->country_name =country::where('id','=',$info-> country_id)->value('name');
//         }
//     }

//         return view('student.students_ajax_search',['data'=>$data]);

//     }



// }




//  public function students_ajax_search(Request $request){

// if($request->ajax()){

//     $name =$request->name;
//     $active =$request->active;
//     if (!empty($name)){

//         // اعمل شرط دائما يرجع  صح
//         $filed1 = "id";
//         $operator1 = ">";
//         $value1 = "0";
//     }
//     else{
//         $filed1 = "name";
//         $operator1 = "LIKE";
//         $value1 = "%{$name}%";
//     }

//     if($active == "all"){
//         // اعمل شرط دائما يرجع  صح

//                 $filed2 = "id";
//                 $operator2 = ">";
//                 $value2 = "0";
//     }
//     else{
//         $filed2 = "active";
//         $operator2 = "=";
//         $value2 = "$active";
//     }
//     $data = Student::where($filed1,$operator1,$value1)
//     ->where($filed2,$operator2,$value2)->paginate(2);

//     if (!empty($data)){
//         foreach ($data as $info){
//         $info->country_name =country::where('id','=',$info-> country_id)->value('name');
//         }
//     }
//        return view('student.students_ajax_search',['data'=>$data]);

//     }



// }











public function students_ajax_search(Request $request)
{
    if ($request->ajax()) {
        $name = $request->name;
        $active = $request->active;

        // ابدأ الاستعلام الأساسي
        $query = Student::query();

        // إضافة شرط الاسم إن وُجد
        if (!empty($name)) {
            $query->where('name', 'LIKE', "%{$name}%");
        }

        // إضافة شرط حالة التفعيل
        if ($active !== null && $active !== "all") {
            $query->where('active', '=', $active);
        }

        // تنفيذ الاستعلام مع ترقيم الصفحات
        $data = $query->paginate(2);

        // جلب اسم الدولة
        if (!empty($data)) {
            foreach ($data as $info) {
                $info->country_name = Country::where('id', '=', $info->country_id)->value('name');
            }
        }

        return view('student.students_ajax_search', ['data' => $data]);
    }
}






}
