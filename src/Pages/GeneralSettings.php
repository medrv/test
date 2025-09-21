<?php

namespace Medarbi\GeneralSettings\Pages;


use Medarbi\GeneralSettings\Models\GeneralSetting;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Actions\Action;

use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;

use Medarbi\GeneralSettings\GeneralSettingsPlugin;



class GeneralSettings extends Page
{
    protected string $view = 'general-settings::filament.pages.general-settings';

    
    public static function getNavigationIcon(): ?string
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationIcon();
    }

    public static function getSlug(?Panel $panel = null): string
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationSlug();
    }

    public static function shouldRegisterNavigation(): bool
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getShouldRegisterNavigation();
    }

    public static function getNavigationSort(): ?int
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationSort();
    }


    public static function getNavigationGroup(): ?string
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationGroup();
    }

    public function getTitle(): string
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationTitle() ?? __('general-settings::default.title');
    }

    public static function getNavigationLabel(): string
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getNavigationLabel() ?? __('general-settings::default.title');
    }

    public static function canAccess(): bool
    {
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        return $plugin->getCanAccess();
    }



    protected function showTab(string $method): bool
    {
        /** @var GeneralSettingsPlugin $plugin */
        $plugin = Filament::getCurrentOrDefaultPanel()?->getPlugin('general-settings');

        if (method_exists($plugin, $method)) {
            return $plugin->{$method}();
        }

        return false;
    }



    

    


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
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Application')
                            ->icon(Heroicon::ComputerDesktop)
                            ->schema([
                                TextInput::make('site_name')
                                    ->required()
                                    ->maxLength(255),
                                RichEditor::make('site_description'),
                            ])
                            ->visible($this->showTab('getShowApplicationTab')),

                        Tab::make('Security')
                            ->icon(Heroicon::LockClosed)
                            ->schema([
                                // ...
                            ])
                            ->visible($this->showTab('getShowApplicationTab')),

                        Tab::make('Analytics')
                            ->icon(Heroicon::GlobeAlt)
                            ->schema([
                                // ...
                            ])
                            ->visible($this->showTab('getShowApplicationTab')),

                        Tab::make('Social networks')
                            ->icon(Heroicon::Heart)
                            ->schema([
                                // ...
                            ])
                            ->visible($this->showTab('getShowApplicationTab')),

                        Tab::make('Email')
                            ->icon(Heroicon::Envelope)
                            ->schema([
                                // ...
                            ])
                            ->visible($this->showTab('getShowApplicationTab')),

                    ])
                
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $record = $this->getRecord();
        
        if (! $record) {
            $record = new GeneralSetting();
            // $record->is_homepage = true;
        }
        
        $record->fill($data);
        $record->save();
        
        if ($record->wasRecentlyCreated) {
            $this->form->record($record)->saveRelationships();
        }

        Notification::make()
            ->success()
            ->title('Saved')
            ->send();
    }
    
    public function getRecord(): ?GeneralSetting
    {
        return GeneralSetting::query()
            ->first();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->action('save'),
        ];
    }




}
