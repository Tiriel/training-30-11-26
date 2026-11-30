<?php

namespace App\Messenger\Middleware;

use Monolog\Attribute\WithMonologChannel;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Middleware\MiddlewareInterface;
use Symfony\Component\Messenger\Middleware\StackInterface;
use Symfony\Component\Messenger\Stamp\ReceivedStamp;

#[WithMonologChannel('audit')]
final class AuditMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly Security $security,
        private readonly LoggerInterface $logger,
    ) {}

    public function handle(Envelope $envelope, StackInterface $stack): Envelope
    {
        if (null === $envelope->last(ReceivedStamp::class)) {
            $this->logger->info('Message dispatched', [
                'message' => $envelope->getMessage()::class,
                'user' => $this->security->getUser()?->getUserIdentifier() ?? 'anonymous',
            ]);
        }

        return $stack->next()->handle($envelope, $stack);
    }
}
