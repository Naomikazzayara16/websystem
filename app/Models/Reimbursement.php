<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reimbursement extends Model // Ubah dari Reimburse ke Reimbursement
{
    use HasFactory, SoftDeletes, Uuid;

    protected $table = 'reimburse';
    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'title', 
        'code',
        'category_reimburse_id', 
        'total_amount', 
        'total_paid_amount',
        'status_reimburse_id',
        'approve_at',
        'approved_by_guid', 
        'paid_at',
        'paid_by_guid', 
        'created_by', 
        'updated_by'
    ];

    protected $casts = [
        'total_amount' => 'integer',
        'total_paid_amount' => 'integer',
        'approve_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    // Relationships
    public function categoryReimburse()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_reimburse_id', 'id');
    }

    public function statusReimburse()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_reimburse_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_guid', 'guid');
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by_guid', 'guid');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by', 'guid');
    }

    public function details()
    {
        return $this->hasMany(ReimburseDetail::class, 'reimburse_guid', 'guid');
    }

    // Generate unique code and cascade delete
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = static::generateUniqueCode();
            }
        });

        static::deleting(function ($model) {
            // Delete related details when reimbursement is deleted
            $model->details()->delete();
        });
    }

    public static function generateUniqueCode()
    {
        do {
            $code = 'RB' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        } while (static::where('code', $code)->exists());

        return $code;
    }
}