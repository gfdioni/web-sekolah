<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\UniversityPartner;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UniversityPartnerPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UniversityPartner');
    }

    public function view(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('View:UniversityPartner');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UniversityPartner');
    }

    public function update(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('Update:UniversityPartner');
    }

    public function delete(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('Delete:UniversityPartner');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:UniversityPartner');
    }

    public function restore(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('Restore:UniversityPartner');
    }

    public function forceDelete(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('ForceDelete:UniversityPartner');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UniversityPartner');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UniversityPartner');
    }

    public function replicate(AuthUser $authUser, UniversityPartner $universityPartner): bool
    {
        return $authUser->can('Replicate:UniversityPartner');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UniversityPartner');
    }
}
