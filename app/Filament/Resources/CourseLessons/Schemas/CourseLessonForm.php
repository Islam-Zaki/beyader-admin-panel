<?php

namespace App\Filament\Resources\CourseLessons\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get; // Corrected import
use Filament\Schemas\Components\Utilities\Set; // Corrected import
use App\Models\Course; // Import Course model
use App\Models\CourseLesson; // Import CourseLesson model
use Filament\Forms\Components\Select; // Import Select
use App\Services\BunnyStorageService; // Import BunnyStorageService
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile; // Import TemporaryUploadedFile
use Illuminate\Database\Eloquent\Model; // Import Model for saveUploadedFileUsing closure

class CourseLessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Type Selection')
                    ->description('Choose whether this is a chapter title or a lesson.')
                    ->schema([
                        Toggle::make('is_title')
                            ->label('Is this a Chapter Title?')
                            ->helperText('Enable if this record represents a chapter title, disable for a lesson.')
                            ->live() // Make it live to trigger conditional fields
                            ->default(false)
                            ->dehydrated(false), // Do not save this to the database
                    ])
                    ->columnSpanFull(),

                Section::make('General Information')
                    ->description('Provide the basic details for the course lesson.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('courseId')
                                    ->label('Course')
                                    ->options(Course::whereNotNull('titleEn')->pluck('titleEn', 'id'))
                                    ->default(null)
                                    ->required()
                                    ->live(), // Make it live for parent field dependency

                                // Parent field logic
                                Select::make('parent')
                                    ->label('Parent Chapter/Title')
                                    ->options(function (Get $get) {
                                        $courseId = $get('courseId');
                                        if (!$courseId) {
                                            return [];
                                        }
                                        // Only show CourseLessons that are titles (parent = 0) for the selected course
                                        return CourseLesson::where('courseId', $courseId)
                                            ->where('parent', 0)
                                            ->whereNotNull('titleEn') // Added this line
                                            ->pluck('titleEn', 'id');
                                    })
                                    ->default(0)
                                    ->hidden(fn (Get $get) => $get('is_title')) // Hidden if it's a title
                                    ->required(fn (Get $get) => !$get('is_title')) // Required if it's a lesson
                                    // Removed ->dependsOn('courseId')
                                    ->dehydrateStateUsing(fn (string $state, Get $get) => $get('is_title') ? 0 : $state),
                                
                                Toggle::make('active')
                                    ->hidden(fn (Get $get) => $get('is_title')), // Hidden if it's a title
                                Toggle::make('subscriptionLevel')
                                    ->hidden(fn (Get $get) => $get('is_title')), // Hidden if it's a title
                            ]),
                        TextInput::make('displayOrder')->numeric()->default(10000), // Always visible
                    ]),

                Section::make('English Content')
                    ->description('Provide the English details for the course lesson.')
                    ->schema([
                        TextInput::make('titleEn')->label('Title')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the course lesson.')
                    ->schema([
                        TextInput::make('titleAr')->label('Title')->default(null),
                    ]),

                Section::make('Media')
                    ->description('Upload media files to Bunny Storage.')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('soundFile')
                                ->label('Sound File')
                                ->acceptedFileTypes(['audio/*'])
                                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file) {
                                    $bunny = new BunnyStorageService();
                                    $remotePath = 'course-lessons/sounds/' . $file->getClientOriginalName();
                                    $bunny->upload($file->getRealPath(), $remotePath);
                                    return $remotePath;
                                }),

                            FileUpload::make('videoFile')
                                ->label('Video File')
                                ->acceptedFileTypes(['video/*'])
                                ->saveUploadedFileUsing(function (TemporaryUploadedFile $file) {
                                    $bunny = new BunnyStorageService();
                                    $remotePath = 'course-lessons/videos/' . $file->getClientOriginalName();
                                    $bunny->upload($file->getRealPath(), $remotePath);
                                    return $remotePath;
                                }),
                        ]),
                    ])
                    ->hidden(fn (Get $get) => $get('is_title')),

                Section::make('Video Links')
                    ->description('Provide the video links for the course lesson.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('videoAndroidLink')->default(null),
                                TextInput::make('videoIosLink')->default(null),
                            ]),
                    ])
                    ->hidden(fn (Get $get) => $get('is_title')), // Hidden if it's a title

                Section::make('Details')
                    ->description('Provide additional details for the course lesson.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('minutes')->numeric()->default(null),
                                TextInput::make('viewsCount')->numeric()->default(0),
                            ]),
                    ])
                    ->hidden(fn (Get $get) => $get('is_title')), // Hidden if it's a title
            ]);
    }
}
