<?php

namespace App\Filament\Resources\Modules\Pages;

use App\Filament\Resources\Modules\ModuleResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Width; // 🌟 التصحيح: استخدام Width بدلاً من MaxWidth

class CreateModule extends CreateRecord
{
    protected static string $resource = ModuleResource::class;

    public function getMaxContentWidth(): Width | string | null
    {
        return Width::Full; // 🌟 استخدام Width::Full
    }
}