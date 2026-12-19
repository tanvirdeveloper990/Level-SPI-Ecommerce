<?php

namespace Database\Seeders;

use App\Models\{Banner, Product};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LevelSplExpansionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $base = '/assets/level-spl/';
            foreach (['sneakers', 'bags'] as $index => $slug) {
                Banner::firstOrCreate(['image' => $base.$slug.'.webp'], ['serial' => $index + 2]);
            }

            // Existing examples supply the category, unit and sample price.
            $groups = [
                [1, 'Kids', 'Sneakers', 7],
                [2, 'Ladies', 'Sneakers', 7],
                [3, 'Gents', 'Sneakers', 6],
                [5, '', 'Full Sleeve Shirt', 4],
                [9, 'Kids', 'Backpack', 7],
                [10, 'Men’s', 'Backpack', 7],
                [11, 'Ladies', 'Handbag', 6],
                [13, '', '', 4],
            ];
            $styles = ['Coast', 'Ember', 'Dune', 'Metro', 'Grove', 'Harbor', 'Canyon'];
            $accessories = ['Classic Sunglasses', 'Slim Wallet', 'Weekend Cap', 'Classic Wristwatch'];
            $serial = 17;
            for ($row = 0; $row < 7; $row++) {
                foreach ($groups as $group => [$source, $prefix, $type, $count]) {
                    if ($row >= $count) {
                        continue;
                    }
                    $accessory = $group === 7;
                    $template = Product::where('sku', sprintf('LS-%03d', $source + ($accessory ? $row : 0)))->firstOrFail();
                    $name = $accessory ? $accessories[$row] : trim("$prefix {$styles[$row]} $type");
                    if ($group === 6 && $row === 4) {
                        $name = "Ladies Grove Backpack";
                    }
                    $image = $base."collection-$group-$row.webp";
                    if (!is_file(public_path($image))) {
                        throw new \RuntimeException("Missing $image");
                    }
                    Product::firstOrCreate(['sku' => sprintf('LS-%03d', $serial++)], [
                        'name' => $name, 'slug' => Str::slug($name), 'category_id' => $template->category_id,
                        'subcategory_id' => $template->subcategory_id, 'regular_price' => $template->regular_price,
                        'unit' => $template->unit, 'description' => $template->description,
                        'featured_image_one' => $image, 'status' => true, 'stock' => 0,
                    ]);
                }
            }
        });
    }
}

