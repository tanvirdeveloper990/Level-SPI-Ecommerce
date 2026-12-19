<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight, Eye, EyeOff, LockKeyhole, Mail, LoaderCircle, Package, ShoppingBag, Users } from '@lucide/vue';
import { ref } from 'vue';

defineProps({ branding: Object });
const form = useForm({ email: '', password: '', remember: false });
const visible = ref(false);
const year = new Date().getFullYear();
function submit() {
    form.post('/admin/login', { onSuccess: () => form.reset('password') });
}
</script>

<template>
    <Head title="Admin login" />
    <main class="admin-signin">
        <div class="signin-shell">
            <aside class="signin-aside">
                <p class="signin-brandname">{{ branding?.company_name || 'Storefront' }}</p>
                <div>
                    <h2>Run your store from one place.</h2>
                    <ul>
                        <li><span><ShoppingBag :size="18" /></span>Track and update orders</li>
                        <li><span><Package :size="18" /></span>Manage products and stock</li>
                        <li><span><Users :size="18" /></span>Look after your customers</li>
                    </ul>
                </div>
                <p class="signin-copyright">© {{ year }} {{ branding?.company_name || 'Storefront' }}</p>
            </aside>
            <section class="signin-card" aria-labelledby="signin-title">
                <a href="/" class="signin-store-logo"><img v-if="branding?.header_logo" :src="branding.header_logo" :alt="branding.company_name" /><span v-else>{{ branding?.company_name || 'Storefront' }}</span></a>
                <h1 id="signin-title">Welcome back</h1>
                <p class="signin-description">Sign in with your store team account.</p>
                <form @submit.prevent="submit" novalidate class="signin-form">
                    <div class="signin-field">
                        <label for="admin-email">Email address</label>
                        <div class="signin-input" :class="{ 'has-error': form.errors.email }"><Mail :size="18" /><input id="admin-email" v-model="form.email" type="email" autocomplete="username" placeholder="you@example.com" required :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'admin-email-error' : undefined" /></div>
                        <p v-if="form.errors.email" id="admin-email-error" role="alert" class="signin-error">{{ form.errors.email }}</p>
                    </div>
                    <div class="signin-field">
                        <label for="admin-password">Password</label>
                        <div class="signin-input" :class="{ 'has-error': form.errors.password }"><LockKeyhole :size="18" /><input id="admin-password" v-model="form.password" :type="visible ? 'text' : 'password'" autocomplete="current-password" placeholder="Enter your password" required :aria-invalid="!!form.errors.password" :aria-describedby="form.errors.password ? 'admin-password-error' : undefined" /><button class="signin-reveal" type="button" :aria-label="visible ? 'Hide password' : 'Show password'" :aria-pressed="visible" aria-controls="admin-password" @click="visible = !visible"><component :is="visible ? EyeOff : Eye" :size="18" /></button></div>
                        <p v-if="form.errors.password" id="admin-password-error" role="alert" class="signin-error">{{ form.errors.password }}</p>
                    </div>
                    <label class="signin-remember"><input v-model="form.remember" type="checkbox" /><span>Keep me signed in</span></label>
                    <button class="signin-submit" type="submit" :disabled="form.processing"><LoaderCircle v-if="form.processing" :size="18" class="signin-spinner" /><span>{{ form.processing ? 'Signing in…' : 'Sign in' }}</span><ArrowRight v-if="!form.processing" :size="17" /></button>
                </form>
            </section>
        </div>
    </main>
</template>

<style scoped>
.admin-signin { display: grid; min-height: 100svh; place-items: center; padding: clamp(14px, 4vw, 56px); background: radial-gradient(circle at 15% 10%, #e9e9ec, transparent 45%), radial-gradient(circle at 90% 90%, #e4e4e8, transparent 45%), #f4f4f5; color: #18181b; }
.signin-shell { display: grid; grid-template-columns: 1fr 1.05fr; width: min(100%, 940px); min-height: 580px; overflow: hidden; border-radius: 26px; background: #fff; box-shadow: 0 30px 80px rgba(0, 0, 0, .16); }
.signin-aside { display: flex; flex-direction: column; justify-content: space-between; gap: 32px; padding: 44px; background: radial-gradient(circle at 100% 0%, #3f3f46, transparent 55%), #111113; color: #fff; }
.signin-brandname { margin: 0; font-size: 15px; font-weight: 700; letter-spacing: .2em; text-transform: uppercase; }
.signin-aside h2 { margin: 0 0 28px; font-size: 32px; font-weight: 750; line-height: 1.22; letter-spacing: -.02em; }
.signin-aside ul { display: grid; gap: 14px; margin: 0; padding: 0; list-style: none; color: #d4d4d8; font-size: 14px; }
.signin-aside li { display: flex; align-items: center; gap: 12px; }
.signin-aside li span { display: grid; width: 38px; height: 38px; place-items: center; border: 1px solid #ffffff1f; border-radius: 11px; background: #ffffff10; color: #fff; }
.signin-copyright { margin: 0; color: #a1a1aa; font-size: 12px; }
.signin-card { display: flex; flex-direction: column; justify-content: center; padding: clamp(28px, 5vw, 56px); }
.signin-store-logo { display: inline-flex; align-self: flex-start; margin-bottom: 30px; font-size: 20px; font-weight: 800; }
.signin-store-logo img { width: auto; max-width: 190px; max-height: 52px; object-fit: contain; }
.signin-card h1 { margin: 0; font-size: 30px; font-weight: 750; letter-spacing: -.03em; }
.signin-description { margin: 6px 0 28px; color: #71717a; font-size: 14px; }
.signin-form { display: grid; gap: 18px; }
.signin-field label { display: block; margin-bottom: 7px; font-size: 13.5px; font-weight: 650; }
.signin-input { display: flex; min-height: 50px; align-items: center; gap: 10px; padding: 0 14px; border: 1px solid #e4e4e7; border-radius: 12px; background: #fafafa; color: #71717a; transition: border-color .15s, box-shadow .15s, background .15s; }
.signin-input:focus-within { border-color: #111113; background: #fff; box-shadow: 0 0 0 3px #11111318; color: #111113; }
.signin-input > svg { flex-shrink: 0; }
.signin-input input { width: 100%; min-width: 0; border: 0; background: transparent; color: #18181b; outline: none; box-shadow: none; }
.signin-input.has-error { border-color: #111111; }
.signin-error { margin: 6px 0 0; color: #111111; font-size: 13px; }
.signin-reveal { display: grid; flex-shrink: 0; min-width: 32px; min-height: 32px; place-items: center; border: 0; border-radius: 8px; background: transparent; color: inherit; cursor: pointer; }
.signin-reveal:hover { background: #f4f4f5; }
.signin-remember { display: flex; align-items: center; gap: 8px; width: fit-content; color: #52525b; font-size: 13.5px; }
.signin-remember input { width: 16px; height: 16px; accent-color: #111113; }
.signin-submit { display: flex; min-height: 50px; align-items: center; justify-content: center; gap: 9px; border: 0; border-radius: 12px; background: #111113; color: #fff; font-size: 14.5px; font-weight: 700; box-shadow: 0 10px 22px rgba(0, 0, 0, .22); cursor: pointer; transition: transform .15s, box-shadow .15s; }
.signin-submit:hover:enabled { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(0, 0, 0, .3); }
.signin-submit:focus-visible, .signin-reveal:focus-visible { outline: 2px solid #111113; outline-offset: 3px; }
.signin-submit:disabled { opacity: .65; }
.signin-spinner { animation: signin-spin 1s linear infinite; }
@keyframes signin-spin { to { transform: rotate(360deg); } }
@media (max-width: 760px) {
    .signin-shell { grid-template-columns: 1fr; width: min(100%, 440px); min-height: 0; }
    .signin-aside { display: none; }
}
@media (prefers-reduced-motion: reduce) { .signin-spinner { animation: none; } .signin-submit { transition: none; } }
</style>
