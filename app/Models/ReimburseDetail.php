<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReimburseDetail extends Model
{
    use HasFactory, SoftDeletes, Uuid;

    protected $table = 'reimburse_detail';
    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'reimburse_guid', 
        'description', 
        'type_reimburse_id', 
        'project', 
        'amount', 
        'reimbursed_amount',
        'status_reimburse_detail_id', 
        'reason',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'amount' => 'integer',
        'reimbursed_amount' => 'integer',
    ];

    // Relationships
    public function reimburse()
    {
        return $this->belongsTo(Reimbursement::class, 'reimburse_guid', 'guid');
    }

    public function typeReimburse()
    {
        return $this->belongsTo(ParameterDetail::class, 'type_reimburse_id', 'id');
    }

    public function statusReimburseDetail()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_reimburse_detail_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'guid');
    }
}