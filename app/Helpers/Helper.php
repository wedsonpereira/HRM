<?php

namespace App\Helpers;

class Helper
{
    public static function menuData()
    {
        return [
            // Example menu items for login/dashboard
            ['id' => '#713', 'name' => 'Dashboard'],
            ['id' => '#857', 'name' => 'Employees'],
            ['id' => '#789', 'name' => 'Attendance'],
        ];
    }

    // Add other methods like getUnreadMessages() if used in controllers
    public static function getUnreadInboxMessagesForAUser($userId)
    {
        // Placeholder – implement based on your DB
        return 0;
    }
}
