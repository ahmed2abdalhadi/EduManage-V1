<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Flight extends Model
{

   use HasFactory;

   use SoftDeletes;

    // protected $guarded = []; // يسمح بجميع الحقول   //  يمكن كتابة الحقول لمنعها

    protected $fillable = ['name', 'created_at']; // أضف الحقول المسموح بملئها

    //


    public function destination(){
      return $this->hasOne(FlightDestination::class);
    }



    public function booking(){
      return $this->hasMany(flight_booking::class,'flight_id');
    }















}