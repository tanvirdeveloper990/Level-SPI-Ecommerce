<?php
namespace Database\Seeders;

use App\Models\{Category, Product};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Home page catalog: 10 products per home category with transparent PNG product images
 * (public/assets/mehmanmart/products/<key>.png). Replace a PNG with a real photo of the same name to update it.
 */
class MehmanMartHomeProductsSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/mehmanmart-home-products.json'), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($data) {
            $ordered = DB::table('order_items')->pluck('product_id')->filter()->all();
            foreach ($data as $slug => $items) {
                $category = Category::where('slug', $slug)->firstOrFail();
                $category->update(['image' => "/assets/mehmanmart/categories/{$slug}.png"]);
                $category->subcategories()->update(['image' => null]);
                $old = Product::where('category_id', $category->id)->where(fn ($q) => $q->whereNull('sku')->orWhere('sku', 'not like', 'MM-HOME-%'))->get();
                foreach ($old as $product) {
                    DB::table('product_images')->where('product_id', $product->id)->delete();
                    if (in_array($product->id, $ordered, true)) {
                        $product->update(['status' => false, 'featured_image_one' => null, 'featured_image_two' => null]);
                    } else {
                        $product->variants()->delete();
                        $product->delete();
                    }
                }
                foreach ($items as $i => [$key, $name, $sub, $regular, $sale, $description]) {
                    $subcategory = $category->subcategories()->where('slug', $sub)->first() ?? $category->subcategories()->first();
                    Product::updateOrCreate(['sku' => 'MM-HOME-'.strtoupper($key)], [
                        'name' => $name, 'slug' => 'mehman-'.Str::slug($name), 'category_id' => $category->id,
                        'subcategory_id' => $subcategory?->id, 'regular_price' => $regular, 'sale_price' => $sale,
                        'stock' => 30, 'unit' => 'pcs', 'status' => true, 'approval_status' => 'approved',
                        'new_arrival' => $i < 4, 'featured_image_one' => "/assets/mehmanmart/products/{$key}.png",
                        'featured_image_two' => null, 'description' => '<p>'.e($description).'</p>',
                    ]);
                }
            }
        });
    }
}
