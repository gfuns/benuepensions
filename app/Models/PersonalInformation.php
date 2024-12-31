<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalInformation extends Model
{
    use HasFactory;

    public function nok()
    {
        return $this->hasOne('App\Models\NextofKin', 'pensioner_id');
    }

    public function employment()
    {
        return $this->hasOne('App\Models\EmploymentInformation', 'pensioner_id');
    }

    public function pension()
    {
        return $this->hasOne('App\Models\PensionInformation', 'pensioner_id');
    }

    public function gratuity()
    {
        return $this->hasOne('App\Models\GratuityInformation', 'pensioner_id');
    }

    public function config()
    {
        return $this->hasOne('App\Models\PaymentConfig', 'pensioner_id');
    }

    public function workgroup()
    {
        return $this->belongsTo('App\Models\WorkGroup', 'workgroup_id');
    }

    public function payments()
    {
        return $this->hasMany('App\Models\PaymentRecords', 'pensioner_id');
    }

}
