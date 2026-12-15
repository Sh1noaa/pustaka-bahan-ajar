<?php

namespace App\Policies;

use App\Models\Module;
use App\Models\User;

class ModulePolicy
{
    public function manage(User $user): bool
    {
        return $user->isAdmin();
    }

    public function accessSecret(User $user, Module $module): bool
    {
        return $user->isAdmin() || $user->hasPaidFor($module);
    }
}
