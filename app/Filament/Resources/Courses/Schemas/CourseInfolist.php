<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('academicId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('academyLevelId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('categoryIds')
                    ->placeholder('-'),
                TextEntry::make('tags')
                    ->placeholder('-'),
                TextEntry::make('titleEn')
                    ->placeholder('-'),
                TextEntry::make('titleAr')
                    ->placeholder('-'),
                TextEntry::make('coverImage')
                    ->placeholder('-'),
                TextEntry::make('descriptionEn')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('descriptionAr')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('lessonsCount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('descriptionFile')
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
                TextEntry::make('creationDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('subTitleEn')
                    ->placeholder('-'),
                TextEntry::make('subTitleAr')
                    ->placeholder('-'),
                TextEntry::make('rate')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('totalRates')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
