<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditTrails extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'audits';

    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function event()
    {
        if ($this->event == "created") {
            return "New Record Creation";
        } else if ($this->event == "updated") {
            return "Record Update";
        } else if ($this->event == "deleted") {
            return "Record Deletion";
        } else if ($this->event == "restored") {
            return "Record Restoration";
        } else {
            return "Record Retrieval";
        }
    }
}
