<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

// LAYOUT components MUST use the new Schemas namespace for your version
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

// INPUT components still use the Forms namespace
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.manage-settings';

    public static function getNavigationIcon(): string | \BackedEnum | null
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Administration';
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::firstOrCreate(['id' => 1]);
        $this->form->fill($settings->toArray());
    }

    // Using the correct Schema object injection that your environment requires
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Branding')
                    ->description('Manage your hotel logo and homepage slider images.')
                    ->schema([
                        FileUpload::make('logo')
                            ->image()
                            ->directory('branding'),
                        FileUpload::make('hero_slides')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('hero'),
                    ]),
                
                Section::make('Restaurant Menus')
                    ->description('Upload PDFs or Images of your menus.')
                    ->schema([
                        FileUpload::make('breakfast_menu')->directory('menus')->acceptedFileTypes(['application/pdf', 'image/*']),
                        FileUpload::make('lunch_menu')->directory('menus')->acceptedFileTypes(['application/pdf', 'image/*']),
                        FileUpload::make('dinner_menu')->directory('menus')->acceptedFileTypes(['application/pdf', 'image/*']),
                    ])->columns(3),
                
                Section::make('Contact Information')
                    ->description('This information will appear in the footer of the website.')
                    ->schema([
                        TextInput::make('hotel_email')->email(),
                        TextInput::make('hotel_phone'),
                        TextInput::make('address'),
                    ])->columns(2),
            ])
            ->statePath('data')
            ->model(Setting::class); // The magic key to permanently save files
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = Setting::firstOrCreate(['id' => 1]);
        $settings->update($data);

        Notification::make()
            ->title('Settings saved successfully!')
            ->success()
            ->send();
    }
}