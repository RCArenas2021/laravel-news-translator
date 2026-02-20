<?php

namespace App\Filament\Pages;

use App\Services\TranslationService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Artisan;

class ManageTranslations extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static ?string $navigationLabel = 'Gestión de Traducciones';

    protected static ?string $title = 'Gestor de Traducciones';

    protected static ?string $navigationGroup = 'Configuración';

    protected static string $view = 'filament.pages.manage-translations';

    public ?array $data = [];

    public string $selectedFile = 'messages';

    public function mount(): void
    {
        $this->loadTranslations();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clearCache')
                ->label('Limpiar Caché')
                ->color('warning')
                ->icon('heroicon-m-trash')
                ->action(function () {
                    Artisan::call('view:clear');
                    Artisan::call('cache:clear');
                    
                    Notification::make()
                        ->title('Caché limpiada correctamente')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function loadTranslations(): void
    {
        $service = new TranslationService();
        $locales = ['es', 'en', 'pt'];
        $translations = [];

        foreach ($locales as $locale) {
            $all = $service->getTranslations($locale);
            $translations[$locale] = $all[$this->selectedFile] ?? [];
        }

        // Unificar todas las llaves de todos los idiomas para el archivo seleccionado
        $keys = array_unique(array_merge(
            array_keys($translations['es']),
            array_keys($translations['en']),
            array_keys($translations['pt'])
        ));

        $formData = [];
        foreach ($keys as $key) {
            $formData[$key] = [
                'es' => $translations['es'][$key] ?? '',
                'en' => $translations['en'][$key] ?? '',
                'pt' => $translations['pt'][$key] ?? '',
            ];
        }

        $this->form->fill(['translations' => $formData]);
    }

    public function form(Form $form): Form
    {
        $service = new TranslationService();
        // Obtener archivos disponibles en lang/es (como base)
        $files = array_keys($service->getTranslations('es'));
        $fileOptions = array_combine($files, $files);

        return $form
            ->schema([
                Select::make('selectedFile')
                    ->label('Archivo de Traducción')
                    ->options($fileOptions)
                    ->selectablePlaceholder(false)
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadTranslations()),

                Tabs::make('Traducciones Por Idioma')
                    ->tabs([
                        Tabs\Tab::make('Español')
                            ->icon('heroicon-m-language')
                            ->schema(fn ($get) => $this->generateLanguageSchema('es', $get('translations'))),
                        Tabs\Tab::make('Inglés')
                            ->icon('heroicon-m-language')
                            ->schema(fn ($get) => $this->generateLanguageSchema('en', $get('translations'))),
                        Tabs\Tab::make('Portugués')
                            ->icon('heroicon-m-language')
                            ->schema(fn ($get) => $this->generateLanguageSchema('pt', $get('translations'))),
                    ])
            ])
            ->statePath('data');
    }

    protected function generateLanguageSchema(string $locale, ?array $translations): array
    {
        if (!$translations) return [];

        $schema = [];
        foreach (array_keys($translations) as $key) {
            $schema[] = TextInput::make("translations.{$key}.{$locale}")
                ->label($key)
                ->placeholder("Traducción para {$key}");
        }

        return $schema;
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $service = new TranslationService();
        $locales = ['es', 'en', 'pt'];

        foreach ($locales as $locale) {
            $localeData = [];
            foreach ($data['translations'] as $key => $values) {
                if (!empty($values[$locale])) {
                    $localeData[$key] = $values[$locale];
                }
            }
            $service->saveTranslations($locale, $this->data['selectedFile'], $localeData);
        }

        Notification::make()
            ->title('Traducciones guardadas correctamente')
            ->success()
            ->send();
    }
}
