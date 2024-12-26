<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempPensioners extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'workgroup_id',
        'upload_session',
        'subhead_number',
        'file_number',
        'surname',
        'first_name',
        'other_names',
        'annual_pension',
        'monthly_pension',
        'gratuity',
        'bank',
        'account_number',
        'comment',
        'imported',
    ];
}
