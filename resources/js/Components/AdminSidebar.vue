<script>
// Kept outside the component so the menu keeps its scroll position between page visits.
let savedScroll = 0;
const OPEN_KEY = "admin-sidebar-open";
</script>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from "vue";
import UserAvatar from "./UserAvatar.vue";
import AdminSidebarNode from "./AdminSidebarNode.vue";
import { Link, usePage } from "@inertiajs/vue3";
import { LogOut, X } from "@lucide/vue";
import { useAdminMenu } from "./adminMenu";

const emit = defineEmits(["close"]);
const page = usePage();
const user = computed(() => page.props.auth.user);
const brand = computed(() => page.props.adminBrand || {});
const { sections, can, url, starts } = useAdminMenu(page);

function isActive(link) {
    if (link.children) return link.children.some(isActive);
    if (!link.href) return false;
    if (link.active) return link.active();
    if (link.href.includes("?")) return url.value.startsWith(link.href);
    return starts(link.href);
}

const visibleItems = (items) => items.filter((item) => can(item.permission)).map((item) => {
    if (!item.children) return item;
    const children = visibleItems(item.children);
    return children.length ? { ...item, children } : null;
}).filter(Boolean);
const visibleSections = computed(() => sections.value.map((section) => ({ ...section, items: visibleItems(section.items) })).filter((section) => section.items.length));

/* Open groups: the one holding the current page, plus any the user opened (remembered). */
const readOpen = () => {
    try {
        const value = JSON.parse(localStorage.getItem(OPEN_KEY) || "{}");
        return value && typeof value === "object" && !Array.isArray(value) ? value : {};
    } catch {
        return {};
    }
};
const opened = ref(readOpen());
const groupActive = (item) => item.children?.some(isActive);
const groupKey = item => item.key || item.href || item.label;
const isOpen = (item) => !!opened.value[groupKey(item)];
function groupPath(items, target, ancestors = []) {
    for (const item of items) {
        if (!item.children) continue;
        const chain = [...ancestors, groupKey(item)];
        if (groupKey(item) === target) return chain;
        const found = groupPath(item.children, target, chain);
        if (found) return found;
    }
    return null;
}
function persistOpen() {
    try { localStorage.setItem(OPEN_KEY, JSON.stringify(opened.value)); } catch {}
}
function toggleGroup(item) {
    const chain = groupPath(sections.value.flatMap(section => section.items), groupKey(item)) || [];
    if (isOpen(item)) chain.pop();
    opened.value = Object.fromEntries(chain.map(key => [key, true]));
    persistOpen();
}
function restoreGroups(items) {
    const group = items.find(item => item.children && groupActive(item)) || items.find(item => item.children && opened.value[groupKey(item)]);
    return group ? [groupKey(group), ...restoreGroups(group.children)] : [];
}
watch(() => page.url, () => {
    const chain = restoreGroups(sections.value.flatMap(section => section.items));
    opened.value = Object.fromEntries(chain.map(key => [key, true]));
    persistOpen();
}, { immediate: true });

const initials = computed(() => user.value.name.split(" ").filter(Boolean).map((part) => part[0]).slice(0, 2).join("").toUpperCase());
const nav = ref(null);
function saveScroll() {
    if (!nav.value) return;
    savedScroll = nav.value.scrollTop;
    try { sessionStorage.setItem('admin-sidebar-scroll', String(savedScroll)); } catch {}
}
onMounted(() => nextTick(() => {
    try { savedScroll = Number(sessionStorage.getItem('admin-sidebar-scroll')) || 0; } catch {}
    if (nav.value) nav.value.scrollTop = savedScroll;
}));
onBeforeUnmount(saveScroll);
</script>

<template>
    <div class="sb">
        <div class="sb-head">
            <Link href="/admin/dashboard" class="sb-brand">
                <img v-if="brand.header_logo || brand.favicon" :src="brand.header_logo || brand.favicon" :alt="brand.company_name || 'Store logo'" :class="{'sb-logo':brand.header_logo}" />
                <span v-else class="sb-brand-mark">{{ (brand.company_name || "S")[0] }}</span>
                <span><strong>{{ brand.company_name || "Store" }}</strong><small>Admin panel</small></span>
            </Link>
            <button type="button" class="sb-close" aria-label="Close menu" @click="emit('close')"><X :size="18" /></button>
        </div>

        <nav ref="nav" class="sb-nav" @scroll.passive="saveScroll" aria-label="Admin menu">
            <section v-for="section in visibleSections" :key="section.label" class="sb-section">
                <p class="sb-label">{{ section.label }}</p>
                <AdminSidebarNode v-for="item in section.items" :key="item.key || item.href" :item="item" :is-active="isActive" :group-active="groupActive" :is-open="isOpen" :toggle-group="toggleGroup" @close="emit('close')" />
            </section>
        </nav>

        <div class="sb-foot">
            <Link href="/admin/profile" class="sb-user">
                <UserAvatar :user="user" class="sb-avatar" />
                <span><strong>{{ user.name }}</strong><small>{{ user.is_super_admin ? "Store owner" : user.role?.name || "Administrator" }}</small></span>
            </Link>
            <Link href="/logout" method="post" as="button" class="sb-logout" title="Log out" aria-label="Log out"><LogOut :size="17" /></Link>
        </div>
    </div>
</template>

<style scoped>
.sb { display: flex; height: 100%; min-height: 0; flex-direction: column; color: #f5f5f5; }
.sb-head { display: flex; flex: 0 0 var(--admin-top-height); align-items: center; gap: 8px; margin: 0 -10px 14px; border-bottom: 1px solid var(--admin-top-line); background: var(--admin-top-bg); padding: 0 16px; }
.sb-brand { display: flex; min-width: 0; height: 100%; flex: 1; align-items: center; justify-content: center; gap: 11px; color: #111111; text-decoration: none; }
.sb-brand img, .sb-brand-mark { display: grid; width: 40px; height: 40px; flex: 0 0 40px; place-items: center; border-radius: 12px; background: #181818; object-fit: cover; color: #fff; font-weight: 800; }
.sb-brand img.sb-logo { width: 100%; max-width: 205px; height: 54px; flex: 0 1 auto; border-radius: 0; background: transparent; object-fit: contain; }
.sb-brand:has(.sb-logo) > span:last-child { display: none; }
.sb-brand > span:last-child { display: grid; min-width: 0; }
.sb-brand strong { overflow: hidden; font-size: 15px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
.sb-brand small { color: #181818; font-size: 11px; font-weight: 500; }
.sb-close { display: none; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 0; border-radius: 10px; background: #fff; color: #111111; cursor: pointer; }

.sb-nav { min-height: 0; flex: 1; overflow-y: auto; padding: 0 4px 12px; scrollbar-width: thin; scrollbar-color: #ffffff33 transparent; }
.sb-nav::-webkit-scrollbar { width: 6px; }
.sb-nav::-webkit-scrollbar-thumb { border-radius: 6px; background: #ffffff33; }
.sb-section + .sb-section { margin-top: 14px; }
.sb-label { margin: 0 0 6px; padding: 0 10px; color: #e4e4e4; font-size: 10.5px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }

.sb-foot { display: flex; align-items: center; gap: 8px; margin: 0 4px; padding-top: 12px; border-top: 1px solid #ffffff1f; }
.sb-user { display: flex; min-width: 0; flex: 1; align-items: center; gap: 10px; border-radius: 10px; padding: 6px; color: #fff; text-decoration: none; }
.sb-user:hover { background: #ffffff14; }
.sb-user > span:last-child { display: grid; min-width: 0; }
.sb-user strong { overflow: hidden; font-size: 13px; text-overflow: ellipsis; white-space: nowrap; }
.sb-user small { color: #e4e4e4; font-size: 11px; }
.sb-avatar { display: grid; width: 36px; height: 36px; flex: 0 0 36px; place-items: center; border-radius: 10px; background: #fff; color: #111111; font-size: 13px; font-weight: 700; }
.sb-logout { display: grid; width: 36px; height: 36px; place-items: center; border: 0; border-radius: 10px; background: #ffffff1a; color: #e4e4e4; cursor: pointer; }
.sb-logout:hover { background: #111111; color: #fff; }

@media (max-width: 999px) {
    .sb-close { display: grid; }
}
</style>
