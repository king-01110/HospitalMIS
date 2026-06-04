<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstname', 'lastname', 'email', 'p_address', 'department_id',
        'c_address', 'specification', 'phone', 'n_id', 'image', 'bio',
        'date_of_birth', 'blood_group', 'gender', 'status', 'document', 'role'
    ];

    public function salaries()
    {
        return $this->hasMany(StaffSalary::class);
    }

    public function Department(){
        return $this->belongsTo(Department::class);
    }


    public function getblood_groupAttribute($attribute)
    {
        return $this->blood_groupOptions()[$attribute];
    }

    public function blood_groupOptions()
    {
        return [
            1 => 'A+',
            2 => 'AB+',
            3 => 'O+',
            4 => 'AB-',
            5 => 'B+',
            6 => 'A-',
            7 => 'B-',
            8 => 'O-',
        ];
    }

}
