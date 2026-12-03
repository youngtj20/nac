<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->unique();
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->string('label');
            $table->string('mobile_label')->nullable();
            $table->string('url')->nullable();
            $table->string('target', 10)->default('_self');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['menu_id', 'parent_id', 'sort_order']);
        });

        $now = now();
        $menuId = DB::table('menus')->insertGetId([
            'name' => 'Primary navigation',
            'location' => 'primary',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $insert = function (array $item, ?int $parentId = null) use ($menuId, $now): int {
            return DB::table('menu_items')->insertGetId([
                'menu_id' => $menuId,
                'parent_id' => $parentId,
                'label' => $item['label'],
                'mobile_label' => $item['mobile_label'] ?? null,
                'url' => $item['url'] ?? null,
                'target' => $item['target'] ?? '_self',
                'sort_order' => $item['sort_order'] ?? 0,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        };

        $items = [
            ['label' => 'About', 'mobile_label' => 'About the Council', 'url' => null, 'children' => [
                ['label' => 'Overview of the Council', 'url' => '/about'],
                ['label' => 'Vision and mission', 'url' => '/about#vision'],
                ['label' => 'History and background', 'url' => '/about#history'],
                ['label' => 'Leadership', 'url' => '/about/leadership'],
                ['label' => 'Council members', 'url' => '/about#members'],
                ['label' => 'Secretariat', 'url' => '/about#secretariat'],
                ['label' => 'Governance structure', 'url' => '/governance'],
            ]],
            ['label' => 'Mandate', 'mobile_label' => 'Our Mandate', 'url' => null, 'children' => [
                ['label' => 'Functions of the Council', 'url' => '/mandate'],
                ['label' => 'Policy framework', 'url' => '/mandate#policy'],
                ['label' => 'Legal and institutional framework', 'url' => '/mandate#legal'],
            ]],
            ['label' => 'Programmes', 'url' => null, 'children' => [
                ['label' => 'All programmes', 'url' => '/programmes'],
            ]],
            ['label' => 'Addressing', 'mobile_label' => 'National Addressing System', 'url' => null, 'children' => [
                ['label' => 'Understanding the system', 'url' => '/national-addressing-system'],
                ['label' => 'Addressing standards', 'url' => '/address-standards'],
                ['label' => 'Street naming', 'url' => '/address-standards#street-naming'],
                ['label' => 'Property numbering', 'url' => '/address-standards#property-numbering'],
                ['label' => 'Postcodes', 'url' => '/address-standards#postcodes'],
                ['label' => 'GIS and digital addressing', 'url' => '/digital-addressing'],
                ['label' => 'National Addressing Database', 'url' => '/digital-addressing#database'],
            ]],
            ['label' => 'States & LGAs', 'url' => null, 'children' => [
                ['label' => 'National coverage', 'url' => '/states'],
                ['label' => 'State addressing committees', 'url' => '/states#committees'],
                ['label' => 'Local government implementation', 'url' => '/states#lga'],
                ['label' => 'Implementation progress', 'url' => '/states#progress'],
            ]],
            ['label' => 'Resources', 'url' => null, 'children' => [
                ['label' => 'Publications library', 'url' => '/resources/publications'],
                ['label' => 'Standards and guidelines', 'url' => '/address-standards'],
                ['label' => 'Reports', 'url' => '/resources/publications?category=Reports'],
                ['label' => 'Frequently asked questions', 'url' => '/resources/faqs'],
                ['label' => 'Address verification', 'url' => '/address-lookup'],
                ['label' => 'Learning materials', 'url' => '/capacity-building'],
            ]],
            ['label' => 'News', 'mobile_label' => 'News & Media', 'url' => null, 'children' => [
                ['label' => 'Latest news', 'url' => '/news'],
                ['label' => 'State implementation updates', 'url' => '/news?category=state-implementation'],
                ['label' => 'Press releases', 'url' => '/news?category=press-releases'],
                ['label' => 'Events and conferences', 'url' => '/news?category=events'],
                ['label' => 'Speeches and statements', 'url' => '/news?category=speeches'],
                ['label' => 'Photo gallery', 'url' => '/media/gallery'],
            ]],
            ['label' => 'Contact', 'url' => '/contact'],
        ];

        foreach ($items as $index => $item) {
            $parentId = $insert([
                'label' => $item['label'],
                'mobile_label' => $item['mobile_label'] ?? null,
                'url' => $item['url'] ?? null,
                'sort_order' => $index + 1,
            ]);

            foreach ($item['children'] ?? [] as $childIndex => $child) {
                $insert([
                    'label' => $child['label'],
                    'url' => $child['url'],
                    'sort_order' => $childIndex + 1,
                ], $parentId);
            }
        }

        if (Schema::hasTable('programmes')) {
            $programmeParent = DB::table('menu_items')
                ->where('menu_id', $menuId)
                ->where('label', 'Programmes')
                ->whereNull('parent_id')
                ->first();

            if ($programmeParent) {
                $programmes = DB::table('programmes')
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->limit(6)
                    ->get(['title', 'slug']);

                foreach ($programmes as $index => $programme) {
                    $insert([
                        'label' => $programme->title,
                        'url' => '/programmes/'.$programme->slug,
                        'sort_order' => $index + 2,
                    ], $programmeParent->id);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
    }
};
