<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function organizationUsers(): HasMany
    {
        return $this->hasMany(OrganizationUser::class);
    }

    public function currentOrganization(): ?Organization
    {
        $orgId = session('current_organization_id');
        $membership = $this->organizationUsers()
            ->where('is_active', true)
            ->when($orgId, fn ($q) => $q->where('organization_id', $orgId))
            ->with('organization')
            ->first();

        return $membership?->organization;
    }

    public function currentRole(?int $organizationId = null): ?Role
    {
        $orgId = $organizationId ?? session('current_organization_id') ?? $this->currentOrganization()?->id;
        if (! $orgId) {
            return null;
        }

        return $this->organizationUsers()
            ->where('organization_id', $orgId)
            ->where('is_active', true)
            ->with('role.permissions')
            ->first()?->role;
    }

    public function hasPermission(string $permissionSlug, ?int $organizationId = null): bool
    {
        $role = $this->currentRole($organizationId);
        if (! $role) {
            return false;
        }

        if ($role->slug === 'owner') {
            return true;
        }

        return $role->permissions->contains('slug', $permissionSlug);
    }
}
