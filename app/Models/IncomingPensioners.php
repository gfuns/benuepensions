<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomingPensioners extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'workgroup_id',
        'bippiis_number',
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
    ];
}
