<?php
namespace Database\Seeders;
use App\Models\{Category, Product, SiteSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class MehmanMartExpansionSeeder extends Seeder
{
 public function run(): void {
  DB::transaction(function(){
   $entries=[
    ['personal-care','feminine-hygiene','Everyday Hygiene Value Pack',650,549],
    ['personal-care','trimmer-others','Grooming Trimmer Care Set',2100,1790],
    ['personal-care','medical-health','Digital Thermometer Family Kit',850,749],
    ['fashion-life-style','traditional-cloth','Traditional Kurti Collection',2200,1890],
    ['fashion-life-style','ladies-under-garment','Comfort Innerwear Duo',1100,949],
    ['fashion-life-style','ladies-night-wear','Relaxed Nightwear Collection',1900,1590],
   ];
   foreach($entries as [$categorySlug,$subSlug,$name,$regular,$sale]){
    $category=Category::where('slug',$categorySlug)->firstOrFail();
    $sub=$category->subcategories()->where('slug',$subSlug)->firstOrFail();
    Product::firstOrCreate(['sku'=>'MM-DEMO-EXTRA-'.strtoupper($subSlug)],[
     'name'=>$name,'slug'=>\Illuminate\Support\Str::slug($name),'category_id'=>$category->id,'subcategory_id'=>$sub->id,
     'regular_price'=>$regular,'sale_price'=>$sale,'stock'=>20,'unit'=>'pcs','status'=>true,'approval_status'=>'approved','new_arrival'=>true,
     'featured_image_one'=>$sub->image,'description'=>'<p>Sample product entry with a category reference photograph. Verify actual packaging, contents, price and stock before selling.</p>',
    ]);
   }
   $settings=SiteSetting::findOrFail(1);$settings->update(['data'=>array_replace($settings->data,['favicon'=>'/assets/mehmanmart/favicon.png'])]);
  });
 }
}
