// The admin menu, shared by the sidebar and the topbar menu search.
import { computed } from "vue";
import {
    BadgePercent, CreditCard, Images, LayoutDashboard, Package, PanelsTopLeft, Scale,
    Settings, Ship, ShieldCheck, ShoppingBag, Store, Truck, Users,
} from "@lucide/vue";

export function useAdminMenu(page) {
    const user = computed(() => page.props.auth.user);
    const alerts = computed(() => page.props.vendorAlerts || {});
    const can = (permission) => !permission || user.value.is_super_admin || user.value.role?.permissions?.some((p) => p.name === permission + ".manage");

    const url = computed(() => page.url);
    const path = computed(() => page.url.split("?")[0]);
    const starts = (prefix) => path.value === prefix || path.value.startsWith(prefix + "/");

    const orderStatuses = [
        ["Pending", "pending", "#737373"],
        ["Processing", "processing", "#181818"],
        ["On the way", "on_the_way", "#111111"],
        ["On hold", "on_hold", "#94a3b8"],
        ["Courier", "courier", "#525252"],
        ["Completed", "completed", "#171717"],
        ["Cancelled", "cancelled", "#111111"],
    ];

    // The whole menu in one place: sections → items → optional children.
    // Inside a group, things that must exist first come first (e.g. categories before products).
    const sections = computed(() => [
        {
            label: "Overview",
            items: [
                { label: "Dashboard", icon: LayoutDashboard, href: "/admin/dashboard", active: () => path.value === "/admin/dashboard" },
            ],
        },
        {
            label: "Catalog",
            items: [
                {
                    key: "catalog", label: "Product Management", icon: ShoppingBag,
                    children: [
                        { label: "Categories", href: "/admin/categories", permission: "categories" },
                        { label: "Brands", href: "/admin/brands", permission: "brands" },
                        { label: "Colors", href: "/admin/colors", permission: "colors" },
                        { label: "Sizes", href: "/admin/sizes", permission: "sizes" },
                        { label: "Add product", href: "/admin/products/create", permission: "products" },
                        { label: "All products", href: "/admin/products", permission: "products", active: () => starts("/admin/products") && path.value !== "/admin/products/create" && !url.value.includes("approval=") },
                    ],
                },
                { label: "Media Library", icon: Images, href: "/admin/media", permission: "media" },
            ],
        },
        {
            label: "Sales",
            items: [
                {
                    key: "orders", label: "Orders", icon: Package, permission: "orders",
                    children: [
                        { label: "All orders", href: "/admin/orders", active: () => path.value === "/admin/orders" && !url.value.includes("status=") },
                        ...orderStatuses.map(([label, status, color]) => ({ label, href: `/admin/orders?status=${status}`, dot: color })),
                        { label: "Incomplete orders", href: "/admin/orders/incomplete" },
                    ],
                },
                {
                    key: "customers", label: "Customers", icon: Users,
                    children: [
                        { label: "All customers", href: "/admin/customers", permission: "users" },
                        { label: "Customer reviews", href: "/admin/customer-reviews", permission: "reviews" },
                        { label: "Contact messages", href: "/admin/contacts", permission: "contacts" },
                    ],
                },
                {
                    key: "offers", label: "Offers & Discounts", icon: BadgePercent, permission: "discounts",
                    children: [
                        { label: "Coupons", href: "/admin/coupons" },
                        { label: "Gift cards", href: "/admin/gift-cards" },
                    ],
                },
            ],
        },
        {
            label: "Marketplace",
            items: page.props.vendorManagementEnabled ? [
                {
                    key: "vendors", label: "Vendors", icon: Store, permission: "vendors",
                    badge: (alerts.value.vendors || 0) + (alerts.value.products || 0) + (alerts.value.withdrawals || 0),
                    children: [
                        { label: "Add vendor", href: "/admin/vendors/create" },
                        { label: "All vendors", href: "/admin/vendors", badge: alerts.value.vendors, active: () => path.value === "/admin/vendors" || /^\/admin\/vendors\/\d+/.test(path.value) },
                        { label: "Products to approve", href: "/admin/products?approval=pending", badge: alerts.value.products },
                        { label: "Withdrawals", href: "/admin/vendor-withdrawals", badge: alerts.value.withdrawals },
                    ],
                },
            ] : [],
        },
        {
            label: "Website",
            items: [
                { label: "Banners", icon: PanelsTopLeft, href: "/admin/banners" },
                {
                    key: "pages", label: "Pages & Policies", icon: Scale, permission: "policies",
                    children: [
                        { label: "About Us", href: "/admin/policies/about-us" },
                        { label: "Delivery Policy", href: "/admin/policies/delivery-policy" },
                        { label: "Return Policy", href: "/admin/policies/return-policy" },
                        { label: "Refund Policy", href: "/admin/policies/refund-policy" },
                        { label: "Terms & Conditions", href: "/admin/policies/terms-and-conditions" },
                        { label: "Privacy Policy", href: "/admin/policies/privacy-policy" },
                    ],
                },
            ],
        },
        {
            label: "Settings",
            items: [
                { label: "Store Settings", icon: Settings, href: "/admin/settings" },
                { label: "Shipping", icon: Ship, href: "/admin/shipping", permission: "shipping" },
                { label: "Courier setup", icon: Truck, href: "/admin/courier" },
                { label: "Payments", icon: CreditCard, href: "/admin/payments" },
                {
                    key: "access", label: "Access control", icon: ShieldCheck,
                    children: [
                        { label: "Permissions", href: "/admin/management/permissions", permission: "permissions" },
                        { label: "Roles", href: "/admin/management/roles", permission: "roles" },
                    ],
                },
            ],
        },
    ]);

    return { sections, can, url, path, starts };
}
