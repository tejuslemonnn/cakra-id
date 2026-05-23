<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

type PageId = 'dashboard' | 'arsip' | 'tambah' | 'kategori' | 'laporan' | 'detail' | 'petugas';

const props = defineProps<{
    title: string;
    subtitle?: string;
    active: PageId;
}>();

const page = usePage();

const userName = computed<string>(() => {
    const auth = page.props.auth as { user?: { name?: string } } | undefined;
    return auth?.user?.name ?? 'Pengguna';
});

const userInitials = computed<string>(() => {
    return userName.value
        .split(' ')
        .map((p) => p.charAt(0))
        .join('')
        .slice(0, 2)
        .toUpperCase();
});

const today = new Intl.DateTimeFormat('id-ID', {
    weekday: 'short',
    day: 'numeric',
    month: 'short',
    year: 'numeric',
}).format(new Date());

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div id="cakra-app" class="cakra-shell">
        <aside class="sidebar">
            <div class="sidebar-logo">
                <Link :href="'/dashboard'" class="s-mark">
                    <div class="s-badge">
                        <img src="/image/logo-diwek.jpeg" alt="Logo Kab. Jombang" />
                    </div>
                    <div>
                        <div class="s-name">CAKRA.ID</div>
                        <div class="s-tagline">Desa Ceweng · Kec. Diwek · Jombang</div>
                    </div>
                </Link>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">Utama</div>
                <Link :href="'/dashboard'" class="nav-item" :class="{ active: props.active === 'dashboard' }">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" />
                        <rect x="14" y="3" width="7" height="7" />
                        <rect x="14" y="14" width="7" height="7" />
                        <rect x="3" y="14" width="7" height="7" />
                    </svg>
                    Dasbor
                </Link>
                <Link :href="'/arsip'" class="nav-item" :class="{ active: props.active === 'arsip' || props.active === 'detail' }">
                    <svg viewBox="0 0 24 24">
                        <polyline points="21,8 21,21 3,21 3,8" />
                        <rect x="1" y="3" width="22" height="5" />
                        <line x1="10" y1="12" x2="14" y2="12" />
                    </svg>
                    Arsip Dinamis
                </Link>
                <Link :href="'/arsip/create'" class="nav-item" :class="{ active: props.active === 'tambah' }">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="16" />
                        <line x1="8" y1="12" x2="16" y2="12" />
                    </svg>
                    Tambah Arsip
                </Link>
                <Link :href="'/kategori'" class="nav-item" :class="{ active: props.active === 'kategori' }">
                    <svg viewBox="0 0 24 24">
                        <path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z" />
                    </svg>
                    Kategori
                </Link>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">Manajemen</div>
                <Link :href="'/petugas'" class="nav-item" :class="{ active: props.active === 'petugas' }">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 00-3-3.87" />
                        <path d="M16 3.13a4 4 0 010 7.75" />
                    </svg>
                    Petugas
                </Link>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-label">Laporan</div>
                <Link :href="'/laporan'" class="nav-item" :class="{ active: props.active === 'laporan' }">
                    <svg viewBox="0 0 24 24">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    Statistik &amp; Laporan
                </Link>
            </div>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">{{ userInitials }}</div>
                    <div class="user-info-text">
                        <div class="user-name">{{ userName }}</div>
                        <div class="user-role">Sekretaris Desa</div>
                    </div>
                    <button type="button" class="icon-out" @click="logout" title="Keluar">
                        <svg viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4" />
                            <polyline points="16,17 21,12 16,7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </button>
                </div>
            </div>
        </aside>

        <div class="main">
            <header class="topbar">
                <div class="topbar-title">
                    {{ props.title }}
                    <span v-if="props.subtitle">{{ props.subtitle }}</span>
                </div>
                <Link :href="'/arsip/create'" class="topbar-icon" title="Tambah Arsip">
                    <svg viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                </Link>
                <div class="date-badge">{{ today }}</div>
            </header>

            <div class="content">
                <slot />
            </div>

            <footer class="cakra-footer">
                <span class="footer-text">Powered by</span>
                <a href="https://unesa.ac.id" target="_blank" rel="noopener" class="footer-logo">
                    <img src="/image/logo-AN.jpeg" alt="Aksara Nusantara" />
                </a>
                <a href="https://unesa.ac.id" target="_blank" rel="noopener" class="footer-logo">
                    <img src="/image/logo-unesa.png" alt="Universitas Negeri Surabaya" />
                </a>
            </footer>
        </div>
    </div>
</template>

<style>
#cakra-app {
    --green-900: #0a2414;
    --green-800: #0f3520;
    --green-700: #1a4f30;
    --green-600: #216640;
    --green-500: #2a8050;
    --green-400: #36a068;
    --green-200: #a8ddc0;
    --green-100: #d4f0e2;
    --green-50: #eef9f3;
    --gold: #c9922a;
    --gold-light: #f5d98a;
    --gold-pale: #fef9ee;
    --ink: #0a1a0f;
    --ink-2: #2d4a38;
    --ink-3: #5a7a65;
    --surface: #f7fbf9;
    --white: #ffffff;
    --border: #d6e8dc;
    --border-light: #eaf4ee;
    --danger: #c0392b;
    --warning: #d68910;
    --info: #1a6fa8;
    --r-sm: 6px;
    --r-md: 10px;
    --r-lg: 16px;
    --r-xl: 24px;
    --shadow-sm: 0 1px 3px rgba(10, 36, 20, 0.08);
    --shadow-md: 0 4px 16px rgba(10, 36, 20, 0.1);
    --shadow-lg: 0 8px 32px rgba(10, 36, 20, 0.13);
    --sidebar-w: 240px;
    --header-h: 60px;
    --font: 'Plus Jakarta Sans', system-ui, sans-serif;
    --serif: 'Instrument Serif', serif;
    --anim: 0.2s ease;

    font-family: var(--font);
    background: var(--surface);
    color: var(--ink);
    font-size: 14px;
    line-height: 1.6;
    min-height: 100vh;
    display: flex;
}

#cakra-app * {
    box-sizing: border-box;
}

#cakra-app .sidebar {
    width: var(--sidebar-w);
    background: var(--green-900);
    display: flex;
    flex-direction: column;
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    z-index: 100;
}

#cakra-app .sidebar-logo {
    padding: 20px 20px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
#cakra-app .s-mark {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
#cakra-app .s-badge {
    width: 40px;
    height: 40px;
    background: white;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 3px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}
#cakra-app .s-badge img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}
#cakra-app .s-name {
    font-family: var(--serif);
    font-size: 19px;
    color: white;
    font-style: italic;
    line-height: 1.2;
}
#cakra-app .s-tagline {
    font-size: 9px;
    color: var(--green-200);
    letter-spacing: 0.5px;
    margin-top: 1px;
    text-transform: uppercase;
}

#cakra-app .sidebar-section {
    padding: 8px 12px;
    margin-top: 4px;
}
#cakra-app .sidebar-section-label {
    font-size: 9px;
    letter-spacing: 1.2px;
    color: rgba(255, 255, 255, 0.35);
    text-transform: uppercase;
    padding: 8px 8px 4px;
    font-weight: 600;
}
#cakra-app .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    border-radius: var(--r-sm);
    color: rgba(255, 255, 255, 0.65);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all var(--anim);
    margin-bottom: 2px;
    text-decoration: none;
}
#cakra-app .nav-item svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    flex-shrink: 0;
}
#cakra-app .nav-item:hover {
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.9);
}
#cakra-app .nav-item.active {
    background: var(--green-600);
    color: white;
}

#cakra-app .sidebar-footer {
    margin-top: auto;
    padding: 16px 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}
#cakra-app .user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: var(--r-sm);
}
#cakra-app .user-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--green-500);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    color: white;
    flex-shrink: 0;
}
#cakra-app .user-info-text {
    min-width: 0;
}
#cakra-app .user-name {
    font-size: 13px;
    font-weight: 600;
    color: white;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#cakra-app .user-role {
    font-size: 11px;
    color: var(--green-200);
}
#cakra-app .icon-out {
    margin-left: auto;
    color: rgba(255, 255, 255, 0.4);
    cursor: pointer;
    background: none;
    border: none;
    padding: 4px;
}
#cakra-app .icon-out:hover {
    color: rgba(255, 255, 255, 0.9);
}
#cakra-app .icon-out svg {
    width: 15px;
    height: 15px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}

#cakra-app .main {
    margin-left: var(--sidebar-w);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

#cakra-app .topbar {
    height: var(--header-h);
    background: var(--white);
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    padding: 0 28px;
    gap: 16px;
    position: sticky;
    top: 0;
    z-index: 50;
}
#cakra-app .topbar-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
    margin-right: auto;
}
#cakra-app .topbar-title span {
    color: var(--ink-3);
    font-weight: 400;
    font-size: 13px;
    margin-left: 8px;
}
#cakra-app .topbar-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--r-sm);
    border: 1.5px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all var(--anim);
    background: var(--white);
    color: var(--ink-2);
    text-decoration: none;
}
#cakra-app .topbar-icon:hover {
    background: var(--surface);
    border-color: var(--green-200);
}
#cakra-app .topbar-icon svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
}
#cakra-app .date-badge {
    background: var(--green-50);
    border: 1px solid var(--green-100);
    color: var(--green-700);
    font-size: 11px;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: var(--r-sm);
}

#cakra-app .content {
    flex: 1;
    padding: 28px;
    overflow-y: auto;
    animation: cakraFadeUp 0.3s ease;
}
@keyframes cakraFadeUp {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* CARDS */
#cakra-app .card {
    background: var(--white);
    border-radius: var(--r-lg);
    border: 1px solid var(--border);
    padding: 24px;
}

/* SECTION */
#cakra-app .sec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
#cakra-app .sec-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
}
#cakra-app .sec-sub {
    font-size: 12px;
    color: var(--ink-3);
    margin-top: 1px;
}

/* BUTTONS */
#cakra-app .btn-sm {
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 600;
    border-radius: var(--r-sm);
    cursor: pointer;
    border: none;
    transition: all var(--anim);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    font-family: var(--font);
}
#cakra-app .btn-outline {
    background: none;
    border: 1.5px solid var(--border);
    color: var(--ink-2);
}
#cakra-app .btn-outline:hover {
    border-color: var(--green-200);
    background: var(--green-50);
    color: var(--green-700);
}
#cakra-app .btn-green {
    background: var(--green-700);
    color: white;
    border: 1.5px solid transparent;
}
#cakra-app .btn-green:hover {
    background: var(--green-600);
    box-shadow: var(--shadow-sm);
}
#cakra-app .btn-gold {
    background: var(--gold);
    color: white;
    border: 1.5px solid transparent;
}
#cakra-app .btn-danger {
    background: var(--danger);
    color: white;
    border: 1.5px solid transparent;
}

/* STATS */
#cakra-app .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
#cakra-app .stat-card {
    background: var(--white);
    border-radius: var(--r-lg);
    border: 1px solid var(--border);
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    position: relative;
    overflow: hidden;
    transition: box-shadow var(--anim), transform var(--anim);
}
#cakra-app .stat-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-1px);
}
#cakra-app .stat-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    border-radius: 0 0 var(--r-lg) var(--r-lg);
}
#cakra-app .stat-card.c-green::after { background: var(--green-400); }
#cakra-app .stat-card.c-gold::after { background: var(--gold); }
#cakra-app .stat-card.c-blue::after { background: var(--info); }
#cakra-app .stat-card.c-red::after { background: var(--danger); }
#cakra-app .stat-icon {
    width: 38px;
    height: 38px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
}
#cakra-app .stat-icon svg {
    width: 20px;
    height: 20px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}
#cakra-app .stat-icon.c-green { background: var(--green-50); color: var(--green-600); }
#cakra-app .stat-icon.c-gold { background: var(--gold-pale); color: var(--gold); }
#cakra-app .stat-icon.c-blue { background: #e8f2fb; color: var(--info); }
#cakra-app .stat-icon.c-red { background: #fdecea; color: var(--danger); }
#cakra-app .stat-num {
    font-size: 28px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1;
}
#cakra-app .stat-label {
    font-size: 12px;
    color: var(--ink-3);
    font-weight: 500;
}
#cakra-app .stat-trend {
    font-size: 11px;
    font-weight: 600;
    margin-top: 2px;
}
#cakra-app .stat-trend.up { color: var(--green-500); }
#cakra-app .stat-trend.warn { color: var(--warning); }

/* TABLE */
#cakra-app .table-wrap {
    overflow-x: auto;
    border-radius: var(--r-lg);
    border: 1px solid var(--border);
}
#cakra-app table {
    width: 100%;
    border-collapse: collapse;
    background: var(--white);
}
#cakra-app thead { background: var(--surface); }
#cakra-app th {
    padding: 11px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    color: var(--ink-3);
    letter-spacing: 0.5px;
    text-transform: uppercase;
    border-bottom: 1px solid var(--border);
}
#cakra-app td {
    padding: 13px 16px;
    font-size: 13px;
    color: var(--ink-2);
    border-bottom: 1px solid var(--border-light);
}
#cakra-app tr:last-child td { border-bottom: none; }
#cakra-app tr:hover td { background: var(--green-50); }
#cakra-app td.bold { font-weight: 600; color: var(--ink); }

/* BADGES */
#cakra-app .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
}
#cakra-app .badge::before {
    content: '';
    width: 5px;
    height: 5px;
    border-radius: 50%;
    flex-shrink: 0;
}
#cakra-app .badge-green { background: var(--green-50); color: var(--green-700); }
#cakra-app .badge-green::before { background: var(--green-500); }
#cakra-app .badge-gold { background: var(--gold-pale); color: #8a6010; }
#cakra-app .badge-gold::before { background: var(--gold); }
#cakra-app .badge-blue { background: #e8f2fb; color: #134d7a; }
#cakra-app .badge-blue::before { background: var(--info); }
#cakra-app .badge-red { background: #fdecea; color: #8b1e1e; }
#cakra-app .badge-red::before { background: var(--danger); }
#cakra-app .badge-gray { background: var(--surface); color: var(--ink-3); }
#cakra-app .badge-gray::before { background: #aaa; }

/* CAT TAG */
#cakra-app .cat-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
}
#cakra-app .cat-vital { background: #fdecea; color: #8b1e1e; }
#cakra-app .cat-aktif { background: var(--green-50); color: var(--green-700); }
#cakra-app .cat-inaktif { background: #e8f2fb; color: #134d7a; }

/* GRID */
#cakra-app .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
#cakra-app .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

/* PROG */
#cakra-app .prog-wrap { margin: 6px 0; }
#cakra-app .prog-label {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--ink-3);
    margin-bottom: 4px;
}
#cakra-app .prog-bar {
    height: 6px;
    border-radius: 99px;
    background: var(--border);
}
#cakra-app .prog-fill {
    height: 6px;
    border-radius: 99px;
}

/* ACTIVITY */
#cakra-app .activity-item {
    display: flex;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid var(--border-light);
}
#cakra-app .activity-item:last-child { border-bottom: none; }
#cakra-app .act-icon {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#cakra-app .act-icon svg {
    width: 16px;
    height: 16px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}
#cakra-app .act-icon.add { background: var(--green-50); color: var(--green-600); }
#cakra-app .act-icon.edit { background: var(--gold-pale); color: var(--gold); }
#cakra-app .act-icon.del { background: #fdecea; color: var(--danger); }
#cakra-app .act-icon.view { background: #e8f2fb; color: var(--info); }
#cakra-app .act-text {
    font-size: 12px;
    color: var(--ink-2);
    line-height: 1.5;
}
#cakra-app .act-text strong { font-weight: 600; color: var(--ink); }
#cakra-app .act-time { font-size: 11px; color: var(--ink-3); margin-top: 2px; }

/* DETAIL */
#cakra-app .detail-header {
    background: var(--green-900);
    border-radius: var(--r-lg);
    padding: 28px;
    color: white;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
}
#cakra-app .detail-header::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.04);
}
#cakra-app .detail-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.12);
    border-radius: 99px;
    padding: 4px 12px;
    font-size: 11px;
    margin-bottom: 12px;
    color: var(--green-100);
}
#cakra-app .detail-title {
    font-family: var(--serif);
    font-size: 26px;
    font-style: italic;
    margin-bottom: 8px;
    line-height: 1.3;
}
#cakra-app .detail-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
#cakra-app .detail-meta span {
    font-size: 12px;
    color: var(--green-200);
    display: flex;
    align-items: center;
    gap: 5px;
}
#cakra-app .detail-meta svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}
#cakra-app .info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}
#cakra-app .info-box {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 16px;
}
#cakra-app .info-key {
    font-size: 11px;
    color: var(--ink-3);
    text-transform: uppercase;
    letter-spacing: 0.4px;
    font-weight: 600;
    margin-bottom: 4px;
}
#cakra-app .info-val {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
}
#cakra-app .doc-preview {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 24px;
    display: flex;
    align-items: center;
    gap: 20px;
}
#cakra-app .doc-icon {
    width: 56px;
    height: 70px;
    background: var(--green-50);
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid var(--green-100);
    position: relative;
}
#cakra-app .doc-icon svg {
    width: 30px;
    height: 30px;
    fill: none;
    stroke: var(--green-500);
    stroke-width: 1.5;
}
#cakra-app .doc-icon .doc-ext {
    position: absolute;
    bottom: -1px;
    right: -1px;
    background: var(--green-600);
    color: white;
    font-size: 8px;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 3px 0 var(--r-sm) 0;
}
#cakra-app .doc-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 4px;
}
#cakra-app .doc-size {
    font-size: 12px;
    color: var(--ink-3);
}
#cakra-app .doc-btns {
    display: flex;
    gap: 8px;
    margin-top: 10px;
}

/* FILTER */
#cakra-app .filter-bar {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
#cakra-app .filter-input {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    padding: 8px 14px;
    flex: 1;
    min-width: 200px;
    transition: border-color var(--anim);
}
#cakra-app .filter-input:focus-within {
    border-color: var(--green-400);
    box-shadow: 0 0 0 3px var(--green-100);
}
#cakra-app .filter-input svg {
    width: 15px;
    height: 15px;
    stroke: var(--ink-3);
    fill: none;
    stroke-width: 2;
    flex-shrink: 0;
}
#cakra-app .filter-input input {
    border: none;
    background: none;
    outline: none;
    font-family: var(--font);
    font-size: 13px;
    color: var(--ink);
    width: 100%;
}
#cakra-app .filter-select {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    padding: 8px 34px 8px 14px;
    font-family: var(--font);
    font-size: 13px;
    color: var(--ink);
    outline: none;
    cursor: pointer;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235a7a65' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
}
#cakra-app .filter-select:focus {
    border-color: var(--green-400);
    box-shadow: 0 0 0 3px var(--green-100);
}

/* FORM */
#cakra-app .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin-bottom: 18px;
}
#cakra-app .form-row.full { grid-template-columns: 1fr; }
#cakra-app .field-label {
    font-size: 12px;
    font-weight: 700;
    color: var(--ink-2);
    margin-bottom: 6px;
    letter-spacing: 0.2px;
    display: block;
    text-transform: uppercase;
}
#cakra-app .field-input {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    font-family: var(--font);
    font-size: 13px;
    color: var(--ink);
    background: var(--white);
    transition: border-color var(--anim);
    outline: none;
}
#cakra-app .field-input:focus {
    border-color: var(--green-400);
    box-shadow: 0 0 0 3px var(--green-100);
}
#cakra-app select.field-input {
    cursor: pointer;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%235a7a65' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
}
#cakra-app textarea.field-input {
    resize: vertical;
    min-height: 90px;
}
#cakra-app .upload-zone {
    border: 2px dashed var(--border);
    border-radius: var(--r-lg);
    padding: 32px;
    text-align: center;
    cursor: pointer;
    transition: all var(--anim);
    background: var(--surface);
}
#cakra-app .upload-zone:hover {
    border-color: var(--green-200);
    background: var(--green-50);
}
#cakra-app .upload-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--green-50);
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
#cakra-app .upload-icon svg {
    width: 22px;
    height: 22px;
    fill: none;
    stroke: var(--green-500);
    stroke-width: 2;
}
#cakra-app .upload-text {
    font-size: 13px;
    color: var(--ink-2);
    font-weight: 500;
}
#cakra-app .upload-hint {
    font-size: 11px;
    color: var(--ink-3);
    margin-top: 4px;
}
#cakra-app .form-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 8px;
    border-top: 1px solid var(--border);
    margin-top: 8px;
}

/* KATEGORI CARD */
#cakra-app .kat-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    transition: box-shadow var(--anim), transform var(--anim);
    cursor: pointer;
    text-decoration: none;
}
#cakra-app .kat-card:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-2px);
}
#cakra-app .kat-head {
    display: flex;
    align-items: center;
    gap: 12px;
}
#cakra-app .kat-icon {
    width: 42px;
    height: 42px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
#cakra-app .kat-icon svg {
    width: 22px;
    height: 22px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}
#cakra-app .kat-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
}
#cakra-app .kat-num {
    font-size: 11px;
    color: var(--ink-3);
}
#cakra-app .kat-bar {
    height: 4px;
    border-radius: 99px;
    background: var(--border);
}
#cakra-app .kat-fill {
    height: 4px;
    border-radius: 99px;
    transition: width 0.5s ease;
}

/* CHART */
#cakra-app .chart-bars {
    display: flex;
    align-items: flex-end;
    gap: 4px;
    height: 60px;
    padding: 0 4px;
}
#cakra-app .chart-bar {
    flex: 1;
    border-radius: 3px 3px 0 0;
    min-width: 8px;
    background: var(--green-200);
    transition: background var(--anim);
}
#cakra-app .chart-bar:hover {
    background: var(--green-500);
}
#cakra-app .chart-bar.active {
    background: var(--green-600);
}
#cakra-app .chart-labels {
    display: flex;
    gap: 4px;
    padding: 4px 4px 0;
}
#cakra-app .chart-lbl {
    flex: 1;
    text-align: center;
    font-size: 10px;
    color: var(--ink-3);
    min-width: 8px;
}

/* BREADCRUMB */
#cakra-app .breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--ink-3);
    margin-bottom: 20px;
}
#cakra-app .breadcrumb a {
    color: var(--green-600);
    text-decoration: none;
    font-weight: 500;
    cursor: pointer;
}
#cakra-app .breadcrumb a:hover { text-decoration: underline; }
#cakra-app .breadcrumb svg {
    width: 12px;
    height: 12px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
}

/* UTILS */
#cakra-app .flex { display: flex; }
#cakra-app .gap-8 { gap: 8px; }
#cakra-app .gap-12 { gap: 12px; }
#cakra-app .ml-auto { margin-left: auto; }
#cakra-app .mt-16 { margin-top: 16px; }
#cakra-app .mt-20 { margin-top: 20px; }
#cakra-app .mb-20 { margin-bottom: 20px; }
#cakra-app .text-muted { color: var(--ink-3); font-size: 12px; }
#cakra-app .text-green { color: var(--green-600); }
#cakra-app .text-gold { color: var(--gold); }
#cakra-app .text-danger { color: var(--danger); }
#cakra-app .fw-600 { font-weight: 600; }
#cakra-app .fw-700 { font-weight: 700; }
#cakra-app .serif { font-family: var(--serif); font-style: italic; }

#cakra-app .empty-state {
    text-align: center;
    padding: 60px 20px;
}
#cakra-app .empty-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--surface);
    border: 1.5px solid var(--border);
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}
#cakra-app .empty-icon svg {
    width: 28px;
    height: 28px;
    fill: none;
    stroke: var(--ink-3);
    stroke-width: 1.5;
}
#cakra-app .empty-text {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink-2);
    margin-bottom: 6px;
}
#cakra-app .empty-sub {
    font-size: 12px;
    color: var(--ink-3);
}

/* FOOTER */
#cakra-app .cakra-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    padding: 18px 28px;
    background: var(--white);
    border-top: 1px solid var(--border);
    margin-top: auto;
}
#cakra-app .footer-text {
    font-size: 12px;
    color: var(--ink-3);
    font-weight: 600;
    letter-spacing: 0.4px;
    text-transform: uppercase;
}
#cakra-app .footer-logo {
    display: inline-flex;
    align-items: center;
    transition: opacity var(--anim), transform var(--anim);
}
#cakra-app .footer-logo:hover {
    opacity: 0.8;
    transform: scale(1.03);
}
#cakra-app .footer-logo img {
    height: 36px;
    width: auto;
    object-fit: contain;
    display: block;
}
</style>
