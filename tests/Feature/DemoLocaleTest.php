<?php

namespace Tests\Feature;

use App\Livewire\Demos\Tailwind4;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DemoLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_changes_update_the_nested_table_in_both_directions(): void
    {
        User::factory()->create();

        Livewire::test(Tailwind4::class)
            ->assertSee('Reorder')
            ->set('chosenLocale', 'fr')
            ->assertSee('Réordonner')
            ->assertSee('Filtres')
            ->set('chosenLocale', 'en')
            ->assertSee('Reorder')
            ->assertDontSee('Réordonner');
    }

    public function test_switching_to_arabic_and_then_an_unsupported_locale_restores_english(): void
    {
        User::factory()->create();

        Livewire::test(Tailwind4::class)
            ->assertSeeHtml("<option value='ar'>Arabic</option>")
            ->set('chosenLocale', 'ar')
            ->assertSet('chosenLocale', 'ar')
            ->assertSeeHtml('lang="ar" dir="rtl"')
            ->assertSee('إعادة الترتيب')
            ->assertSee('عوامل التصفية')
            ->set('chosenLocale', 'unsupported')
            ->assertSet('chosenLocale', 'en')
            ->assertSeeHtml('lang="en" dir="ltr"')
            ->assertSee('Reorder')
            ->assertDontSee('إعادة الترتيب');
    }

    public function test_bootstrap_demos_accept_arabic_in_the_url(): void
    {
        User::factory()->create();

        foreach (['bootstrap-4', 'bootstrap-5'] as $theme) {
            $this->get('/'.$theme.'?chosenLocale=ar')
                ->assertOk()
                ->assertSee("<option value='ar'>Arabic</option>", false)
                ->assertSee('إعادة الترتيب')
                ->assertSee('عوامل التصفية');
        }
    }
}
