<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, Uuid, HasRoles, HasPermissions, SoftDeletes, CanResetPassword;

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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parent_guid',
        'role_guid',
        'office_guid',
        'department_guid',
        'division_guid',
        'position_guid',
        'fcm_token',
        'nik',
        'name',
        'birth_date',
        'birth_place',
        'religion',
        'gender',
        'npwp',
        'information',
        'bank_account',
        'account_number',
        'address',
        'address_type',
        'is_main_address',
        'village',
        'city',
        'postal_code',
        'marital_status',
        'email',
        'phone_number',
        'photo_url',
        'leave_entitlement',
        'start_contract',
        'end_contract',
        'status_employee',
        'type',
        'password',
        'status_user_id',
        'status_type_id',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }

    /**
     * ROLE OBJECT
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_guid');
    }

    /**
     * POSITION OBJECT
     */
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_guid');
    }

    /**
     * DEPARTMENT OBJECT
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_guid');
    }

    /**
     * DIVISION OBJECT
     */
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_guid');
    }
    /**
     * OFFICE OBJECT
     */
    public function office()
    {
        return $this->belongsTo(Office::class, 'office_guid');
    }

    /**
     * STATUS USER OBJECT
     */
    public function status_user()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_user_id');
    }

    /**
     * STATUS TYPE OBJECT
     */
    public function status_type()
    {
        return $this->belongsTo(ParameterDetail::class, 'status_type_id');
    }
}