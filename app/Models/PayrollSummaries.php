<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class PayrollSummaries extends Model implements Auditable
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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'gross_pay',
        'total_deductions',
        'net_pay',
    ];

    public function creator()
    {
        return $this->belongsTo('App\Models\User', "created_by");
    }

    public function reviewer()
    {
        return $this->belongsTo('App\Models\User', "inspected_by");
    }

    public function approver()
    {
        return $this->belongsTo('App\Models\User', "reviewed_by");
    }

    public function authorizer()
    {
        return $this->belongsTo('App\Models\User', "authorized_by");
    }

    public function inspRej()
    {
        $data = PayrollDisapprovals::orderBY("id", "desc")->where("payroll_id", $this->id)->where("user_role", "reviewer")->first();
        return $data;
    }

    public function revRej()
    {
        $data = PayrollDisapprovals::orderBY("id", "desc")->where("payroll_id", $this->id)->where("user_role", "approver")->first();
        return $data;
    }

    public function authRej()
    {
        $data = PayrollDisapprovals::orderBY("id", "desc")->where("payroll_id", $this->id)->where("user_role", "authorizer")->first();
        return $data;
    }
}
