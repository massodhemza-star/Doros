<?php

namespace App\Filament\Resources\Lessons\Pages; // تأكد من الـ namespace حسب مسارك

use App\Filament\Resources\Lessons\LessonResource; // وتأكد من استدعاء الـ Resource الصحيح
use Filament\Resources\Pages\ViewRecord;

class ViewLesson extends ViewRecord
{
    protected static string $resource = LessonResource::class;
}