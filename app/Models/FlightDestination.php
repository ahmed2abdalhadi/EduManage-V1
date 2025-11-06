<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlightDestination extends Model
{
    //

        protected $table = 'flight_destination';
    protected $fillable = ['destination', 'flight_id' ];




    public function flight(){
      return $this->belongsTo(Flight::class);
    }







}