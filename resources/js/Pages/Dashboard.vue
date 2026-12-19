<script setup>
import { computed } from "vue";
import { Head, Link, usePage } from "@inertiajs/vue3";
import { AlertTriangle, ArrowRight, Boxes, Package, PackageX, Plus, ShoppingCart, Star, Users } from "@lucide/vue";
import AdminLayout from "../Components/AdminLayout.vue";

const props = defineProps({
    lowStockLimit: Number,
    inventory: Object,
    stockAlerts: Array,
    categoryStock: Array,
    topRated: Object,
    topSelling: Array,
    orderStats: Object,
    recentOrders: Array,
    customers: Number,
});
const page = usePage();
const today = new Intl.DateTimeFormat("en", { weekday: "long", day: "numeric", month: "long", year: "numeric" }).format(new Date());

const cards = computed(() => {
    const list = [];
    if (props.orderStats) {
        list.push({ label: "Total orders", value: props.orderStats.total, note: `${props.orderStats.today} placed today`, icon: ShoppingCart, tone: "blue", href: "/admin/orders" });
    }
    if (props.inventory) {
        list.push(
            { label: "Active products", value: props.inventory.active, note: `${props.inventory.hidden} hidden`, icon: Package, tone: "green", href: "/admin/products" },
            { label: "Units in stock", value: props.inventory.units, note: "Across active products", icon: Boxes, tone: "slate", href: "/admin/products" },
            { label: "Low stock", value: props.inventory.low, note: `${props.lowStockLimit} or fewer left`, icon: AlertTriangle, tone: "amber", href: "#stock-alerts" },
            { label: "Out of stock", value: props.inventory.out, note: "Cannot be ordered", icon: PackageX, tone: "red", href: "#stock-alerts" },
        );
    }
    if (props.customers !== null) {
        list.push({ label: "Customers", value: props.customers, note: "Registered accounts", icon: Users, tone: "violet", href: "/admin/customers" });
    }
    return list;
});

const stockBars = computed(() => {
    const stock = props.inventory;
    if (!stock) return [];
    return [
        { label: "In stock", count: stock.in, color: "#181818" },
        { label: "Low stock", count: stock.low, color: "#111111" },
        { label: "Out of stock", count: stock.out, color: "#737373" },
    ].map((bar) => ({ ...bar, share: stock.active ? (bar.count / stock.active) * 100 : 0 }));
});
const maxUnits = computed(() => Math.max(...props.categoryStock.map((row) => row.units), 1));

const statuses = [
    ["pending", "Pending", "#737373"],
    ["processing", "Processing", "#181818"],
    ["on_the_way", "On the way", "#111111"],
    ["on_hold", "On hold", "#a3a3a3"],
    ["courier", "Courier", "#525252"],
    ["completed", "Completed", "#171717"],
    ["cancelled", "Cancelled", "#111111"],
];
const statusRows = computed(() => statuses.map(([key, label, color]) => {
    const count = Number(props.orderStats?.byStatus?.[key] || 0);
    return { key, label, color, count, share: props.orderStats?.total ? (count / props.orderStats.total) * 100 : 0 };
}));
const statusLabel = (status) => statuses.find(([key]) => key === status)?.[1] || status;
</script>

<template>
    <Head title="Dashboard" />
    <AdminLayout title="Dashboard">
        <header class="dash-head">
            <div>
                <h1>Good to see you, {{ page.props.auth.user.name.split(" ")[0] }}</h1>
                <p>{{ today }}</p>
            </div>
            <div class="dash-actions">
                <Link v-if="orderStats" href="/admin/orders" class="dash-button">View orders</Link>
                <Link v-if="inventory" href="/admin/products/create" class="dash-button primary"><Plus :size="16" /> Add product</Link>
            </div>
        </header>

        <section class="kpis" aria-label="Store overview">
            <component :is="card.href.startsWith('#') ? 'a' : Link" v-for="card in cards" :key="card.label" :href="card.href" class="kpi" :class="card.tone">
                <span class="kpi-icon"><component :is="card.icon" :size="19" /></span>
                <span class="kpi-label">{{ card.label }}</span>
                <strong>{{ card.value }}</strong>
                <small>{{ card.note }}</small>
            </component>
        </section>

        <div v-if="inventory" class="dash-grid wide">
            <section id="stock-alerts" class="box">
                <div class="box-head">
                    <div><h2>Stock alerts</h2><p>Products that need restocking soon.</p></div>
                    <Link href="/admin/products" class="box-link">All products <ArrowRight :size="15" /></Link>
                </div>
                <ul v-if="stockAlerts.length" class="rows">
                    <li v-for="product in stockAlerts" :key="product.id">
                        <img v-if="product.image" :src="product.image" alt="" loading="lazy" />
                        <span v-else class="thumb"></span>
                        <div class="row-text"><Link :href="`/admin/products/${product.id}/edit`">{{ product.name }}</Link><small>{{ product.category }}</small></div>
                        <span class="pill" :class="product.available <= 0 ? 'red' : 'amber'">{{ product.available <= 0 ? "Out of stock" : `${product.available} left` }}</span>
                    </li>
                </ul>
                <p v-else class="empty">All active products have more than {{ lowStockLimit }} units.</p>
            </section>

            <section class="box">
                <div class="box-head"><div><h2>Inventory status</h2><p>{{ inventory.active }} active products</p></div></div>
                <div class="box-body">
                    <div class="stack-bar" role="img" :aria-label="stockBars.map((bar) => `${bar.label}: ${bar.count}`).join(', ')">
                        <i v-for="bar in stockBars" :key="bar.label" :style="{ width: bar.share + '%', background: bar.color }"></i>
                    </div>
                    <p v-for="bar in stockBars" :key="bar.label" class="legend"><i :style="{ background: bar.color }"></i>{{ bar.label }}<strong>{{ bar.count }}</strong></p>
                    <h3>Stock by category</h3>
                    <div v-for="row in categoryStock" :key="row.id" class="meter">
                        <div><span>{{ row.name }}</span><small>{{ row.units }} units · {{ row.products }} products</small></div>
                        <div class="track"><i :style="{ width: (row.units / maxUnits) * 100 + '%' }"></i></div>
                    </div>
                </div>
            </section>
        </div>

        <div class="dash-grid">
            <section v-if="topSelling" class="box">
                <div class="box-head"><div><h2>Top selling products</h2><p>By units ordered, cancelled orders excluded.</p></div></div>
                <ul v-if="topSelling.length" class="rows">
                    <li v-for="(product, index) in topSelling" :key="product.id">
                        <span class="rank">{{ index + 1 }}</span>
                        <img v-if="product.image" :src="product.image" alt="" loading="lazy" />
                        <span v-else class="thumb"></span>
                        <div class="row-text"><Link :href="`/admin/products/${product.id}/edit`">{{ product.name }}</Link><small>{{ product.category }}</small></div>
                        <span class="pill green">{{ product.sold }} sold</span>
                    </li>
                </ul>
                <p v-else class="empty">No sales yet. Best sellers appear after the first orders.</p>
            </section>

            <section v-if="topRated" class="box">
                <div class="box-head">
                    <div>
                        <h2>Top rated products</h2>
                        <p>{{ topRated.source === "reviews" ? "Average of published customer reviews." : "No product reviews yet. Showing active products you marked “Top rated”." }}</p>
                    </div>
                </div>
                <ul v-if="topRated.items.length" class="rows">
                    <li v-for="(product, index) in topRated.items" :key="product.id">
                        <span class="rank">{{ index + 1 }}</span>
                        <img v-if="product.image" :src="product.image" alt="" loading="lazy" />
                        <span v-else class="thumb"></span>
                        <div class="row-text"><Link :href="`/admin/products/${product.id}/edit`">{{ product.name }}</Link><small>{{ product.category }}</small></div>
                        <span class="pill amber"><Star :size="12" fill="currentColor" /> {{ product.rating ? `${product.rating} (${product.reviews})` : "Top rated" }}</span>
                    </li>
                </ul>
                <p v-else class="empty">Nothing to show yet. Turn on “Top rated” for an active product, or wait for customer reviews.</p>
            </section>
        </div>

        <div v-if="orderStats" class="dash-grid wide">
            <section class="box">
                <div class="box-head">
                    <div><h2>Recent orders</h2><p>The latest orders from your customers.</p></div>
                    <Link href="/admin/orders" class="box-link">All orders <ArrowRight :size="15" /></Link>
                </div>
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Date</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr v-for="order in recentOrders" :key="order.id">
                                <td><Link :href="`/admin/orders/${order.id}`" class="order-no">#{{ 10000 + order.id }}</Link></td>
                                <td>{{ order.customer_name }}</td>
                                <td>{{ order.items_sum_quantity || 0 }}</td>
                                <td>{{ new Date(order.created_at).toLocaleDateString() }}</td>
                                <td><span class="pill" :style="{ color: statusRows.find((row) => row.key === order.status)?.color }">{{ statusLabel(order.status) }}</span></td>
                            </tr>
                            <tr v-if="!recentOrders.length"><td colspan="5" class="empty">No orders yet.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="box">
                <div class="box-head"><div><h2>Order status</h2><p>{{ orderStats.total }} orders in total</p></div></div>
                <div class="box-body">
                    <Link v-for="row in statusRows" :key="row.key" :href="`/admin/orders?status=${row.key}`" class="meter">
                        <div><span>{{ row.label }}</span><small>{{ row.count }}</small></div>
                        <div class="track"><i :style="{ width: row.share + '%', background: row.color }"></i></div>
                    </Link>
                </div>
            </section>
        </div>
    </AdminLayout>
</template>

<style scoped>
.dash-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
.dash-head h1 { margin: 0; color: #171717; font-size: clamp(21px, 2vw, 27px); }
.dash-head p { margin: 4px 0 0; color: #181818; font-size: 13px; }
.dash-actions { display: flex; gap: 10px; }
.dash-button { display: inline-flex; align-items: center; gap: 6px; border: 1px solid #e5e5e5; border-radius: 10px; background: #fff; padding: 9px 15px; color: #111111; font-size: 13px; font-weight: 600; }
.dash-button.primary { border-color: #181818; background: #181818; color: #fff; }

.kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: 14px; margin-bottom: 18px; }
.kpi { display: grid; gap: 4px; min-width: 0; border: 1px solid #e5e5e5; border-radius: 14px; background: #fff; padding: 16px; color: #171717; transition: border-color .15s, box-shadow .15s; }
.kpi:hover { border-color: #e5e5e5; box-shadow: 0 8px 20px #1717170f; }
.kpi-icon { display: grid; width: 38px; height: 38px; place-items: center; margin-bottom: 6px; border-radius: 10px; background: var(--soft); color: var(--strong); }
.kpi-label { color: #181818; font-size: 12px; font-weight: 600; }
.kpi strong { font-size: 26px; font-variant-numeric: tabular-nums; }
.kpi small { color: #737373; font-size: 11px; }
.blue { --soft: #f4f4f4; --strong: #181818; }
.green { --soft: #f4f4f4; --strong: #181818; }
.slate { --soft: #f4f4f4; --strong: #181818; }
.amber { --soft: #f4f4f4; --strong: #181818; }
.red { --soft: #f4f4f4; --strong: #181818; }
.violet { --soft: #f4f4f4; --strong: #181818; }

.dash-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; align-items: start; margin-bottom: 18px; }
.dash-grid.wide { grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr); }
.box { min-width: 0; border: 1px solid #e5e5e5; border-radius: 16px; background: #fff; }
.box-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; border-bottom: 1px solid #f0e9ec; padding: 16px 20px; }
.box-head h2 { margin: 0; color: #171717; font-size: 16px; }
.box-head p { margin: 3px 0 0; color: #737373; font-size: 12px; }
.box-link { display: inline-flex; align-items: center; gap: 5px; color: #171717; font-size: 12px; font-weight: 700; white-space: nowrap; }
.box-body { padding: 16px 20px; }
.box-body h3 { margin: 20px 0 8px; color: #171717; font-size: 13px; }

.rows { margin: 0; padding: 4px 20px; list-style: none; }
.rows li { display: flex; align-items: center; gap: 12px; padding: 10px 0; }
.rows li + li { border-top: 1px solid #f3ecef; }
.rows img, .thumb { width: 42px; height: 42px; flex: 0 0 42px; border-radius: 9px; background: #f5f5f5; object-fit: cover; }
.rank { width: 16px; flex: 0 0 16px; color: #737373; font-size: 12px; font-weight: 700; }
.row-text { display: grid; min-width: 0; flex: 1; gap: 2px; }
.row-text a { overflow: hidden; color: #171717; font-size: 13px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
.row-text a:hover { color: #171717; text-decoration: underline; }
.row-text small { color: #737373; font-size: 11px; }
.pill { display: inline-flex; align-items: center; gap: 4px; border-radius: 999px; background: var(--soft, #f4f4f4); padding: 4px 10px; color: var(--strong, #111111); font-size: 11px; font-weight: 700; white-space: nowrap; }

.stack-bar { display: flex; height: 10px; overflow: hidden; margin-bottom: 12px; border-radius: 999px; background: #f0e8eb; }
.legend { display: flex; align-items: center; gap: 8px; margin: 7px 0; color: #181818; font-size: 12px; }
.legend i { width: 9px; height: 9px; border-radius: 50%; }
.legend strong { margin-left: auto; color: #171717; }
.meter { display: block; margin-bottom: 11px; color: inherit; }
.meter > div:first-child { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 5px; color: #171717; font-size: 12px; }
.meter small { color: #737373; font-size: 11px; }
.track { height: 6px; overflow: hidden; border-radius: 999px; background: #f0e8eb; }
.track i { display: block; height: 100%; border-radius: 999px; background: #181818; }

.table-scroll { overflow-x: auto; }
table { width: 100%; min-width: 520px; border-collapse: collapse; text-align: left; }
th { padding: 11px 20px; color: #181818; font-size: 11px; text-transform: uppercase; }
td { border-top: 1px solid #f3ecef; padding: 12px 20px; color: #171717; font-size: 12.5px; }
.order-no { color: #171717; font-weight: 700; }
.empty { margin: 0; padding: 30px 20px; color: #737373; font-size: 13px; text-align: center; }

@media (max-width: 1100px) { .dash-grid, .dash-grid.wide { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 600px) { .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } }
</style>
