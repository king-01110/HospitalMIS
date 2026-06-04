<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalIncome extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'hospital_incomes';
}
