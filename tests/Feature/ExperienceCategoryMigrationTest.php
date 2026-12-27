<?php

namespace Tests\Feature;

use App\Models\PageContent;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceCategoryMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_placeholder_cards_are_replaced_even_when_the_earlier_migration_missed_them(): void
    {
        $this->createPage('stay', ['A retreat for two', 'Space for your family', 'Your stay, your way']);
        $this->createPage('experiences', ['Birdwatching', 'Photography', 'Culture & heritage', 'Village & nature experiences']);

        $this->rerunMigration();

        $this->assertSame(['Standard Tent', 'Family Tent'], $this->titles('stay'));
        $this->assertSame(array_column(config('content.pages.experiences.items'), 'title'), $this->titles('experiences'));
        $this->assertSame(3, $this->experiences()->where('category', 'wilpattu')->count());
    }

    public function test_unedited_corporate_list_is_grouped_and_gains_photography(): void
    {
        $titles = array_column(config('content.pages.experiences.items'), 'title');
        $this->createPage('experiences', array_values(array_diff($titles, ['Photography'])));

        $this->rerunMigration();

        $this->assertSame($titles, $this->titles('experiences'));
        $this->assertSame(11, $this->experiences()->where('category', 'dolphin-beach')->count());
    }

    public function test_edited_list_keeps_its_items_and_order(): void
    {
        $this->createPage('experiences', ['Yoga', 'Campfire dinner', 'Cycling']);

        $this->rerunMigration();

        $this->assertSame(['Yoga', 'Campfire dinner', 'Cycling'], $this->titles('experiences'));
        $this->assertSame(['wilpattu', 'dolphin-beach', 'dolphin-beach'], $this->experiences()->pluck('category')->all());
    }

    private function rerunMigration(): void
    {
        $migration = require database_path('migrations/2026_12_27_115414_add_category_to_page_content_items_table.php');
        $migration->down();
        $migration->up();
    }

    /**
     * @param  list<string>  $titles
     */
    private function createPage(string $slug, array $titles): void
    {
        $page = PageContent::factory()->create(['slug' => $slug]);

        foreach ($titles as $position => $title) {
            $page->items()->create(['title' => $title, 'meta' => 'Activity', 'text' => 'Description.', 'image' => 13, 'position' => $position]);
        }
    }

    /**
     * @return list<string>
     */
    private function titles(string $slug): array
    {
        return PageContent::query()->where('slug', $slug)->firstOrFail()->items()->pluck('title')->all();
    }

    private function experiences(): HasMany
    {
        return PageContent::query()->where('slug', 'experiences')->firstOrFail()->items();
    }
}
