<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

       $data = Country::all();
     return view('Country',['data'=>$data]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

     return view('createCountry');


        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

       $validated =$request ->validate(['name'=>'required']);

            $country = new Country();
            $country->name =$request->name;
            $country->save();


           return redirect()->route('Country');
         }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
          $country =Country::find($id);
         return view('editCountry',compact('country'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $DataToUpdate['name']=$request->name;
        Country::where("id","=",$id)->update($DataToUpdate);
        return redirect()->route('Country');



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
      $country=Country::find($id);
     $country->delete();
     return redirect()->route('Country');

    }
}
