<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PaymentRecords extends Model implements Auditable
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

    public function beneficiary()
    {
        $pensioner = PersonalInformation::find($this->pensioner_id);
        if ($pensioner->category == "life pensioner") {
            return $pensioner->surname . ", " . $pensioner->first_name . " " . $pensioner->other_names;
        } else {
            $nok = NextofKin::where("pensioner_id", $this->pensioner_id)->first();
            return $nok->surname . ", " . $nok->first_name . " " . $nok->other_names;
        }
    }

    public function pensioner()
    {
        return $this->belongsTo('App\Models\PersonalInformation', 'pensioner_id');
    }
}
