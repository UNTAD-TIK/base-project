<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $dates = ['deleted_at'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all roles without active filter.
     */
    public function getAllRoles()
    {
        return $this->getRelationValue('roles');
    }

    /**
     * Override getRolesAttribute to return only active role if set.
     */
    public function getRolesAttribute()
    {
        $activeRoleId = session('active_role_id');
        if ($activeRoleId) {
            $activeRole = $this->getRelationValue('roles')->where('id', $activeRoleId)->first();
            if ($activeRole) {
                return collect([$activeRole]);
            }
        }
        return $this->getRelationValue('roles');
    }

    /**
     * Override getAllPermissions to return only permissions from active role if set.
     */
    public function getAllPermissions()
    {
        $activeRoleId = session('active_role_id');
        if ($activeRoleId) {
            $activeRole = $this->roles->where('id', $activeRoleId)->first();
            if ($activeRole) {
                return $activeRole->permissions;
            }
        }
        return parent::getAllPermissions();
    }
}
