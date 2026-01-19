<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget;

class CustomAccountWidget extends AccountWidget
{
    protected function getAvatarUrl(): ?string
    {
        return auth()->user()?->getFilamentAvatarUrl();
    }
}
