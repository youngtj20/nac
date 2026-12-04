<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menus') || ! Schema::hasTable('menu_items')) {
            return;
        }

        if (DB::table('menus')->where('location', 'footer')->exists()) {
            return;
        }

        $now = now();
        $menuId = DB::table('menus')->insertGetId([
            'name' => 'Footer navigation',
            'location' => 'footer',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $insert = function (array $item, ?int $parentId = null) use ($menuId, $now): int {
            return DB::table('menu_items')->insertGetId([
                'menu_id' => $menuId,
                'parent_id' => $parentId,
                'label' => $item['label'],
                'mobile_label' => null,
                'url' => $item['url'] ?? null,
                'target' => '_self',
                'sort_order' => $item['sort_order'] ?? 0,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        };

        $columns = [
            ['label' => 'About NAC', 'children' => [
                ['label' => 'Overview', 'url' => '/about'],
                ['label' => 'Vision and mission', 'url' => '/about#vision'],
                ['label' => 'History', 'url' => '/about#history'],
                ['label' => 'Leadership', 'url' => '/about/leadership'],
                ['label' => 'Council members', 'url' => '/about#members'],
                ['label' => 'Governance', 'url' => '/governance'],
                ['label' => 'Our mandate', 'url' => '/mandate'],
            ]],
            ['label' => 'Programmes', 'children' => [
                ['label' => 'All programmes', 'url' => '/programmes'],
            ]],
            ['label' => 'Resources', 'children' => [
                ['label' => 'Publications', 'url' => '/resources/publications'],
                ['label' => 'Standards', 'url' => '/address-standards'],
                ['label' => 'Address formats', 'url' => '/address-standards#address-formats'],
                ['label' => 'Digital addressing', 'url' => '/digital-addressing'],
                ['label' => 'States and LGAs', 'url' => '/states'],
                ['label' => 'FAQs', 'url' => '/resources/faqs'],
                ['label' => 'Stakeholder engagement', 'url' => '/stakeholders'],
                ['label' => 'Capacity building', 'url' => '/capacity-building'],
            ]],
        ];

        foreach ($columns as $columnIndex => $column) {
            $parentId = $insert([
                'label' => $column['label'],
                'sort_order' => $columnIndex + 1,
            ]);

            foreach ($column['children'] as $index => $child) {
                $insert([
                    'label' => $child['label'],
                    'url' => $child['url'],
                    'sort_order' => $index + 1,
                ], $parentId);
            }
        }

        if (Schema::hasTable('programmes')) {
            $programmeColumn = DB::table('menu_items')
                ->where('menu_id', $menuId)
                ->where('label', 'Programmes')
                ->whereNull('parent_id')
                ->first();

            if ($programmeColumn) {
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
                    ], $programmeColumn->id);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menus')) {
            $menu = DB::table('menus')->where('location', 'footer')->first();

            if ($menu) {
                DB::table('menu_items')->where('menu_id', $menu->id)->delete();
                DB::table('menus')->where('id', $menu->id)->delete();
            }
        }
    }
};
