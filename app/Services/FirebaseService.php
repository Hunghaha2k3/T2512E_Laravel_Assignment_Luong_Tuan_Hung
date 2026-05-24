<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Exception;

class FirebaseService
{
    protected $messaging;

    public function __construct()
    {
        try {
            $factory = (new Factory)
                ->withServiceAccount(base_path('bank-account-a548c-firebase-adminsdk-fbsvc-a31f6c535e.json'));
            
            // Fixed: Directly create the messaging service from the factory
            $this->messaging = $factory->createMessaging();
        } catch (Exception $e) {
            \Log::error('Firebase initialization error: ' . $e->getMessage());
        }
    }

    /**
     * Send notification to a specific FCM token
     */
    public function sendToToken($token, $title, $body, $data = [])
    {
        if (!$this->messaging) {
            \Log::error('Firebase Messaging service is not initialized.');
            return false;
        }

        try {
            $notification = Notification::create($title, $body);
            
            $message = CloudMessage::withTarget('token', $token)
                ->withNotification($notification);
            
            if (!empty($data)) {
                $message = $message->withData($data);
            }

            return $this->messaging->send($message);
        } catch (Exception $e) {
            \Log::error('Firebase send notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification to multiple tokens
     */
    public function sendToMultipleTokens($tokens, $title, $body, $data = [])
    {
        if (!$this->messaging) {
            \Log::error('Firebase Messaging service is not initialized.');
            return false;
        }

        try {
            $notification = Notification::create($title, $body);
            
            $message = CloudMessage::new()
                ->withNotification($notification);
            
            if (!empty($data)) {
                $message = $message->withData($data);
            }

            return $this->messaging->sendMulticast($message, $tokens);
        } catch (Exception $e) {
            \Log::error('Firebase send multicast error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification to all subscribers (topic)
     */
    public function sendToTopic($topic, $title, $body, $data = [])
    {
        if (!$this->messaging) {
            \Log::error('Firebase Messaging service is not initialized.');
            return false;
        }

        try {
            $notification = Notification::create($title, $body);
            
            $message = CloudMessage::withTarget('topic', $topic)
                ->withNotification($notification);
            
            if (!empty($data)) {
                $message = $message->withData($data);
            }

            return $this->messaging->send($message);
        } catch (Exception $e) {
            \Log::error('Firebase send to topic error: ' . $e->getMessage());
            return false;
        }
    }
}
