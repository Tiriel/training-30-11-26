<?php

namespace App\Loan;

final class LoanDurationPolicyFactory
{
    public function __construct(
        private readonly StandardLoanDurationPolicy $standard,
        private readonly PrivilegedLoanDurationPolicy $privileged,
    ) {
    }

    public function create(string $policy): LoanDurationPolicyInterface
    {
        return match ($policy) {
            'standard' => $this->standard,
            'privileged' => $this->privileged,
            default => throw new \InvalidArgumentException(\sprintf('Unknown loan policy "%s".', $policy)),
        };
    }
}
