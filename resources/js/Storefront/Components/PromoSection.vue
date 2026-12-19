<script setup>
import { computed } from "vue";
import { Link, usePage } from "@inertiajs/vue3";
import { ArrowRight } from "@lucide/vue";
import { promoSettings } from "../../promo";

const page = usePage();
const settings = computed(() => page.props.storeSettings || page.props.settings || {});
const card = computed(() => promoSettings(settings.value));
</script>

<template>
    <section v-if="card.promo_enabled" class="promo" aria-labelledby="promo-title">
        <div class="promo-box mx-auto max-w-7xl" :class="{ reversed: card.promo_right }"
            :style="{ '--paper': card.promo_background, '--ink': card.promo_color }">
            <div class="promo-media">
                <img :src="settings.shop_image || '/assets/level-spl/showroom.webp'" alt="" loading="lazy" />
            </div>
            <div class="promo-copy">
                <p class="promo-eyebrow">{{ card.promo_label }}</p>
                <h2 id="promo-title">{{ card.promo_title }}</h2>
                <p class="promo-text">{{ card.promo_description }}</p>
                <component :is="card.promo_link.startsWith('/') ? Link : 'a'" :href="card.promo_link" class="promo-button">
                    {{ card.promo_button }} <ArrowRight :size="17" aria-hidden="true" />
                </component>
            </div>
        </div>
    </section>
</template>

<style scoped>
.promo { padding: 34px 12px; background: #fff; }
.promo-box { display: grid; grid-template-columns: 1fr 1fr; align-items: center; overflow: hidden; border-radius: 22px; background: var(--paper); color: var(--ink); overflow-wrap: anywhere; }
.promo-media { position: relative; align-self: stretch; min-height: clamp(320px, 25vw, 384px); }
.promo-media img { position: absolute; width: 100%; height: 100%; object-fit: cover; object-position: center; }
@media (min-width: 768px) { .reversed .promo-media { order: 1; } }
.promo-copy { padding: 40px 48px; }
.promo-eyebrow { font-size: .8rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; opacity: .8; }
.promo-copy h2 { margin: 10px 0 14px; font-family: "Poppins", sans-serif; font-size: 2rem; font-weight: 800; line-height: 1.25; color: inherit; }
.promo-text { max-width: 34rem; font-size: 1.065rem; line-height: 1.7; white-space: pre-line; }
.promo-button { display: inline-flex; align-items: center; gap: 8px; margin-top: 24px; padding: 13px 30px; border-radius: 50px; background: var(--ink); color: var(--paper); font-weight: 700; box-shadow: 0 6px 16px rgba(0, 0, 0, .28); transition: all .3s ease; }
.promo-button:hover { filter: brightness(.9); transform: translateY(-2px); box-shadow: 0 10px 22px rgba(0, 0, 0, .36); }
@media (max-width: 767px) {
    .promo { padding: 22px 12px; }
    .promo-box { grid-template-columns: 1fr; }
    .promo-media { min-height: 0; aspect-ratio: 1.65; }
    .promo-copy { padding: 26px 22px 30px; text-align: center; }
    .promo-copy h2 { font-size: 1.35rem; }
    .promo-text { margin: 0 auto; font-size: .9rem; }
}
</style>

