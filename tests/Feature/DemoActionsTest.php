<?php

namespace Tests\Feature;

use App\Livewire\ArticleTable;
use App\Livewire\Demos\Tailwind4;
use App\Livewire\NewsTable;
use App\Livewire\UsersTable;
use App\Models\Article;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class DemoActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_downloads_only_selected_user_ids_and_clears_the_selection(): void
    {
        $users = User::factory(3)->create();

        Livewire::test(UsersTable::class)
            ->set('selected', [(string) $users[2]->id, (string) $users[0]->id])
            ->call('export')
            ->assertFileDownloaded('selected-users.csv', "user_id\n{$users[0]->id}\n{$users[2]->id}\n")
            ->assertSet('selected', []);
    }

    public function test_news_actions_and_ordering_update_existing_rows_only(): void
    {
        $user = User::factory()->create();
        $first = News::factory()->create(['user_id' => $user->id, 'sort_order' => 1, 'active' => true]);
        $second = News::factory()->create(['user_id' => $user->id, 'sort_order' => 2, 'active' => true]);
        $table = Livewire::test(NewsTable::class);

        $table->set('selected', [$second->id])->call('deactivate')->assertSet('selected', []);
        $this->assertFalse((bool) $second->refresh()->active);
        $this->assertTrue((bool) $first->refresh()->active);

        $table->set('selected', [$second->id])->call('activate')->assertSet('selected', []);
        $this->assertTrue((bool) $second->refresh()->active);
        $table->call('storeReorder', [
            ['id' => $second->id, 'sort_order' => 1],
            ['id' => $first->id, 'sort_order' => 2],
            ['id' => (string) Str::ulid(), 'sort_order' => 3],
        ]);

        $this->assertSame([$second->id, $first->id], News::orderBy('sort_order')->pluck('id')->all());
    }

    public function test_articles_reorder_independently_of_their_ids_and_publish_status(): void
    {
        $user = User::factory()->create();
        $first = Article::factory()->create(['user_id' => $user->id, 'sort_order' => 1, 'is_published' => true]);
        $second = Article::factory()->create(['user_id' => $user->id, 'sort_order' => 2, 'is_published' => true]);

        Livewire::test(ArticleTable::class)
            ->set('selected', [(string) $first->id])->call('unpublish')->assertSet('selected', [])
            ->call('storeReorder', [
                ['id' => $second->id, 'sort_order' => 1],
                ['id' => $first->id, 'sort_order' => 2],
            ]);

        $this->assertSame([$second->id, $first->id], Livewire::test(ArticleTable::class)->instance()->getRows()->pluck('id')->all());
        $this->assertFalse((bool) $first->refresh()->is_published);
        $this->assertTrue((bool) $second->refresh()->is_published);
    }

    public function test_unknown_demo_selections_restore_defaults(): void
    {
        User::factory()->create();

        Livewire::test(Tailwind4::class)
            ->set('selectedTable', 'missing-table')->assertSet('selectedTable', 'users-table')
            ->set('filterLayout', 'unknown')->assertSet('filterLayout', 'popover')
            ->set('chosenLocale', 'unknown')->assertSet('chosenLocale', 'en')
            ->assertSet('filterDemoKey', 'users-table-popover-tw4-en');

        $this->get('/tailwind?selected-table=missing-table')->assertOk()->assertSee('Reorder');
    }
}
