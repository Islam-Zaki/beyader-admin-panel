<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionsPlan;
use App\Models\Academic;
use App\Models\AcademicLevel;
use Filament\Resources\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\Action;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Form as SchemaForm; // Alias the Schema Form component
use Filament\Schemas\Components\Actions; // Alias the Actions component
use Filament\Schemas\Components\Utilities\Get; // Corrected import
use Filament\Schemas\Components\Utilities\Set; // Corrected import

class ManageSubscriptions extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string $resource = UserResource::class;

    protected string $view = 'filament.resources.users.pages.manage-subscriptions';

    public ?User $record = null;
    public string $type = 'app';

    public array $data = [];

    public function mount(?User $record, string $type): void
    {
        $this->record = $record;
        $this->type = $type;
        $this->data['user_name'] = $record->firstName . ' ' . $record->lastName;

        if ($this->type === 'app') {
            $this->data['academicId'] = 1; 
            $this->data['academicLevelId'] = 1;
            $this->data['planId'] = null; 
        }
        else { // academic
            $this->data['planId'] = 0;
            $this->data['academicId'] = null; 
            $this->data['academicLevelId'] = null; 
        }
        
        $this->form->fill($this->data);
    }

    // FIX 1: Use the signature confirmed by your working Settings page
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                // FIX 2: Define the form fields wrapped in the SchemaForm component
                SchemaForm::make([
                    TextInput::make('user_name')
                        ->label('User')
                        ->disabled()
                        ->dehydrated(false),

                    Select::make('planId')
                        ->label('Subscription Plan')
                        ->options(function ($livewire) {
                            $options = SubscriptionsPlan::where('id', '>', 0)->pluck('titleEn', 'id')->toArray();
                            if ($livewire->type === 'academic') {
                                $options[0] = 'Academic Subscription'; // Add the 0 option
                            }
                            return $options;
                        })
                        // Removed ->hidden(fn ($livewire) => $livewire->type === 'academic')
                        ->required(fn ($livewire) => $livewire->type === 'app')
                        ->disabled(fn ($livewire) => $livewire->type === 'academic')
                        ->default(fn ($livewire) => $livewire->type === 'academic' ? 0 : null),

                    Select::make('academicId')
                        ->label('Academic')
                        // Fetches all academics for the initial list
                        ->options(Academic::pluck('nameEn', 'id'))
                        
                        // --- Existing logic ---
                        ->hidden(fn ($livewire) => $livewire->type === 'app')
                        ->required(fn ($livewire) => $livewire->type === 'academic')
                        ->disabled(fn ($livewire) => $livewire->type === 'app')
                        ->default(fn ($livewire) => $livewire->type === 'app' ? 1 : null)
                        
                        // 1. Essential for making the field reactive
                        ->live()
                        // 2. Essential for clearing the dependent field when the parent changes
                        ->afterStateUpdated(fn (Set $set) => $set('academicLevelId', null)),


                    // Academic Level Filter (The Child)
                    Select::make('academicLevelId')
                        ->label('Academic Level')
                        ->options(function (Get $get) {
                            $academicId = $get('academicId');

                            // This is the core dependency logic
                            if (empty($academicId)) {
                                // Return an empty array if no academic is selected
                                return [];
                            }

                            // Return only the levels linked to the selected academicId
                            return AcademicLevel::where('academicId', $academicId)
                                ->pluck('nameEn', 'id');
                        })
                        
                        // --- Existing logic ---
                        ->hidden(fn ($livewire) => $livewire->type === 'app')
                        ->required(fn ($livewire) => $livewire->type === 'academic')
                        ->disabled(fn ($livewire) => $livewire->type === 'app'),
                        // Removed ->dependsOn('academicId'), // Indicate dependency

                    DateTimePicker::make('subscripDate')
                        ->label('Subscription Date')
                        ->default(now())
                        ->required(),

                    DateTimePicker::make('subscriptionEndDate')
                        ->label('Subscription End Date')
                        ->required(),

                    TextInput::make('payedValue')
                        ->label('Paid Value')
                        ->numeric()
                        ->default(0)
                        ->required(),

                    TextInput::make('paymentGateway')
                        ->label('Payment Gateway')
                        ->maxLength(255)
                        ->default('Manual'),

                    Toggle::make('paymentMethod')
                        ->label('Payment Method (True for Online)')
                        ->default(false),

                    TextInput::make('paymentRefrence')
                        ->label('Payment Reference')
                        ->maxLength(255),

                    Toggle::make('platform')
                        ->label('Platform (True for iOS)')
                        ->default(false),
                ])
                ->livewireSubmitHandler('createSubscription') // FIX 3: Add submit handler
                ->footer([
                    Actions::make([
                        Action::make('create')
                            ->label('Create Subscription')
                            ->submit('createSubscription')
                            ->color('primary'),
                    ]),
                ])
            ])
            ->statePath('data')
            ->model(Subscription::class);
    }
    
    // NOTE: Removed getFormActions() as the action is defined inside the SchemaForm component

    public function createSubscription(): void
    {
        try {
            // Logic is fine
            $data = $this->form->getState();

            $data['userId'] = $this->record->id;
            
            if ($this->type === 'app') {
                $data['academicId'] = 1;
                $data['academicLevelId'] = 1;
            } else {
                $data['planId'] = 0;
            }

            Subscription::create($data);

            Notification::make()
                ->title('Subscription created successfully')
                ->success()
                ->send();

            $this->form->fill();
            $this->dispatch('refreshTable');

        } catch (\Exception $e) {
            Notification::make()
                ->title('Error creating subscription')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->record->subscriptions()->getQuery())
            ->columns([
                TextColumn::make('id')->label('ID'),
                TextColumn::make('plan.titleEn')
                    ->label('Plan')
                    ->formatStateUsing(fn (string $state, Subscription $record): string => new HtmlString(
                        $record->planId === 0 ? 'Academic Subscription' : $state
                    )),
                TextColumn::make('academic.nameEn')
                    ->label('Academic'),
                TextColumn::make('academicLevel.nameEn')
                    ->label('Academic Level'),
                TextColumn::make('subscripDate')
                    ->label('Start Date')
                    ->dateTime(),
                TextColumn::make('subscriptionEndDate')
                    ->label('End Date')
                    ->dateTime(),
                TextColumn::make('payedValue')
                    ->label('Paid')
                    ->money('USD'),
                TextColumn::make('paymentGateway')
                    ->label('Gateway'),
                IconColumn::make('paymentMethod')
                    ->label('Online')
                    ->boolean(),
            ])
            ->actions([
                // Add actions like Edit/Delete if needed
            ]);
    }
}
