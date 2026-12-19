<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import { Link } from "@inertiajs/vue3";
import { ChevronLeft, ChevronRight } from "@lucide/vue";
import HomeProductCard from "./HomeProductCard.vue";

const props = defineProps({
    centered: Boolean,
    title: { type: String, required: true },
    products: { type: Array, default: () => [] },
    href: { type: String, required: true },
    linkLabel: { type: String, default: "View All" },
});

const visible = computed(() => props.products.slice(0, 10));
// Last word of the heading is red, as in the design.
const headingStart = computed(() => props.title.trim().split(" ").slice(0, -1).join(" "));
const headingEnd = computed(() => props.title.trim().split(" ").at(-1));

const slider = ref(null);
let timer;

function cardStep() {
    const card = slider.value?.firstElementChild;
    if (!card) return 0;
    return card.offsetWidth + (parseInt(getComputedStyle(slider.value).columnGap) || 12);
}

function next() {
    const el = slider.value;
    if (!el) return;
    if (el.scrollLeft + el.clientWidth >= el.scrollWidth - 2) el.scrollTo({ left: 0, behavior: "smooth" });
    else el.scrollBy({ left: cardStep(), behavior: "smooth" });
}

function prev() {
    slider.value?.scrollBy({ left: -cardStep(), behavior: "smooth" });
}

function stop() {
    window.clearInterval(timer);
}

function start() {
    stop();
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    timer = window.setInterval(() => { if (!document.hidden) next(); }, 3000);
}

function manual(move) {
    move();
    start();
}

onMounted(start);
onBeforeUnmount(stop);
</script>

<template>
    <section v-if="products.length" class="ds-deals">
        <div class="mx-auto max-w-7xl px-3">
            <div class="ds-deals-header" :class="{ centered }">
                <h2 class="ds-deals-title">{{ headingStart }} <span>{{ headingEnd }}</span></h2>
                <Link v-if="!centered" :href="href" class="ds-see-all">{{ linkLabel }}</Link>
            </div>
            <div class="ds-slider-wrap" @mouseenter="stop" @mouseleave="start" @focusin="stop" @focusout="start">
                <button type="button" class="ds-slider-nav ds-slider-prev" data-no-spinner aria-label="Previous" @click="manual(prev)">
                    <ChevronLeft :size="18" />
                </button>
                <div ref="slider" class="ds-slider" @touchstart.passive="stop" @touchend.passive="start">
                    <HomeProductCard v-for="product in visible" :key="product.id" :product="product" />
                </div>
                <button type="button" class="ds-slider-nav ds-slider-next" data-no-spinner aria-label="Next" @click="manual(next)">
                    <ChevronRight :size="18" />
                </button>
            </div>
            <div v-if="centered" class="arrival-link">
                <Link :href="href" class="ds-see-all">{{ linkLabel }}</Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
.ds-deals { background: #f7f7f8; padding: 22px 0; }
.ds-deals-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
.ds-deals-header.centered, .arrival-link { display: flex; justify-content: center; }
.arrival-link { margin-top: 16px; }
.ds-deals-title { margin: 0; font-family: "Poppins", sans-serif; font-weight: 800; font-size: 1.5rem; text-transform: uppercase; letter-spacing: .3px; color: #1c1c1c; }
.ds-deals-title span { color: #111111; }
.ds-see-all { flex: 0 0 auto; background: #1c1c1c; color: #fff; font-weight: 700; font-size: .85rem; padding: 9px 22px; border-radius: 8px; transition: all .3s ease; }
.ds-see-all:hover { background: #111111; }
.ds-slider-wrap { position: relative; }
.ds-slider { display: flex; gap: 12px; overflow-x: auto; scroll-snap-type: x mandatory; padding: 4px 2px 10px; margin: 0 -2px; scrollbar-width: none; }
.ds-slider::-webkit-scrollbar { display: none; }
.ds-slider > * { flex: 0 0 auto; width: calc((100% - 12px) / 2); scroll-snap-align: start; }
.ds-slider-nav { position: absolute; top: 40%; transform: translateY(-50%); z-index: 3; display: flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 50%; background: #fff; color: #111111; box-shadow: 0 2px 10px rgba(0, 0, 0, .15); cursor: pointer; }
.ds-slider-nav:hover { background: #111111; color: #fff; }
.ds-slider-prev { left: -6px; }
.ds-slider-next { right: -6px; }
@media (max-width: 767.98px) { .ds-slider-nav { display: none; } }
@media (min-width: 576px) { .ds-slider > * { width: calc((100% - 24px) / 3); } }
@media (min-width: 768px) {
    .ds-slider { gap: 16px; }
    .ds-slider > * { width: calc((100% - 48px) / 4); }
}
@media (min-width: 992px) { .ds-slider > * { width: calc((100% - 64px) / 5); } }
@media (min-width: 1600px) { .ds-slider > * { width: calc((100% - 80px) / 6); } }
@media (max-width: 576px) {
    .ds-deals-title { font-size: 1.2rem; }
    .ds-see-all { padding: 7px 16px; font-size: .78rem; }
}
</style>
