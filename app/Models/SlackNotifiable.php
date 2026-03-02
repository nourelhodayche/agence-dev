<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

class SlackNotifiable
{
    use Notifiable;

    public function routeNotificationForSlack()
    {
        return config('services.slack.notifications.bot_user_oauth_token');
    }
} 