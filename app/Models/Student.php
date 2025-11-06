<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{


     protected $table = 'students';

     protected $guarded =[];

    // protected $fillable =
    // [
    // 'name',
    // 'phones',
    // 'address',
    // 'image',
    // 'nationalID',
    // 'notes',
    // 'country_id',
    // 'active' ];






//     public function country()
// {
//     return $this->belongsTo(Country::class, 'country_id');
// }

}
