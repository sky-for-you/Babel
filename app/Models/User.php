<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'status',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    public function hasRole($roleName)
    {   
        return $this->role && $this->role->role_name === $roleName;
    }
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'user_id');
    }
    public function returnReceipts()
    {
        return $this->hasMany(ReturnReceipt::class, 'user_id');
    }
}
