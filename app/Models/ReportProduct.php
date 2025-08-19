<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ReportProduct extends Model
{
    use HasFactory;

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
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'guid',
        'name',
        'category_id',
        'code',
        'status_id',
        'description',
        'deck_file_url  ',
        'top_price',
        'bottom_price',
        'version',
        'pic_guid',
        'created_by',
        'updated_by',
        'publish_date',
        'product_owner_guid',
        'team_member_guid',
        'view_count',
        'deal_count',
        'demo_url',
        'demo_username',
        'demo_password',
        'image_url',
        'video_url'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'publish_date' => 'date',
    ];

    /**
     * Get the deck file associated with the report product.
     */    

    public function guidelines(){
        return $this->hasMany(Guideline::class, 'report_product_guid', 'guid');
    }

    /**
     * Get the category for the report product.
     */
    public function category()
    {
        return $this->belongsTo(ParameterDetail::class, 'category_id');
    }

    /**
     * Get the status for the report product.
     */
    public function status()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_id');
    }

    /**
     * Get the user who is the Person In Charge.
     */
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_guid', 'guid');
    }

    public function product_owner(){
        return $this->belongsTo(User::class, 'product_owner_guid', 'guid');
    }

    /**
     * Get the user who created the record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }

    /**
     * Get the user who last updated the record.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'guid');
    }

    /**
     * Get the team member for the report product.
     */
    public function teamMembers()
    {
        return $this->belongsToMany(User::class, 'product_team_members', 'report_product_guid', 'user_guid', 'guid', 'guid');
    }
}
