<script setup>
import { Head } from '@inertiajs/vue3';
import StorefrontLayout from './StorefrontLayout.vue';
import { computed } from 'vue';
import InboxReviews from './Components/InboxReviews.vue';
import CustomerReviewsSection from './Components/CustomerReviewsSection.vue';
const props = defineProps({ reviews: { type: Array, default: () => [] } });
const screenshots = computed(() => props.reviews.filter(review => review.image));
const stories = computed(() => props.reviews.filter(review => review.description));
</script>

<template>
    <Head title="Customer Reviews" />
    <StorefrontLayout>
        <div v-if="screenshots.length" class="pt-10">
            <InboxReviews :reviews="screenshots" />
        </div>
        <CustomerReviewsSection v-if="stories.length || !screenshots.length" :reviews="stories" />
    </StorefrontLayout>
</template>
