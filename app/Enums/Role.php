<?php

declare(strict_types=1);

namespace App\Enums;

enum Role: string
{
    case Superadmin = 'superadmin';
    case Admin = 'admin';
    case OnlineHead = 'online_head';
    case SubEditor = 'sub_editor';

    public function label(): string
    {
        return (string) __('roles.'.$this->value);
    }

    /**
     * Roles that a user holding this role may give to other accounts.
     *
     * @return list<self>
     */
    public function assignableRoles(): array
    {
        return match ($this) {
            self::Superadmin => self::cases(),
            self::Admin => [self::Admin, self::OnlineHead, self::SubEditor],
            self::OnlineHead => [self::SubEditor],
            self::SubEditor => [],
        };
    }
}
