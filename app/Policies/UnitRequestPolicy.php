<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\UnitRequest;
use Illuminate\Auth\Access\HandlesAuthorization;

class UnitRequestPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UnitRequest');
    }

    public function view(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('View:UnitRequest');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UnitRequest');
    }

    public function update(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('Update:UnitRequest');
    }

    public function delete(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('Delete:UnitRequest');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:UnitRequest');
    }

    public function restore(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('Restore:UnitRequest');
    }

    public function forceDelete(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('ForceDelete:UnitRequest');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UnitRequest');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UnitRequest');
    }

    public function replicate(AuthUser $authUser, UnitRequest $unitRequest): bool
    {
        return $authUser->can('Replicate:UnitRequest');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UnitRequest');
    }

}