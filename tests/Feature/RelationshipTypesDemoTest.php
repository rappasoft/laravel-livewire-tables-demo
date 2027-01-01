<?php

namespace Tests\Feature;

use App\Livewire\Demos\Tables\RelationshipTypesDemoTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RelationshipTypesDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_seed_shows_a_known_chain_on_the_first_page(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 103);
        $this->get('/relationship-types')
            ->assertOk()
            ->assertSeeLivewire(RelationshipTypesDemoTable::class)
            ->assertSeeInOrder(['Jamie Rivera', 'Morgan Rivera', 'Ada Rivera'])
            ->assertSee('parent.parent.name');

        $first = Livewire::test(RelationshipTypesDemoTable::class)->instance()->getRows()->first();
        $this->assertSame('Jamie Rivera', $first->name);
        $this->assertSame('Morgan Rivera', $first->getAttribute('parent.name'));
        $this->assertSame('Ada Rivera', $first->getAttribute('parent.parent.name'));
    }

    public function test_existing_chains_appear_before_incomplete_rows_without_reseeding_or_mutation(): void
    {
        User::factory(12)->create();
        $first = $this->createFamily('First', 'Iris North');
        $second = $this->createFamily('Second', 'Jules South');
        $before = User::orderBy('id')->get()->toArray();

        $table = Livewire::test(RelationshipTypesDemoTable::class)
            ->assertSeeInOrder(['First Child', 'First Parent', 'Iris North', 'Second Child', 'Second Parent', 'Jules South']);
        $rows = $table->instance()->getRows();
        $this->assertSame(18, $rows->total());
        $this->assertSame([$first->id, $second->id], $rows->take(2)->pluck('id')->all());
        $this->assertSame($before, User::orderBy('id')->get()->toArray());
    }

    public function test_grandparent_search_and_sort_use_the_second_join_independently(): void
    {
        $first = $this->createFamily('Alpha', 'Zinnia Gray');
        $second = $this->createFamily('Beta', 'Aster Stone');

        $table = Livewire::test(RelationshipTypesDemoTable::class)
            ->set('search', 'Zinnia Gray')
            ->assertSeeHtml("rowpk='{$first->id}'")
            ->assertDontSeeHtml("rowpk='{$second->id}'");
        $this->assertSame(3, $table->instance()->getRows()->total());

        $table->set('search', 'Child')
            ->call('sortBy', 'parent.parent.name')
            ->assertSeeInOrder(['Beta Child', 'Alpha Child']);
        $this->assertSame([$second->id, $first->id], $table->instance()->getRows()->pluck('id')->all());

        $table->call('sortBy', 'parent.parent.name')->assertSeeInOrder(['Alpha Child', 'Beta Child']);
        $this->assertSame([$first->id, $second->id], $table->instance()->getRows()->pluck('id')->all());

        $table->call('sortBy', 'parent.name')->assertSeeInOrder(['Alpha Child', 'Beta Child'])
            ->call('sortBy', 'parent.name')->assertSeeInOrder(['Beta Child', 'Alpha Child'])
            ->set('search', 'Alpha Parent')
            ->assertSeeHtml("rowpk='{$first->id}'")
            ->assertDontSeeHtml("rowpk='{$second->id}'");
    }

    public function test_incomplete_families_stay_visible_with_a_label_for_each_missing_relative(): void
    {
        $root = User::factory()->create(['name' => 'Only Root']);
        $child = User::factory()->create(['name' => 'Only Child', 'parent_id' => $root->id]);

        $table = Livewire::test(RelationshipTypesDemoTable::class)
            ->assertSeeInOrder(['Only Root', 'No parent', 'No grandparent', 'Only Child', 'Only Root', 'No grandparent'])
            ->call('sortBy', 'parent.parent.name');
        $rows = $table->instance()->getRows()->keyBy('id');
        $this->assertCount(2, $rows);
        $this->assertNull($rows[$root->id]->getAttribute('parent.name'));
        $this->assertSame('Only Root', $rows[$child->id]->getAttribute('parent.name'));
        $this->assertNull($rows[$child->id]->getAttribute('parent.parent.name'));
    }

    public function test_parent_names_are_rendered_as_text_even_when_they_contain_html(): void
    {
        $this->createFamily('<i>Test</i>', '<b>Grandparent</b>');

        Livewire::test(RelationshipTypesDemoTable::class)
            ->set('search', 'Child')
            ->assertSee('&lt;i&gt;Test&lt;/i&gt; Parent', false)
            ->assertSee('&lt;b&gt;Grandparent&lt;/b&gt;', false)
            ->assertDontSeeHtml('<i>Test</i> Parent')
            ->assertDontSeeHtml('<b>Grandparent</b>');
    }

    private function createFamily(string $family, string $grandparentName): User
    {
        $grandparent = User::factory()->create(['name' => $grandparentName]);
        $parent = User::factory()->create(['name' => $family.' Parent', 'parent_id' => $grandparent->id]);

        return User::factory()->create(['name' => $family.' Child', 'parent_id' => $parent->id]);
    }
}
