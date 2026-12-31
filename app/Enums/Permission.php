<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Abilities that are not tied to one record. Each is registered as a Gate.
 * Superadmin passes everything through Gate::before().
 */
enum Permission: string
{
    case ViewNews = 'news.view';
    case WriteNews = 'news.write';
    case PublishNews = 'news.publish';
    case DeleteNews = 'news.delete';
    case UploadMedia = 'media.upload';
    case CreatePhotocards = 'photocards.create';
    case AddLiveUpdates = 'live-updates.create';
    case PinToHomepage = 'homepage.pin';
    case ManageHomepage = 'homepage.manage';
    case ManageCategories = 'categories.manage';
    case ManageEvents = 'events.manage';
    case ManageReporters = 'reporters.manage';
    case SendPush = 'push.send';
    case ViewAnalytics = 'analytics.view';
    case ManageAds = 'ads.manage';
    case ManageSettings = 'settings.manage';
    case ManageMenus = 'menus.manage';
    case AccessSystem = 'system.access';

    /**
     * Roles, besides Superadmin, that hold this permission.
     *
     * @return list<Role>
     */
    public function roles(): array
    {
        return match ($this) {
            self::ViewNews,
            self::WriteNews,
            self::PublishNews,
            self::UploadMedia,
            self::CreatePhotocards,
            self::AddLiveUpdates,
            self::PinToHomepage => [Role::Admin, Role::OnlineHead, Role::SubEditor],

            self::DeleteNews,
            self::ManageHomepage,
            self::ManageCategories,
            self::ManageEvents,
            self::ManageReporters,
            self::SendPush,
            self::ViewAnalytics => [Role::Admin, Role::OnlineHead],

            self::ManageAds,
            self::ManageSettings,
            self::ManageMenus => [Role::Admin],

            self::AccessSystem => [],
        };
    }
}
