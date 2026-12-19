<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomerReview;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    private const LOW_STOCK = 10;

    // A product with variants holds its stock on the variants; otherwise on itself.
    private const AVAILABLE = 'COALESCE((SELECT SUM(v.stock) FROM product_variants v WHERE v.product_id = products.id), products.stock)';

    public function __invoke(Request $request)
    {
        $user = $request->user();
        $products = $user->hasPermission('products.manage');
        $orders = $user->hasPermission('orders.manage');

        return Inertia::render('Dashboard', [
            'lowStockLimit' => self::LOW_STOCK,
            'inventory' => $products ? $this->inventory() : null,
            'stockAlerts' => $products ? $this->stockAlerts() : [],
            'categoryStock' => $products ? $this->categoryStock() : [],
            'topRated' => $products ? $this->topRated() : null,
            'topSelling' => $orders ? $this->topSelling() : null,
            'orderStats' => $orders ? [
                'total' => Order::count(),
                'today' => Order::whereDate('created_at', today())->count(),
                'byStatus' => Order::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status'),
            ] : null,
            'recentOrders' => $orders
                ? Order::withSum('items', 'quantity')->latest('id')->take(6)->get(['id', 'customer_name', 'status', 'created_at'])
                : [],
            'customers' => $user->hasPermission('users.manage') ? User::where('is_admin', false)->count() : null,
        ]);
    }

    private function inventory(): array
    {
        $active = fn () => Product::where('status', true);
        $total = $active()->count();
        $out = $active()->whereRaw(self::AVAILABLE.' <= 0')->count();
        $low = $active()->whereRaw(self::AVAILABLE.' > 0')->whereRaw(self::AVAILABLE.' <= '.self::LOW_STOCK)->count();

        return [
            'active' => $total,
            'hidden' => Product::where('status', false)->count(),
            'in' => $total - $out - $low,
            'low' => $low,
            'out' => $out,
            'units' => (int) $active()->sum(DB::raw(self::AVAILABLE)),
        ];
    }

    private function stockAlerts()
    {
        return Product::with('category:id,name')
            ->where('status', true)
            ->whereRaw(self::AVAILABLE.' <= '.self::LOW_STOCK)
            ->select(['id', 'name', 'category_id', 'featured_image_one'])
            ->selectRaw(self::AVAILABLE.' as available')
            ->orderBy('available')
            ->orderBy('name')
            ->take(8)
            ->get()
            ->map(fn (Product $product) => [...$this->card($product), 'available' => (int) $product->available]);
    }

    private function categoryStock()
    {
        $stock = Product::where('status', true)
            ->selectRaw('category_id, COUNT(*) as products, SUM('.self::AVAILABLE.') as units')
            ->groupBy('category_id')
            ->orderByDesc('units')
            ->take(6)
            ->get();
        $names = Category::whereIn('id', $stock->pluck('category_id'))->pluck('name', 'id');

        return $stock->map(fn ($row) => [
            'id' => $row->category_id,
            'name' => $names[$row->category_id] ?? 'Uncategorised',
            'products' => (int) $row->products,
            'units' => (int) $row->units,
        ]);
    }

    // Ratings from published reviews; until there are any, the products marked "Top rated".
    private function topRated(): array
    {
        $ratings = CustomerReview::where('status', true)
            ->whereNotNull('product_id')
            ->selectRaw('product_id, AVG(star) as rating, COUNT(*) as reviews')
            ->groupBy('product_id')
            ->orderByDesc('rating')
            ->orderByDesc('reviews')
            ->take(5)
            ->get();

        if ($ratings->isEmpty()) {
            return [
                'source' => 'marked',
                'items' => Product::with('category:id,name')->where('status', true)->where('top_rated', true)
                    ->latest('updated_at')->take(5)->get(['id', 'name', 'category_id', 'featured_image_one'])
                    ->map(fn (Product $product) => $this->card($product)),
            ];
        }

        $products = Product::with('category:id,name')->findMany($ratings->pluck('product_id'))->keyBy('id');

        return [
            'source' => 'reviews',
            'items' => $ratings->filter(fn ($row) => $products->has($row->product_id))->map(fn ($row) => [
                ...$this->card($products[$row->product_id]),
                'rating' => round((float) $row->rating, 1),
                'reviews' => (int) $row->reviews,
            ])->values(),
        ];
    }

    private function topSelling()
    {
        $sales = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereNotNull('order_items.product_id')
            ->selectRaw('order_items.product_id, SUM(order_items.quantity) as sold')
            ->groupBy('order_items.product_id')
            ->orderByDesc('sold')
            ->take(5)
            ->get();
        $products = Product::with('category:id,name')->findMany($sales->pluck('product_id'))->keyBy('id');

        return $sales->filter(fn ($row) => $products->has($row->product_id))
            ->map(fn ($row) => [...$this->card($products[$row->product_id]), 'sold' => (int) $row->sold])
            ->values();
    }

    private function card(Product $product): array
    {
        $image = $product->featured_image_one;

        return [
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category?->name,
            'image' => $image && ! preg_match('#^(https?:)?/#', $image) ? '/'.$image : $image,
        ];
    }
}
