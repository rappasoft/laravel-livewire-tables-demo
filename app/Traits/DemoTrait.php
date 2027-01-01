<?php

namespace App\Traits;

use Illuminate\Support\Facades\App;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

trait DemoTrait
{
    #[Locked]
    public string $originalTheme;

    #[Url(as: 'filter-layout', keep: true)]
    public string $filterLayout = 'popover';

    public string $filterDemoKey = '';

    #[Url(as: 'selected-table', keep: true)]
    public $selectedTable = 'users-table';

    #[Url(as: 'theme', keep: true)]
    public string $theme = 'tw4';

    #[Url(as: 'tableTheme', keep: true)]
    public string $tableTheme = 'tailwind';

    #[Url(as: 'chosenLocale', keep: true)]
    public string $chosenLocale = 'en';

    protected function prepareDemo(): void
    {
        // Query strings and Livewire updates must select an actual demo component.
        if (! in_array($this->selectedTable, ['article-table', 'news-table', 'pets-table', 'users-table'], true)) {
            $this->selectedTable = 'users-table';
        }

        if (! in_array($this->filterLayout, ['popover', 'slide-down'], true)) {
            $this->filterLayout = 'popover';
        }

        $this->theme = $this->originalTheme;
        $this->tableTheme = match ($this->originalTheme) {
            'bs4' => 'bootstrap-4',
            'bs5' => 'bootstrap-5',
            default => 'tailwind',
        };

        if (! in_array($this->chosenLocale, config('app.available_locales', []), true)) {
            $this->chosenLocale = 'en';
        }

        App::setLocale($this->chosenLocale);
        $this->filterDemoKey = implode('-', [$this->selectedTable, $this->filterLayout, $this->theme, $this->chosenLocale]);
    }
}
