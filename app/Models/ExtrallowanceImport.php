<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtrallowanceImport extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'workgroup_id',
        'allowance_id',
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

    public function pensioner()
    {
        return $this->belongsTo('App\Models\PersonalInformation', "pensioner_id");
    }

    public function allowance()
    {
        return $this->belongsTo('App\Models\WorkgroupAllowance', "allowance_id");
    }

}
