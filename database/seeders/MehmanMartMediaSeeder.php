<?php
namespace Database\Seeders;

use App\Models\{Banner, Category, Product};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MehmanMartMediaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $groups = json_decode(file_get_contents(__DIR__.'/mehmanmart-catalog.json'), true, 512, JSON_THROW_ON_ERROR);
            $categoryPhotos = ['kids-care', 'trimmer-others', 'traditional-cloth', 'honey'];
            foreach ($groups as $index => [$name, $subs]) {
                $category = Category::where('slug', Str::slug($name))->firstOrFail();
                $category->update(['image' => '/assets/mehmanmart/photos/'.$categoryPhotos[$index].'.webp']);
                foreach ($subs as [$label]) {
                    $image = '/assets/mehmanmart/photos/'.Str::slug($label).'.webp';
                    if (!is_file(public_path($image))) throw new \RuntimeException('Missing photograph: '.$image);
                    $category->subcategories()->where('slug', Str::slug($label))->update(['image' => $image]);
                    Product::where('sku', 'MM-DEMO-'.strtoupper(Str::slug($label)))->update([
                        'featured_image_one' => $image,
                        'description' => '<p>Sample catalog entry. Category-related reference photograph; product brand, packaging and specifications may vary. Confirm actual product details, price and stock before selling.</p>',
                    ]);
                }
            }
            $primary = Banner::whereIn('image', ['/assets/mehmanmart/banner.svg', '/assets/mehmanmart/banners/care.webp'])->orderBy('id')->first();
            if ($primary) $primary->update(['image' => '/assets/mehmanmart/banners/care.webp', 'serial' => 1]);
            else Banner::firstOrCreate(['image' => '/assets/mehmanmart/banners/care.webp'], ['serial' => 1]);
            foreach (['fashion' => 2, 'food' => 3] as $name => $serial) {
                Banner::updateOrCreate(['image' => '/assets/mehmanmart/banners/'.$name.'.webp'], ['serial' => $serial]);
            }
        });
    }
}
