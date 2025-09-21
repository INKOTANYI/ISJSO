<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInformation extends Model
{
    use HasFactory;

    protected $table = 'user_informations';

    protected $fillable = [
        'user_id',
        'fname',
        'lname',
        'phone',
        'address',
        'gender',
        'date_of_birth',
        'province_id',
        'district_id',
        'sector_id',
        'department_id',
        'cv_path',
        'degree_path',
        'nida_or_passport_path',
        'graduation_date',
        'experience_years',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'graduation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
