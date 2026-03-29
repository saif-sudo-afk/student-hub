<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Announcement;
use App\Models\AcademicEvent;
use App\Models\Course;
use App\Models\Material;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PROFESSOR = 'professor';
    public const ROLE_STUDENT = 'student';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'major',
        'study_year',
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
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_PROFESSOR => 'professor.dashboard',
            default => 'student.dashboard',
        };
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function coursesCreated()
    {
        return $this->hasMany(Course::class, 'created_by');
    }

    public function materialsUploaded()
    {
        return $this->hasMany(Material::class, 'uploaded_by');
    }

    public function academicEvents()
    {
        return $this->hasMany(AcademicEvent::class, 'created_by');
    }
}
