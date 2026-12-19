<script setup>
import { computed, inject } from "vue";
import { Heart } from "@lucide/vue";
import { Link, router } from "@inertiajs/vue3";
import { orderNow } from "../storefrontContext";

const props = defineProps({ product: { type: Object, required: true } });
const { taka, wishlist, toggleWish } = inject("storefront");
const outOfStock = computed(() => Number(props.product.stock) < 1);
const discount = computed(() => props.product.oldPrice > props.product.price ? Math.round((1 - props.product.price / props.product.oldPrice) * 100) : 0);
</script>

<template>
    <article class="ds-card">
        <div class="ds-card-photo">
            <Link :href="product.url" class="ds-card-link">
                <img v-if="product.image" :src="product.image" :alt="product.name" loading="lazy" class="ds-img" :class="{ 'has-hover': product.hoverImage }" />
                <img v-if="product.hoverImage" :src="product.hoverImage" alt="" loading="lazy" class="ds-img ds-img-hover" />
            </Link>
            <span v-if="discount" class="ds-discount">-{{ discount }}%</span>
            <button type="button" data-no-spinner class="ds-wish" :aria-label="(wishlist.includes(product.id) ? 'Remove from wishlist: ' : 'Add to wishlist: ') + product.name" :aria-pressed="wishlist.includes(product.id)" @click="toggleWish(product.id)"><Heart :size="15" :fill="wishlist.includes(product.id) ? 'currentColor' : 'none'" /></button>
        </div>
        <div class="ds-card-body">
            <Link :href="product.url" class="ds-card-title">{{ product.name }}</Link>
            <div class="ds-card-price">
                <span v-if="product.oldPrice > product.price" class="ds-price-old">{{ taka(product.oldPrice) }}</span>
                <span class="ds-price-new">{{ taka(product.price) }}</span>
            </div>
            <div class="ds-card-buttons">
                <button type="button" class="ds-btn-order" :disabled="outOfStock" @click="orderNow(product)">{{ outOfStock ? "Out of stock" : "Order Now" }}</button>
            </div>
        </div>
    </article>
</template>

<style scoped>
.ds-card { display: flex; flex-direction: column; min-width: 0; height: 100%; overflow: hidden; background: #fff; border: 1px solid #ececec; border-radius: 14px; box-shadow: 0 2px 8px rgba(0, 0, 0, .06); transition: all .3s ease; }
.ds-card:hover { border-color: #111111; box-shadow: 0 10px 30px rgba(0, 0, 0, .10); transform: translateY(-4px); }
.ds-card-photo { position: relative; aspect-ratio: 1 / 1; overflow: hidden; background: #f7f7f8; }
.ds-card-link { position: absolute; inset: 0; }
.ds-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; mix-blend-mode: multiply; transition: opacity .4s ease; }
.ds-img-hover { opacity: 0; }
.ds-card:hover .ds-img.has-hover { opacity: 0; }
.ds-card:hover .ds-img-hover { opacity: 1; }
.ds-discount { position: absolute; top: 12px; left: 0; z-index: 2; background: #111111; color: #fff; font-size: .75rem; font-weight: 800; letter-spacing: .3px; padding: 5px 14px 5px 12px; clip-path: polygon(0 0, 85% 0, 100% 50%, 85% 100%, 0 100%); }
.ds-wish { position: absolute; top: 10px; right: 10px; z-index: 2; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 50%; background: rgba(255, 255, 255, .9); color: #1c1c1c; transition: all .3s ease; cursor: pointer; }
.ds-wish:hover, .ds-wish[aria-pressed="true"] { background: #111111; color: #fff; }
.ds-card-body { display: flex; flex: 1; flex-direction: column; padding: 14px; font-family: "Inter", "Noto Sans Bengali", sans-serif; }
.ds-card-title { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 40px; margin-bottom: 10px; font-size: .84rem; font-weight: 800; line-height: 1.4; color: #1c1c1c; }
.ds-card-price { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 12px; }
.ds-price-old { font-size: .9rem; color: #6b6b6b; text-decoration: line-through; }
.ds-price-new { font-size: 1rem; font-weight: 800; color: #111; }
.ds-card-buttons { display: flex; justify-content: center; margin-top: auto; }
.ds-btn-order { min-width: 70%; padding: 10px 22px; border-radius: 50px; background: #111; color: #fff; font-size: .8rem; font-weight: 700; white-space: nowrap; box-shadow: 0 6px 16px rgba(0, 0, 0, .28); transition: all .3s ease; cursor: pointer; }
.ds-btn-order:enabled:hover { background: #000; transform: translateY(-2px); box-shadow: 0 10px 22px rgba(0, 0, 0, .36); }
.ds-btn-order:disabled { opacity: .5; cursor: not-allowed; }
@media (max-width: 576px) {
    .ds-card-body { padding: 10px; }
    .ds-card-title { font-size: .78rem; min-height: 36px; }
    .ds-price-old { font-size: .82rem; }
    .ds-price-new { font-size: .92rem; }
}
@media (max-width: 480px) {
    .ds-btn-order { min-width: 80%; padding: 9px 14px; font-size: .74rem; }
}
@media (min-width: 1920px) {
    .ds-card-title { font-size: .92rem; }
    .ds-price-new { font-size: 1.15rem; }
}
</style>
