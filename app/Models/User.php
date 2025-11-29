<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Task;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | ROLE CONSTANTS
    |--------------------------------------------------------------------------
    */
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_EXECUTIVES = 'EXECUTIVES';
    public const ROLE_HR = 'HR';
    public const ROLE_ACCOUNTING = 'ACCOUNTING';
    public const ROLE_PROJECT_MANAGER = 'PROJECT_MANAGER';
    public const ROLE_NORMAL_EMPLOYEE = 'NORMAL_EMPLOYEE';
    public const ROLE_VISITOR = 'VISITOR';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_EXECUTIVES,
        self::ROLE_HR,
        self::ROLE_ACCOUNTING,
        self::ROLE_PROJECT_MANAGER,
        self::ROLE_NORMAL_EMPLOYEE,
        self::ROLE_VISITOR,
    ];

    public const ROLE_LABELS = [
        self::ROLE_ADMIN => 'Admin',
        self::ROLE_EXECUTIVES => 'Executives',
        self::ROLE_HR => 'HR',
        self::ROLE_ACCOUNTING => 'Accounting',
        self::ROLE_PROJECT_MANAGER => 'Project Manager',
        self::ROLE_NORMAL_EMPLOYEE => 'Normal Employee',
        self::ROLE_VISITOR => 'Visitor',
    ];

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN FIELDS
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | ATTRIBUTE CASTS
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | TASK RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

        // Tasks na naka-assign sa user na ito (via pivot task_user)
    public function tasksAsAssignee()
    {
        return $this->belongsToMany(Task::class, 'task_user', 'user_id', 'task_id')
                    ->withTimestamps();
    }


    // Tasks na ikaw ang nag-assign
    public function tasksAssigned()
    {
        return $this->belongsToMany(Task::class, 'task_user')->withTimestamps();
    }

    // Tasks na naka-assign sa user na ito
    public function tasksReceived()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE HELPERS
    |--------------------------------------------------------------------------
    */
    public function isRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
