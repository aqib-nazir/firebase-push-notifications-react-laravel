<?php

namespace App\Services;

use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseNotificationService
{
    public function __construct(
        protected Messaging $messaging
    ) {
    }

    public function sendToToken(
        string $token,
        string $title,
        string $body,
        array $data = []
    ) {
        $message = CloudMessage::new()
            ->withToken($token)
            ->withNotification(
                Notification::create($title, $body)
            )
            ->withData($data);

        return $this->messaging->send($message);
    }

    public function sendToMany(
        array $tokens,
        string $title,
        string $body,
        array $data = []
    ) {
        $message = CloudMessage::new()
            ->withNotification(
                Notification::create($title, $body)
            )
            ->withData($data);

        return $this->messaging->sendMulticast(
            $message,
            $tokens
        );
    }
}