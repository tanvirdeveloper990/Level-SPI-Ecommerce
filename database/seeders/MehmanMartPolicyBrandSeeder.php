<?php
namespace Database\Seeders;
use App\Models\Policy;
use Illuminate\Database\Seeder;
class MehmanMartPolicyBrandSeeder extends Seeder
{
 public function run(): void {
  foreach(Policy::all() as $policy){
   $content=str_replace(['GreenBelt.com','GreenBelt Dot Com'], 'Mehman Mart', $policy->content ?? '');
   if($content!==$policy->content)$policy->update(['content'=>$content]);
  }
 }
}
