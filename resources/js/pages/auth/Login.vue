<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { store } from '@/routes/login';
import { Form, Head } from '@inertiajs/vue3';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Masuk — CAKRA.ID" />

    <div id="cakra-login">
        <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo">
                <div class="mark">
                    <img src="/image/logo-diwek.jpeg" alt="Logo Kab. Jombang" />
                </div>
                <div class="name">CAKRA.ID</div>
            </div>
            <div class="login-tagline">Ceweng Arsip Kelola Rapi dan Amanah</div>
            <div class="login-deco">
                <div class="deco-dot" />
                <div class="deco-dot" />
                <div class="deco-dot" />
            </div>

            <div v-if="status" class="status-banner">{{ status }}</div>

            <Form
                v-bind="store.form()"
                :reset-on-success="['password']"
                v-slot="{ errors, processing }"
            >
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@desaceweng.go.id"
                    />
                    <InputError :message="errors.email" class="err-line" />
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                    <InputError :message="errors.password" class="err-line" />
                </div>

                <label class="remember-row">
                    <input type="checkbox" name="remember" />
                    <span>Ingat saya pada perangkat ini</span>
                </label>

                <button type="submit" class="btn-primary" :disabled="processing">
                    <svg v-if="!processing" viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4" />
                        <polyline points="10,17 15,12 10,7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                    <span v-else class="spinner" />
                    {{ processing ? 'Memverifikasi...' : 'Masuk ke Sistem' }}
                </button>

                <div class="login-hint">
                    Sistem Kearsipan Dinamis — Desa Ceweng, Kec. Diwek, Kab. Jombang
                </div>
            </Form>
        </div>

        <footer class="login-footer">
            <span class="login-footer-text">Powered by</span>
            <a href="https://unesa.ac.id" target="_blank" rel="noopener" class="login-footer-logo">
                <img src="/image/logo-AN.jpeg" alt="Aksara Nusantara" />
            </a>
            <a href="https://unesa.ac.id" target="_blank" rel="noopener" class="login-footer-logo">
                <img src="/image/logo-unesa.png" alt="Universitas Negeri Surabaya" />
            </a>
        </footer>
        </div>
    </div>
</template>

<style scoped>
#cakra-login {
    --green-900: #0a2414;
    --green-800: #0f3520;
    --green-700: #1a4f30;
    --green-600: #216640;
    --green-500: #2a8050;
    --green-400: #36a068;
    --green-200: #a8ddc0;
    --green-100: #d4f0e2;
    --green-50: #eef9f3;
    --gold-light: #f5d98a;
    --ink: #0a1a0f;
    --ink-2: #2d4a38;
    --ink-3: #5a7a65;
    --surface: #f7fbf9;
    --border: #d6e8dc;
    --danger: #c0392b;
    --r-md: 10px;
    --r-xl: 24px;
    --shadow-lg: 0 8px 32px rgba(10, 36, 20, 0.13);
    --shadow-md: 0 4px 16px rgba(10, 36, 20, 0.1);
    --font: 'Plus Jakarta Sans', system-ui, sans-serif;
    --serif: 'Instrument Serif', serif;
    --anim: 0.2s ease;

    display: flex;
    min-height: 100svh;
    background: linear-gradient(135deg, var(--green-900) 0%, var(--green-700) 60%, var(--green-500) 100%);
    align-items: center;
    justify-content: center;
    padding: 24px;
    font-family: var(--font);
    color: var(--ink);
}

#cakra-login * {
    box-sizing: border-box;
}

#cakra-login .login-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 18px;
    width: 100%;
    max-width: 420px;
}

#cakra-login .login-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 12px 20px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: var(--r-md);
}

#cakra-login .login-footer-text {
    font-size: 11px;
    color: rgba(255, 255, 255, 0.75);
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

#cakra-login .login-footer-logo {
    display: inline-flex;
    align-items: center;
    transition: opacity var(--anim), transform var(--anim);
}

#cakra-login .login-footer-logo:hover {
    opacity: 0.85;
    transform: scale(1.05);
}

#cakra-login .login-footer-logo img {
    height: 30px;
    width: auto;
    object-fit: contain;
    display: block;
}

#cakra-login .login-card {
    background: white;
    border-radius: var(--r-xl);
    padding: 48px 44px;
    width: 100%;
    max-width: 420px;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
}

#cakra-login .login-card::before {
    content: '';
    position: absolute;
    top: -60px;
    right: -60px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: var(--green-50);
    opacity: 0.7;
}

#cakra-login .login-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
    position: relative;
}

#cakra-login .login-logo .mark {
    width: 48px;
    height: 48px;
    border-radius: var(--r-md);
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 4px;
    box-shadow: 0 2px 8px rgba(10, 36, 20, 0.15);
}

#cakra-login .login-logo .mark img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

#cakra-login .login-logo .name {
    font-family: var(--serif);
    font-size: 24px;
    color: var(--green-800);
    font-style: italic;
}

#cakra-login .login-tagline {
    font-size: 12px;
    color: var(--ink-3);
    margin-bottom: 36px;
    padding-left: 56px;
    margin-top: -4px;
    position: relative;
}

#cakra-login .login-deco {
    display: flex;
    gap: 6px;
    margin-bottom: 28px;
    position: relative;
}

#cakra-login .deco-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--green-200);
}

#cakra-login .deco-dot:nth-child(2) {
    background: var(--gold-light);
}

#cakra-login .deco-dot:nth-child(3) {
    background: var(--green-400);
}

#cakra-login .status-banner {
    margin-bottom: 16px;
    padding: 10px 14px;
    background: var(--green-50);
    border-left: 3px solid var(--green-500);
    border-radius: var(--r-md);
    font-size: 13px;
    color: var(--green-700);
    font-weight: 500;
    position: relative;
}

#cakra-login .form-group {
    margin-bottom: 18px;
    position: relative;
}

#cakra-login .form-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--ink-2);
    margin-bottom: 6px;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

#cakra-login .form-group input {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    font-family: var(--font);
    font-size: 14px;
    color: var(--ink);
    background: var(--surface);
    transition: border-color var(--anim), box-shadow var(--anim);
    outline: none;
}

#cakra-login .form-group input:focus {
    border-color: var(--green-400);
    box-shadow: 0 0 0 3px var(--green-100);
}

#cakra-login .err-line {
    margin-top: 6px;
    font-size: 12px;
    color: var(--danger);
}

#cakra-login .remember-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 4px 0 20px;
    font-size: 13px;
    color: var(--ink-2);
    cursor: pointer;
    position: relative;
    user-select: none;
}

#cakra-login .remember-row input[type='checkbox'] {
    width: 16px;
    height: 16px;
    accent-color: var(--green-600);
    cursor: pointer;
}

#cakra-login .btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px 20px;
    border-radius: var(--r-md);
    font-family: var(--font);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    background: var(--green-700);
    color: white;
    transition: all var(--anim);
    position: relative;
}

#cakra-login .btn-primary:hover:not(:disabled) {
    background: var(--green-600);
    box-shadow: var(--shadow-md);
}

#cakra-login .btn-primary:active:not(:disabled) {
    transform: scale(0.98);
}

#cakra-login .btn-primary:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

#cakra-login .btn-primary svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: white;
    stroke-width: 2;
}

#cakra-login .spinner {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.4);
    border-top-color: white;
    animation: cakraSpin 0.7s linear infinite;
}

@keyframes cakraSpin {
    to {
        transform: rotate(360deg);
    }
}

#cakra-login .login-hint {
    font-size: 12px;
    color: var(--ink-3);
    text-align: center;
    margin-top: 16px;
    position: relative;
}
</style>
