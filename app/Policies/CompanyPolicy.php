<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CompanyPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Company $company): bool
    {
        return $company->hasUser($user->id);
    }

    public function manage(User $user, Company $company): bool
    {
        return $company->hasAdmin($user->id);
    }
}
