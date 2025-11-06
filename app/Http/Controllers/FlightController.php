<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;
//  تحقق خارجي
use App\Http\Requests\CreateFlightRequest;

class FlightController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function index()
    {

// مه علاقة ->with('destination')

$data = Flight::withTrashed()->with('destination')->with('booking')->paginate(10);

    // if(!empty($data)){
    //   foreach($data as $info){

    //      $theBooking=$info->booking;
    //     if(!empty($info->booking)){

    //    foreach($info->booking as $book){

    //     echo $book->traveler_name;
    //     // echo $book->flight->name;

    //     }
    //   }
    // }

   // $data = Flight::withTrashed()->paginate(10);
    //   $data = Flight::paginate(10);

    //   $data = Flight::where('id',1)->get();

    //   $data = Flight::all();
    // return view('Flights');
    return view('Flights',['data'=>$data]);
    // return view('Flights',compact('data'));

    }


    public function create()
    {
     return view('createFlights');
    }


    public function store(CreateFlightRequest $request)
    {


        // public function store(Request $request)
    // // دالة التحقق  لمشاريع البسيطة لكن يجي استخدام منطام app
    // $validated =$request ->validate(['name'=>'required']);







                                     // 1111111111// الطريقة الاولى لتسجيل البيانات
        // $dataToInsert=
        // [
        //    'name'=>$request->name,
        //   'created_at'=>date('Y-m-d H:i:s')
        // ];
        // Flight::create($dataToInsert);

                                     // 222222222// الطريقة الثانية  لتسجيل البيانات
        // $dataToInsert['name']=$request->name;
        // $dataToInsert['created_at']=$request->created_at;
        // Flight::create($dataToInsert);

                //    غير مرتبط ب fillable    //   مفضلة  // 3333333// الطريقة الثالثة  لتسجيل البيانات

                      $flight = new Flight();
                         $flight->name =$request->name;
                         $flight->notes =$request->notes;
                         $flight->save();


           return redirect()->route('flights.index');









    }



    public function show(Flight $flight)
    {
        //
    }


    // public function edit(Flight $flight)
    // {

    //     $data =Flight::find($flight);
    //     //  return view('Flights',compact('data'));
    //      return view('editFlights',['data'=>$data]);

    // }
    public function edit(Flight $flight)
{
    // مباشرة استخدم الكائن بدون بحث
    return view('editFlights', ['flight' => $flight]); // ← هنا التعديل
}



    public function update(Request $request, Flight $flight)
    {
            $flight->name = $request->name;
            $flight->notes =$request->notes;

    $flight->save();
 return redirect()->route('flights.index');


         // في حالة  راوت عادي
//  1111111111111111111
// $flight =Flight::find($id);
// $flight ->name =$request->name;
// $flight ->save();

        // في حالة  راوت عادي
// 222222222222222222
// $DataToUpdate['name']=$request->name;
// Flight::where("id","=",$id)->update($DataToUpdate);
//  return redirect()->route('flights.index');

    }

    public function destroy(Flight $flight)
    {

        $flight->delete();
        // يتم استخدامه في حالة تفعيل  سوغت دليت
        // $flight->forceDelete();

        //   مع فورم مع ريسوس  حذف الرحلة من قاعدة البيانات


           //111111111 في حالة  راوت عادي
        // $flight=Flight::find($id)
        // $flight->delete();

           //2222222222 في حالة  راوت عادي
  //    Flight::where("id","=",$id)->delete();

    return redirect()->route('flights.index');

    }



    // public function flightsforceDelete($id)
    // {
    //          $flight=Flight::find($id);
    //           $flight->forceDelete();
    // return redirect()->route('flights.index');

    // }


    // public function flightsRestore($id)
    // {
    //          $flight=Flight::find($id);
    //           $flight->restore();
    // return redirect()->route('flights.index');

    // }

public function flightsRestore($id)
{
    $flight = Flight::withTrashed()->find($id);

    if ($flight) {
        $flight->restore();
        return redirect()->route('flights.index')->with('success', 'تم استرجاع الرحلة بنجاح');
    }

    return redirect()->route('flights.index')->with('error', 'الرحلة غير موجودة أو لم يتم حذفها');
}



public function flightsforceDelete($id)
{
    $flight = Flight::withTrashed()->find($id);

    if (!$flight) {
        return redirect()->route('flights.index')->with('error', 'الرحلة غير موجودة.');
    }

    $flight->forceDelete();

    return redirect()->route('flights.index')->with('success', 'تم حذف الرحلة نهائيًا.');
}




}
