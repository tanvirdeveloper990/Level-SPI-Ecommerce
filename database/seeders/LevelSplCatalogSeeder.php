<?php

namespace Database\Seeders;

use App\Models\{Banner, Category, Product, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LevelSplCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $base = '/assets/level-spl/';
            $settings = SiteSetting::findOrFail(1);
            if ($settings->data['company_name'] !== 'Mehman Mart') {
                throw new \RuntimeException('Expected the original Mehman Mart catalog.');
            }
            $settings->update(['data' => array_replace($settings->data, [
                'company_name' => 'Level Spl', 'phone_one' => '01979358888',
                'phone_two' => null, 'email_one' => 'levelspl258@gmail.com', 'email_two' => null,
                'whatsapp' => '8801812541646', 'header_logo' => $base.'header.png',
                'footer_logo' => $base.'footer.png', 'favicon' => $base.'icon-192.png',
                'copyright' => 'Copyright © 2026 Level Spl. All rights reserved.',
                'header_location' => 'Sneakers, shirts, bags and accessories',
                'marquee' => 'Level Spl  •  Call 01979358888  •  WhatsApp 01812541646',
            ])]);
            foreach (DB::table('policies')->get() as $policy) {
                DB::table('policies')->where('id', $policy->id)->update(['content' => str_replace(
                    ['Mehman Mart', 'greenbeltbangladesh@gmail.com', '+8801347874121', '01347874121'],
                    ['Level Spl', 'levelspl258@gmail.com', '01979358888', '01979358888'], $policy->content
                )]);
            }

            Product::query()->delete();
            Category::query()->delete();
            Banner::query()->delete();
            Banner::create(['image' => $base.'hero.webp', 'serial' => 1]);

            $groups = [
                ['Sneakers', 3, ['Kids Sneakers' => 0, 'Ladies Sneakers' => 1, 'Gents Sneakers' => 2]],
                ['Shirts', 5, ['Full Sleeve Shirt' => 4]],
                ['Bags', 11, ['Kids Bags' => 8, 'Men’s Bags' => 9, 'Ladies Bags' => 10]],
                ['Accessories', 12, []],
            ];
            $items = [
                ['Kids Dino Sneakers', 1290], ['Ladies Blush Sneakers', 1890],
                ['Gents Charcoal Sneakers', 2290], ['Gents Court Sneakers', 2190],
                ['Sky Blue Full Sleeve Shirt', 1190], ['Navy Check Full Sleeve Shirt', 1290],
                ['Ivory Full Sleeve Shirt', 1390], ['Sage Full Sleeve Shirt', 1290],
                ['Kids Dino Backpack', 890], ['Men’s Black Laptop Backpack', 1890],
                ['Ladies Tan Handbag', 1690], ['Ladies Burgundy Shoulder Bag', 1490],
                ['Black Sunglasses', 590], ['Brown Bifold Wallet', 790],
                ['Navy Baseball Cap', 490], ['Silver Dial Watch', 1990],
            ];
            foreach ($groups as $index => [$name, $cover, $subs]) {
                $category = Category::create([
                    'name' => $name, 'slug' => Str::slug($name), 'serial' => $index + 1,
                    'image' => $base.$cover.'.webp', 'is_active' => true, 'is_popular' => true,
                    'show_on_home' => true, 'show_in_header' => true, 'show_on_sidebar' => true,
                ]);
                $sub = null;
                foreach (array_slice($items, $index * 4, 4, true) as $i => [$title, $price]) {
                    $label = array_search($i, $subs, true);
                    if ($label !== false) {
                        $sub = $category->subcategories()->create([
                            'name' => $label, 'slug' => Str::slug($label), 'serial' => $i % 4 + 1,
                            'image' => $base.$i.'.webp', 'is_active' => true,
                        ]);
                    }
                    $category->products()->create([
                        'name' => $title, 'slug' => Str::slug($title), 'sku' => sprintf('LS-%03d', $i + 1),
                        'subcategory_id' => $sub?->id, 'regular_price' => $price,
                        'featured_image_one' => $base.$i.'.webp', 'status' => true, 'stock' => 0,
                        'unit' => $index === 0 ? 'pair' : 'pcs',
                        'description' => '<p>Contact Level Spl on WhatsApp for availability and product details.</p>',
                    ]);
                }
            }
        });
    }
}
