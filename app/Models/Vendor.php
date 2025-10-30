<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes, Uuid;

    protected $table = 'vendors';

    protected $primaryKey = 'guid';

    protected $fillable = [
        'vendor_name',
        'contact',
        'address',
        'status',
        'created_by',
        'updated_by',
    ];
}
