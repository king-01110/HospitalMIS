<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    use HasFactory;

    protected $guarded=[];

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function doctor()
    {
        return $this->hasManyThrough(Doctor::class, Appointment::class);
    }


    public static function getPatientsByDateRange($startDate, $endDate)
    {
        return self::whereBetween('created_at', [$startDate, $endDate])->get();
    }

    public static function getDailyIncome()
    {
        return self::whereDate('created_at', Carbon::today())->sum('fees');
    }

    public static function getWeeklyIncome()
    {
        return self::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('fees');
    }

    public static function getMonthlyIncome()
    {
        return self::whereMonth('created_at', Carbon::now()->month)->sum('fees');
    }

    public static function getYearlyIncome()
    {
        return self::whereYear('created_at', Carbon::now()->year)->sum('fees');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($patient) {
            $hospitalIncome = HospitalIncome::firstOrCreate([]);
            $hospitalIncome->total_income += $patient->fees;
            $hospitalIncome->save();
        });
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

}
