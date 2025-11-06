<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    //

    // تعريف وربط الجدول
 protected $table ='countries';

   protected $fillable = ['name', 'created_at','updated_at','active']; // أضف الحقول المسموح بملئها

}