<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use HasFactory, SoftDeletes, Uuid, HasUuids {
        Uuid::getKeyType insteadof \Illuminate\Database\Eloquent\Concerns\HasUuids;
        Uuid::getIncrementing insteadof \Illuminate\Database\Eloquent\Concerns\HasUuids;
    }
    /**
     * The primary key associated with the table.
     *
     * @var string
     */

    protected $primaryKey = "guid";

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'size',
        'extension',
        'source_name',
        'save_name',
        'url',
        'path',
        'references_guid',
        'created_by',
        'updated_by',
        'updated_at',
        'created_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        
        
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];


    public function folders() : BelongsToMany
    {
        return $this->belongsToMany(Folder::class, 'file_folder', 'file_id', 'folder_id');
    }

    public function getIdAttribute()
    {
        return $this->attributes[$this->getKeyName()];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'guid');
    }
}
