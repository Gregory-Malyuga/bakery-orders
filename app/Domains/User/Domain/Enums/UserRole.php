<?php

namespace Domains\User\Domain\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Baker = 'baker';
    case User = 'user';

    public function homeRoute(): string
    {
        return match ($this) {
            self::Admin => 'bakery.admin',
            self::Baker => 'bakery.baker',
            default => 'bakery.store',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Администратор',
            self::Manager => 'Менеджер',
            self::Baker => 'Старший пекарь',
            self::User => 'Пользователь',
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
