<?php

namespace App\Controller\Api;

use App\Entity\User;
use App\Serialization\Registry\UserRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

final class MemberController extends AbstractController
{
    #[Route('/api/member/{member:id}/loans', name: 'app_api_member', methods: ['GET'])]
    public function __invoke(User $member): JsonResponse
    {
        return $this->json($member, context: [
            AbstractNormalizer::GROUPS => UserRegistry::MEMBER_LOAN,
            AbstractNormalizer::CIRCULAR_REFERENCE_HANDLER => static fn(User $user) => ['email' => $user->getEmail()],
        ]);
    }
}
