<?php

namespace App\Notification\Factory;

use App\Notification\Notifications\SmsNotification;
use Symfony\Component\Notifier\Notification\Notification;
use Symfony\Component\Notifier\Recipient\RecipientInterface;

class SmsNotificationFactory implements NotificationFactoryInterface
{

    public function createNotification(string $message): Notification
    {
        return new SmsNotification($message);
    }

    public static function getName(): string
    {
        return 'sms';
    }
}
