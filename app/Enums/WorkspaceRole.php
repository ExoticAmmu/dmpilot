<?php

declare(strict_types=1);

namespace App\Enums;

enum WorkspaceRole: string
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Agent = 'agent';
    case Viewer = 'viewer';

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::Owner->value => 'Owner',
            self::Manager->value => 'Manager',
            self::Agent->value => 'Agent',
            self::Viewer->value => 'Viewer',
        ];
    }
}
