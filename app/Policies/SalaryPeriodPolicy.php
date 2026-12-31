<?php

namespace App\Policies;

use App\Models\SalaryPeriod;
use App\Models\User;

class SalaryPeriodPolicy
{
    public function view(User $user, SalaryPeriod $salaryPeriod): bool
    {
        return $salaryPeriod->user_id === $user->id;
    }

    public function update(User $user, SalaryPeriod $salaryPeriod): bool
    {
        return $this->view($user, $salaryPeriod);
    }

    public function delete(User $user, SalaryPeriod $salaryPeriod): bool
    {
        return $this->view($user, $salaryPeriod);
    }
}
