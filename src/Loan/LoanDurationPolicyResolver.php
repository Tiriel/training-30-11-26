<?php

namespace App\Loan;

use App\Entity\User;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Role\RoleHierarchyInterface;

final class LoanDurationPolicyResolver
{
    private const array TIERS = ['ROLE_ADMIN', 'ROLE_LIBRARIAN', 'ROLE_USER'];

    public function __construct(
        #[AutowireLocator(LoanDurationPolicyInterface::class)]
        private readonly ContainerInterface $policies,
        //private readonly AuthorizationCheckerInterface $checker,
        private readonly RoleHierarchyInterface $roleHierarchy,
    ) {
    }

    public function forMember(User $user): LoanDurationPolicyInterface
    {
        //foreach (self::TIERS as $tier){
        //    if ($this->checker->isGranted($tier)){
        //        return $this->policies->get($tier);
        //    }
        //}

        $roles = $this->roleHierarchy->getReachableRoleNames($user->getRoles());

        foreach (self::TIERS as $tier) {
            if (\in_array($tier, $roles, true)) {
                return $this->policies->get($tier);
            }
        }

        throw new \LogicException('Every member has ROLE_USER.');
    }
}
