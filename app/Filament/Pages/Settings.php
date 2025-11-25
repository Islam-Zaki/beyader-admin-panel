<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class Settings extends Page
{
    protected static ?string $navigationLabel = 'General Settings';

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected string $view = 'filament.pages.settings';


    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    TextInput::make('email')
                        ->label('Admin Email')
                        ->email()
                        ->required(),
                ])
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ]),
                ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $setting = $this->getRecord() ?? new Setting();
        $setting->fill($data);
        $setting->save();

        if ($setting->wasRecentlyCreated) {
            $this->form->record($setting)->saveRelationships();
        }

        Notification::make()
            ->success()
            ->title('Settings saved successfully')
            ->send();
    }

    public function getRecord(): ?Setting
    {
        return Setting::query()->first(); // assumes only one row
    }
}
