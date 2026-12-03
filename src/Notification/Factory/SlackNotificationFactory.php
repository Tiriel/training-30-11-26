<?php

namespace App\Notification\Factory;

use App\Notification\Factory\NotificationFactoryInterface;
use App\Notification\Notifications\SlackNotification;
use Symfony\Component\Notifier\Notification\Notification;

class SlackNotificationFactory implements NotificationFactoryInterface
{

    public function createNotification(string $message): Notification
    {
        return new SlackNotification($message);
    }

    public static function getName(): string
    {
        return 'slack';
    }
}
