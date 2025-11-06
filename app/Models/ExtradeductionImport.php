<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtradeductionImport extends Model
{
    use HasFactory;

    public function pensioner()
    {
        return $this->belongsTo('App\Models\PersonalInformation', "pensioner_id");
    }

    public function deduction()
    {
        return $this->belongsTo('App\Models\WorkgroupDeduction', "deduction_id");
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'workgroup_id',
        'deduction_id',
        'pensioner_id',
        'tracking_code',
        'file_number',
        'amount',
        'tenure',
        'imported',
        'comment',
        'config_type',
        'percentage',
    ];
}
