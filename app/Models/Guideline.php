<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Guideline extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'guid',
        'report_product_guid',
        'title',
        'content',
        'created_by',
    ];

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically create a UUID for new records
        static::creating(function ($model) {
            if (empty($model->guid)) {
                $model->guid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the product that owns the guideline.
     */
    public function reportProduct()
    {
        return $this->belongsTo(ReportProduct::class, 'report_product_guid', 'guid');
    }

    /**
     * Get the user who created the guideline.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }
}
