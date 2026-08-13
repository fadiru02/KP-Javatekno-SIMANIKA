<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\AcceptTask;
use App\Models\Blog;
use App\Models\Task;
use App\Models\TaskSubmission;
use BezhanSalleh\FilamentShield\Traits\HasPanelShield;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasTenants
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasPanelShield;

    /*
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'approved_by',
        'approved_at',
        'is_active',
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
            'approved_at' => 'datetime',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->status === 'approved'
        && $this->is_active;
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function author()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function acceptedTasks()
    {
        return $this->hasMany(AcceptTask::class, 'accepted_by');
    }
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'author_id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'members', 'user_id', 'team_id');
    }

    public function getTenants(Panel $panel): Collection
    {
        return $this->teams;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->teams()->whereKey($tenant)->exists();
    }
    public function detailUser()
    {
        return $this->hasOne(DetailUser::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            // Gunakan ->detailTasks()->get() agar SELALU mengembalikan Collection (meskipun kosong)
            $user->detailUser()->get()->each(function (DetailUser $detailUser) {
                $detailUser->delete();
            });
        });
    }
}
