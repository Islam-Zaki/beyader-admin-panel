<?php

namespace App\Filament\Resources\CourseLessons\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourseLessonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('courseId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('titleEn')
                    ->placeholder('-'),
                TextEntry::make('titleAr')
                    ->placeholder('-'),
                TextEntry::make('videoId')
                    ->placeholder('-'),
                TextEntry::make('soundId')
                    ->placeholder('-'),
                TextEntry::make('file')
                    ->placeholder('-'),
                TextEntry::make('minutes')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('parent')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('subscriptionLevel')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('viewsCount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('videoAndroidLink')
                    ->placeholder('-'),
                TextEntry::make('videoIosLink')
                    ->placeholder('-'),
                TextEntry::make('coverImage')
                    ->placeholder('-'),
                TextEntry::make('soundFile')
                    ->placeholder('-'),
                TextEntry::make('videoFile')
                    ->placeholder('-'),
            ]);
    }
}
