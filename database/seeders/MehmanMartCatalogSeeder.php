<?php
namespace Database\Seeders;

use App\Models\{Banner, Category, Product, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MehmanMartCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $groups = json_decode(file_get_contents(__DIR__.'/mehmanmart-catalog.json'), true, 512, JSON_THROW_ON_ERROR);
            // Keep existing catalog records and order history; show the requested navigation.
            Category::query()->update(['show_in_header' => false, 'show_on_home' => false, 'show_on_sidebar' => false, 'is_popular' => false]);
            foreach ($groups as $index => [$name, $subs]) {
                $category = Category::updateOrCreate(['slug' => Str::slug($name)], [
                    'name' => $name, 'serial' => $index + 1, 'image' => '/assets/mehmanmart/'.Str::slug($subs[0][0]).'.svg',
                    'card_color' => '#fff3f6', 'is_active' => true, 'is_popular' => true,
                    'show_in_header' => true, 'show_on_home' => true, 'show_on_sidebar' => true,
                ]);
                foreach ($subs as $position => [$label, $title, $regular, $sale]) {
                    $image = '/assets/mehmanmart/'.Str::slug($label).'.svg';
                    $sub = $category->subcategories()->updateOrCreate(['slug' => Str::slug($label)], [
                        'name' => $label, 'serial' => $position + 1, 'image' => $image, 'is_active' => true,
                    ]);
                    // Illustrative sample entries; repeat runs preserve edited prices and stock.
                    Product::firstOrCreate(['sku' => 'MM-DEMO-'.strtoupper(Str::slug($label))], [
                        'name' => $title, 'slug' => 'mehman-'.Str::slug($title), 'category_id' => $category->id,
                        'subcategory_id' => $sub->id, 'regular_price' => $regular, 'sale_price' => $sale,
                        'stock' => 20, 'unit' => 'pcs', 'status' => true, 'approval_status' => 'approved',
                        'new_arrival' => true, 'featured_image_one' => $image,
                        'description' => '<p>Sample catalog product with illustrative artwork. Replace with verified product photos, specifications, price and stock before selling.</p>',
                    ]);
                }
            }
            $store = SiteSetting::firstOrCreate(['id' => 1], ['data' => []]);
            $store->update(['data' => array_replace($store->data ?? [], [
                'company_name' => 'Mehman Mart', 'header_logo' => '/assets/mehmanmart/logo.png',
                'footer_logo' => '/assets/mehmanmart/logo.png', 'preview_showcase' => false,
                'marquee' => 'Right store & right price • Discover everyday essentials at Mehman Mart',
                'copyright' => 'Copyright © '.date('Y').' Mehman Mart. All rights reserved.',
            ])]);
            $banner = Banner::orderBy('serial')->first();
            if ($banner) $banner->update(['image' => '/assets/mehmanmart/banner.svg']);
            else Banner::create(['image' => '/assets/mehmanmart/banner.svg', 'serial' => 1]);
        });
        $this->call(MehmanMartMediaSeeder::class);
        $this->call(MehmanMartExpansionSeeder::class);
    }
}
