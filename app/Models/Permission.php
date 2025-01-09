<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use HasFactory, Uuid, SoftDeletes;
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'guid';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    protected $fillable = [
        
        'name',
        'sidebar_menu_id',
        'parent_id',
        'level_sidebar',
        'order_number',
        'has_page',
        'is_label',
        'url_path',
        'slug',
        'code',
        'icon',
        'has_create',
        'has_read',
        'has_update',
        'has_delete',
        'has_custom1',
        'has_custom2',
        'has_custom3',
        'has_custom4',
        'has_custom5',
        'created_by',
        'updated_by'
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        // 'status' => StatusEnum::class
    ];

    public function parent()
    {
        return $this->belongsTo(Permission::class, 'parent_id', 'sidebar_menu_id');
    }

    public function sub_menu()
    {
        return $this->hasMany(Permission::class, 'parent_id', 'sidebar_menu_id');
    }

    public function permission_access()
    {
        return $this->hasMany(Permission::class, 'guid', 'guid')
                    ->select('guid', 'is_create', 'is_read');
    }
}
