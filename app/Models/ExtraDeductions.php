<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class ExtraDeductions extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    /**
     * {@inheritdoc}
     */
    public function generateTags(): array
    {
        return [
            $this->workgroup_id,
        ];
    }

    public function pensioner()
    {
        return $this->belongsTo('App\Models\PersonalInformation', "pensioner_id");
    }

    public function deduction()
    {
        return $this->belongsTo('App\Models\WorkgroupDeduction', "deduction_id");
    }

    public function getAmount()
    {
        if ($this->config_type == "Fixed") {
            return $this->amount;
        } else {
            $pensioner = PersonalInformation::find($this->pensioner_id);
            if (isset($pensioner)) {
                $pension = PensionInformation::where('pensioner_id', $pensioner->id)
                    ->value('current_monthly_pension') ?? 0;
                $computedAmount = (double) (($this->percentage / 100) * $pension);
                return $computedAmount;

            }

            return 0;
        }
    }
}
