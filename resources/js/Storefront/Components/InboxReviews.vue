<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import { ChevronLeft, ChevronRight, Pause, Play } from "@lucide/vue";

const props = defineProps({ reviews: Array, whatsapp: String });
const isSample = url => url?.startsWith('/assets/level-spl/demo-review-');
const photoUrl = url => isSample(url) ? url + '?v=2' : url;
const dialog = ref(null);
const active = ref(null);
const photo = ref(0);
const images = computed(() => active.value ? [active.value.image, ...(active.value.extra_images || [])] : []);
function openGallery(review) {
    active.value = review;
    photo.value = 0;
    dialog.value.showModal();
}
function step(direction) {
    photo.value = (photo.value + direction + images.value.length) % images.value.length;
    dialog.value.querySelectorAll(".thumbs button")[photo.value]?.scrollIntoView({ block: "nearest", inline: "nearest" });
}
const index = ref(0);
const moving = ref(0);
const paused = ref(false);
const hovering = ref(false);
const columns = ref(2);
const viewport = ref(null);
const canSlide = computed(() => props.reviews.length > columns.value);
const cards = computed(() => {
    const n = props.reviews.length;
    return Array.from({ length: Math.min(n, columns.value + 1) }, (_, i) =>
        props.reviews[(index.value + i + n + Math.min(0, moving.value)) % n]);
});
let timer, observer, motion;
let touchStart = null;
let resumeAt = 0;
const manual = ref(false);
function beginSwipe(event) {
    touchStart = event.touches.length === 1 ? event.touches[0] : null;
    hovering.value = false;
}
function endSwipe(event) {
    const start = touchStart;
    touchStart = null;
    if (!start || !canSlide.value) return;
    const end = event.changedTouches[0];
    const dx = end.clientX - start.clientX;
    const dy = end.clientY - start.clientY;
    if (Math.abs(dx) < 32 || Math.abs(dx) < Math.abs(dy) * 1.3) return;
    if (event.cancelable) event.preventDefault();
    resumeAt = Date.now() + 4000;
    slide(dx < 0 ? 1 : -1, true);
}
function finish() {
    if (!moving.value) return;
    const n = Math.max(props.reviews.length, 1);
    index.value = (index.value + moving.value + n) % n;
    moving.value = 0;
}
function slide(direction, byHand = false) {
    if (!canSlide.value || moving.value) return;
    manual.value = byHand;
    moving.value = direction;
    if (motion.matches) finish();
}
onMounted(() => {
    motion = window.matchMedia("(prefers-reduced-motion: reduce)");
    paused.value = motion.matches;
    observer = new ResizeObserver(([entry]) => {
        const width = entry.contentRect.width;
        columns.value = width >= 1080 ? 4 : width >= 780 ? 3 : 2;
    });
    observer.observe(viewport.value);
    timer = setInterval(() => {
        if (!touchStart && Date.now() >= resumeAt && !active.value && !paused.value && !hovering.value && !document.hidden && !viewport.value?.contains(document.activeElement)) slide(1);
    }, 4000);
});
onBeforeUnmount(() => {
    clearInterval(timer);
    observer?.disconnect();
});
</script>

<template>
    <section class="inbox mx-auto max-w-7xl px-4" aria-labelledby="inbox-title">
        <h2 id="inbox-title">Customer Reviews</h2>
        <p v-if="reviews.some(review => isSample(review.image))" class="mt-2 text-sm text-gray-600">
            {{ reviews.every(review => isSample(review.image)) ? 'Sample reviews for preview' : 'Includes sample reviews for preview' }}
        </p>
        <div ref="viewport" class="viewport" @pointerenter="hovering = $event.pointerType === 'mouse'" @pointerleave="hovering = false"
            @touchstart.passive="beginSwipe" @touchend="endSwipe" @touchcancel="touchStart = null">
            <div v-if="reviews.length" class="rail" :class="{ moving, manual, backward: moving < 0, centered: !canSlide }"
                :style="{ '--count': columns }" @animationend.self="finish">
                <button type="button" data-no-spinner v-for="(review,i) in cards" :key="review.id" @click="openGallery(review)" aria-haspopup="dialog"
                    :inert="i >= columns" :aria-label="'Open review from ' + review.name">
                    <img :src="photoUrl(review.image)" loading="lazy" :alt="'Review from ' + review.name" />
                    <strong>{{ review.name }}</strong>
                    <span v-if="review.extra_images?.length" class="count">{{ review.extra_images.length + 1 }} photos</span>
                </button>
            </div>
            <p v-else>How was your order?
                <a v-if="whatsapp" class="underline" :href="'https://wa.me/' + whatsapp.replace(/\D/g, '')">Share your review on WhatsApp</a>
            </p>
        </div>
        <div v-if="canSlide" class="controls">
            <button type="button" data-no-spinner aria-label="Previous review" @click="slide(-1)"><ChevronLeft :size="20" /></button>
            <button type="button" data-no-spinner :aria-label="paused ? 'Play reviews' : 'Pause reviews'" @click="paused = !paused">
                <Play v-if="paused" :size="17" /><Pause v-else :size="17" />
            </button>
            <button type="button" data-no-spinner aria-label="Next review" @click="slide(1)"><ChevronRight :size="20" /></button>
        </div>
        <dialog ref="dialog" aria-label="Review photos" @close="active = null" @click.self="dialog.close()"
            @keydown.left.prevent="step(-1)" @keydown.right.prevent="step(1)">
            <div class="gallery">
                <header>
                    <b>{{ active?.name }}{{ isSample(active?.image) ? " (Sample)" : "" }}</b>
                    <span>{{ photo + 1 }} / {{ images.length }}</span>
                    <button type="button" data-no-spinner aria-label="Close gallery" autofocus @click="dialog.close()">×</button>
                </header>
                <div v-if="active" class="frame">
                    <img :src="photoUrl(images[photo])" :alt="active.name + ' — ' + (photo + 1)" />
                    <template v-if="images.length > 1">
                        <button type="button" data-no-spinner aria-label="Previous photo" @click="step(-1)">‹</button>
                        <button type="button" data-no-spinner aria-label="Next photo" @click="step(1)">›</button>
                    </template>
                </div>
                <div v-if="images.length > 1" class="thumbs">
                    <button v-for="(url,i) in images" :key="url" type="button" data-no-spinner
                        :aria-current="photo === i" @click="photo = i">
                        <img :src="photoUrl(url)" :alt="'Photo ' + (i+1)" />
                    </button>
                </div>
            </div>
        </dialog>
    </section>
</template>

<style scoped>
.inbox { padding-block: 8px 44px; text-align: center; }
h2 { font: 800 clamp(1.2rem, 3vw, 1.5rem)/1.3 Poppins, sans-serif; text-transform: uppercase; }
.viewport { touch-action: pan-y pinch-zoom; overflow: hidden; padding-block: 22px; }
.rail { display: flex; }
.centered { justify-content: center; }
.moving { animation: advance 1.65s ease-in-out forwards; }
.moving.manual { animation-duration: .36s; }
.moving.backward { animation-direction: reverse; }
@keyframes advance { to { transform: translateX(calc(-100% / var(--count))); } }
.rail button { position: relative; cursor:pointer; flex: 0 0 calc(100% / var(--count) - 20px); min-width: 0; margin: 0 10px; padding: 10px; border-radius: 16px; background: white; box-shadow: 0 4px 16px #0002; }
img { width: 100%; height: clamp(280px, 28vw, 380px); object-fit: contain; background: #f6f6f7; border-radius: 10px; }
strong { display: block; padding: 15px 4px 6px; overflow-wrap: anywhere; }
.controls { display: flex; justify-content: center; gap: 10px; }
.controls button { display: grid; place-items: center; border-radius: 50%; width: 38px; height: 38px; background: #171717; color: white; }
.count { position:absolute; top:16px; right:16px; background:#111d; color:white; border-radius:16px; padding:4px 10px; font-size:12px; }
dialog { margin:auto; width:min(94vw,760px); max-height:94dvh; padding:0; border:0; border-radius:16px; background:white; color:#161616; }
dialog::backdrop { background:#000b; }
.gallery { padding:12px; }
.gallery header { display:flex; align-items:center; gap:14px; margin-bottom:10px; }
.gallery header b { margin-right:auto; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.gallery header span { white-space:nowrap; }
.gallery button { cursor:pointer; border-radius:50%; background:#171717; color:white; width:40px; height:40px; font-size:26px; flex:none; }
.frame { position:relative; }
.frame img { height: min(65dvh, 760px); }
.frame button { position:absolute; top:50%; transform:translateY(-50%); left:4px; opacity:.85; }
.frame button:last-child { left:auto; right:4px; }
.thumbs { display:flex; justify-content:safe center; gap:8px; overflow-x:auto; padding:10px 2px 2px; }
.thumbs button { width:56px; height:64px; border-radius:10px; background:white; border:2px solid transparent; }
.thumbs button[aria-current=true] { border-color:#111; }
.thumbs img { height:100%; }
@media (width < 768px) {
    .viewport { padding-block: 16px; }
    .rail { width: calc(100% + 8px); margin-inline: -4px; }
    .rail button { flex-basis: calc(100% / var(--count) - 8px); margin-inline: 4px; padding: 5px; border-radius: 12px; }
    .rail button img { height: auto; aspect-ratio: 10 / 13; border-radius: 8px; }
    .rail strong { font-size: clamp(12px, 3.4vw, 15px); padding: 9px 2px 5px; }
    .count { top: auto; bottom: 42px; right: 8px; font-size: 10px; padding: 2px 6px; }
}
</style>
