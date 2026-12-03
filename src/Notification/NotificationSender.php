<?php

namespace App\Notification;

use App\Entity\User;
use App\Notification\Factory\SlackNotificationFactory;
use App\Notification\Factory\SmsNotificationFactory;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\NotifierInterface;
use Symfony\Component\Notifier\Recipient\Recipient;

class NotificationSender
{
    public function __construct(
        private readonly NotifierInterface $notifier,
        #[AutowireLocator('app.notification_factory', defaultIndexMethod: 'getName')]
        private readonly ContainerInterface $factories,
        // ['slack' => new SlackNotificationFactory(), ...]
    ) {}

    public function send(string $message, User $user): void
    {
        $recipient = new Recipient($user->getEmail());
        $notification = $this->factories
            ->get($user->getNotificationPreference())
            ->createNotification($message);

        $this->notifier->send($notification, $recipient);
    }
}
