<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Placeholder items that must no longer appear. They can remain where the earlier
     * content migration ran against a cached configuration.
     *
     * @var array<string, list<string>>
     */
    private const PLACEHOLDER_TITLES = [
        'stay' => ['A retreat for two', 'Space for your family', 'Your stay, your way'],
        'experiences' => ['Birdwatching', 'Photography', 'Culture & heritage', 'Village & nature experiences'],
    ];

    /**
     * @var array<string, string>
     */
    private const PLACEHOLDER_INTROS = [
        'stay' => 'Slow mornings. Quiet evenings. A thoughtful base for your Wilpattu escape. Speak with our team to find the right accommodation for your dates.',
        'experiences' => 'Make room for the quieter discoveries. Tell us what you love and we will help you explore the possibilities around your stay.',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('page_content_items', function (Blueprint $table) {
            $table->string('category', 40)->nullable()->after('image');
        });

        // Read the file directly so a cached configuration cannot supply old content.
        $pages = (require config_path('content.php'))['pages'];

        foreach (self::PLACEHOLDER_TITLES as $slug => $titles) {
            $this->replacePlaceholders($slug, $titles, $pages[$slug]);
        }

        $this->categorizeExperiences($pages['experiences']['items']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('page_content_items', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    /**
     * @param  list<string>  $placeholderTitles
     * @param  array{intro: string, items: list<array{title: string, meta: string, text: string, image: int, category?: string}>}  $content
     */
    private function replacePlaceholders(string $slug, array $placeholderTitles, array $content): void
    {
        $page = DB::table('page_contents')->where('slug', $slug)->first();

        if ($page === null || $this->titles($page->id) !== $placeholderTitles) {
            return;
        }

        DB::table('page_content_items')->where('page_content_id', $page->id)->delete();

        foreach ($content['items'] as $position => $item) {
            $this->insertItem($page->id, $item, $position);
        }

        if ($page->intro === self::PLACEHOLDER_INTROS[$slug]) {
            DB::table('page_contents')->where('id', $page->id)->update(['intro' => $content['intro'], 'updated_at' => now()]);
        }
    }

    /**
     * Group existing experiences, adding Photography only when the list is otherwise unedited.
     *
     * @param  list<array{title: string, meta: string, text: string, image: int, category: string}>  $items
     */
    private function categorizeExperiences(array $items): void
    {
        $pageId = DB::table('page_contents')->where('slug', 'experiences')->value('id');

        if ($pageId === null) {
            return;
        }

        $currentTitles = $this->titles($pageId);
        $missingTitles = array_values(array_diff(array_column($items, 'title'), $currentTitles));
        $isUnedited = $missingTitles === ['Photography'] && count($currentTitles) === count($items) - 1;

        foreach ($items as $position => $item) {
            if ($isUnedited && $item['title'] === 'Photography') {
                $this->insertItem($pageId, $item, $position);

                continue;
            }

            DB::table('page_content_items')
                ->where('page_content_id', $pageId)
                ->where('title', $item['title'])
                ->update(['category' => $item['category'], ...($isUnedited ? ['position' => $position] : [])]);
        }

        DB::table('page_content_items')
            ->where('page_content_id', $pageId)
            ->whereNull('category')
            ->update(['category' => 'dolphin-beach']);
    }

    /**
     * @return list<string>
     */
    private function titles(int $pageId): array
    {
        return DB::table('page_content_items')
            ->where('page_content_id', $pageId)
            ->orderBy('position')
            ->orderBy('id')
            ->pluck('title')
            ->all();
    }

    /**
     * @param  array{title: string, meta: string, text: string, image: int, category?: string}  $item
     */
    private function insertItem(int $pageId, array $item, int $position): void
    {
        DB::table('page_content_items')->insert([
            'page_content_id' => $pageId,
            'title' => $item['title'],
            'meta' => $item['meta'],
            'text' => $item['text'],
            'image' => $item['image'],
            'category' => $item['category'] ?? null,
            'position' => $position,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
