<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Application user model.
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => Role::class,
        ];
    }

    /**
     * Get the tasks that are assigned to this user.
     *
     * @return HasMany<Task>
     */
    public function tasks(): HasMany
    {
        // Task is in the same namespace (App\Models), no import needed.
        return $this->hasMany(Task::class);
    }

    /**
     * Determine whether the user has the manager role.
     *
     * @return bool
     */
    public function isManager(): bool
    {
        return $this->role === Role::Manager;
    }

    /**
     * Determine whether the user has the regular user role.
     *
     * @return bool
     */
    public function isUser(): bool
    {
        return $this->role === Role::User;
    }
}
