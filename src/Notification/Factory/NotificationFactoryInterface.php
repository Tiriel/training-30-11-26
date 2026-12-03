<?php

namespace App\Notification\Factory;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\Recipient\RecipientInterface;

#[AutoconfigureTag('app.notification_factory')]
interface NotificationFactoryInterface
{
    public function createNotification(string $message): Notification;

    public static function getName(): string;
}
