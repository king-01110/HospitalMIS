<?php

namespace App\Models;

use App\Http\Controllers\DoctorController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class prints extends Model
{
    use HasFactory;

    public function doctor(){
        return $this->belongsTo(DoctorController::class);
    }
}
