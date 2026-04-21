<?php

namespace App\Support;

class Permissions
{
    public const VIEW_ADMIN_DASHBOARD = 'view admin dashboard';

    public const MANAGE_POSTS = 'manage posts';

    public const PUBLISH_POSTS = 'publish posts';

    public const MANAGE_WEBSITE = 'manage website';

    public const VIEW_MESSAGES = 'view messages';

    public const VIEW_ACTIVITY_LOGS = 'view activity logs';

    public const MANAGE_USERS = 'manage users';

    public static function all(): array
    {
        return [
            self::VIEW_ADMIN_DASHBOARD,
            self::MANAGE_POSTS,
            self::PUBLISH_POSTS,
            self::MANAGE_WEBSITE,
            self::VIEW_MESSAGES,
            self::VIEW_ACTIVITY_LOGS,
            self::MANAGE_USERS,
        ];
    }
}
