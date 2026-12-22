<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RequestType;
use Illuminate\Auth\Access\HandlesAuthorization;

class RequestTypePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RequestType');
    }

    public function view(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('View:RequestType');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RequestType');
    }

    public function update(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('Update:RequestType');
    }

    public function delete(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('Delete:RequestType');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RequestType');
    }

    public function restore(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('Restore:RequestType');
    }

    public function forceDelete(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('ForceDelete:RequestType');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RequestType');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RequestType');
    }

    public function replicate(AuthUser $authUser, RequestType $requestType): bool
    {
        return $authUser->can('Replicate:RequestType');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RequestType');
    }

}