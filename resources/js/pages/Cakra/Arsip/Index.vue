<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

type Arsip = {
    id: number;
    nomor_arsip: string;
    jenis: string;
    pemohon_nama: string;
    kategori: string;
    tanggal_pembuatan: string;
    aktif_until: string | null;
    inaktif_until: string | null;
    file_path: string | null;
};

type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
};

type SortableColumn =
    | 'nomor_arsip'
    | 'jenis'
    | 'pemohon_nama'
    | 'kategori'
    | 'tanggal_pembuatan';
type SortDir = 'asc' | 'desc';

const props = defineProps<{
    arsips: Paginated<Arsip>;
    filters: { q?: string; kategori?: string; tahun?: string };
    sort: { column: SortableColumn; dir: SortDir };
    stats: {
        total: number;
        per_kategori: Record<string, number>;
    };
}>();

const q = ref(props.filters.q ?? '');
const kategori = ref(props.filters.kategori ?? '');
const tahun = ref(props.filters.tahun ?? '');

const catMap: Record<string, string> = {
    'Arsip Vital': 'cat-vital',
    'Arsip Aktif': 'cat-aktif',
    'Arsip Inaktif': 'cat-inaktif',
};

function applyFilters(
    overrides: Partial<{ sort: SortableColumn; dir: SortDir }> = {},
) {
    router.get(
        '/arsip',
        {
            q: q.value || undefined,
            kategori: kategori.value || undefined,
            tahun: tahun.value || undefined,
            sort: overrides.sort ?? props.sort.column,
            dir: overrides.dir ?? props.sort.dir,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function sortBy(column: SortableColumn) {
    const nextDir: SortDir =
        props.sort.column === column
            ? props.sort.dir === 'asc'
                ? 'desc'
                : 'asc'
            : 'asc';
    applyFilters({ sort: column, dir: nextDir });
}

function sortIcon(column: SortableColumn): string {
    if (props.sort.column !== column) {
        return '↕';
    }

    return props.sort.dir === 'asc' ? '↑' : '↓';
}

let timer: ReturnType<typeof setTimeout>;
watch(q, () => {
    clearTimeout(timer);
    timer = setTimeout(() => applyFilters(), 350);
});
watch([kategori, tahun], () => applyFilters());

type LifecycleStatus = { label: string; cls: string };

function lifecycleStatus(a: Arsip): LifecycleStatus {
    if (!a.aktif_until) {
        return { label: 'Permanen', cls: 'cat-vital' };
    }

    const today = new Date().setHours(0, 0, 0, 0);
    const aktifUntil = new Date(a.aktif_until).getTime();
    const inaktifUntil = a.inaktif_until ? new Date(a.inaktif_until).getTime() : null;

    if (inaktifUntil && today > inaktifUntil) {
        return { label: 'Kadaluarsa', cls: 'status-kadaluarsa' };
    }

    if (today > aktifUntil) {
        return { label: 'Inaktif', cls: 'status-inaktif' };
    }

    return { label: 'Aktif', cls: 'status-aktif' };
}

function formatTanggal(value: string): string {
    if (!value) return '-';
    const date = new Date(value);
    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(date);
}
</script>

<template>
    <Head title="Arsip Dinamis — CAKRA.ID" />
    <CakraLayout
        title="Arsip Dinamis"
        subtitle="Layanan Masyarakat"
        active="arsip"
    >
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">
                    Arsip Dinamis
                </div>
                <div class="sec-sub">
                    Layanan Masyarakat Desa Ceweng — {{ stats.total }} dokumen
                    terdaftar
                </div>
            </div>
            <div class="flex gap-8">
                <Link href="/arsip/create" class="btn-sm btn-green">
                    <svg
                        viewBox="0 0 24 24"
                        style="
                            width: 13px;
                            height: 13px;
                            fill: none;
                            stroke: white;
                            stroke-width: 2.5;
                        "
                    >
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Tambah Arsip
                </Link>
            </div>
        </div>

        <div class="filter-bar">
            <div class="filter-input" style="flex: 2">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input
                    v-model="q"
                    type="text"
                    placeholder="Cari nomor arsip, nama pemohon, atau jenis surat..."
                />
            </div>
            <select v-model="kategori" class="filter-select">
                <option value="">Semua Kategori</option>
                <option value="Arsip Vital">Arsip Vital</option>
                <option value="Arsip Aktif">Arsip Aktif</option>
                <option value="Arsip Inaktif">Arsip Inaktif</option>
            </select>
            <select v-model="tahun" class="filter-select">
                <option value="">Semua Tahun</option>
                <option
                    v-for="year in [2026, 2025, 2024, 2023, 2022, 2021, 2020]"
                    :key="year"
                    :value="year"
                >
                    {{ year }}
                </option>
            </select>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th
                            class="th-sort"
                            :class="{
                                'th-sort-active': sort.column === 'nomor_arsip',
                            }"
                            @click="sortBy('nomor_arsip')"
                        >
                            <span>No. Arsip</span
                            ><span class="sort-ico">{{
                                sortIcon('nomor_arsip')
                            }}</span>
                        </th>
                        <th
                            class="th-sort"
                            :class="{
                                'th-sort-active': sort.column === 'jenis',
                            }"
                            @click="sortBy('jenis')"
                        >
                            <span>Jenis Surat / Dokumen</span
                            ><span class="sort-ico">{{
                                sortIcon('jenis')
                            }}</span>
                        </th>
                        <th
                            class="th-sort"
                            :class="{
                                'th-sort-active':
                                    sort.column === 'pemohon_nama',
                            }"
                            @click="sortBy('pemohon_nama')"
                        >
                            <span>Pemohon</span
                            ><span class="sort-ico">{{
                                sortIcon('pemohon_nama')
                            }}</span>
                        </th>
                        <th
                            class="th-sort"
                            :class="{
                                'th-sort-active': sort.column === 'kategori',
                            }"
                            @click="sortBy('kategori')"
                        >
                            <span>Kategori</span
                            ><span class="sort-ico">{{
                                sortIcon('kategori')
                            }}</span>
                        </th>
                        <th>Status</th>
                        <th
                            class="th-sort"
                            :class="{
                                'th-sort-active':
                                    sort.column === 'tanggal_pembuatan',
                            }"
                            @click="sortBy('tanggal_pembuatan')"
                        >
                            <span>Tanggal</span
                            ><span class="sort-ico">{{
                                sortIcon('tanggal_pembuatan')
                            }}</span>
                        </th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="arsips.data.length === 0">
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24">
                                        <polyline
                                            points="21,8 21,21 3,21 3,8"
                                        />
                                        <rect
                                            x="1"
                                            y="3"
                                            width="22"
                                            height="5"
                                        />
                                    </svg>
                                </div>
                                <div class="empty-text">Belum ada arsip</div>
                                <div class="empty-sub">
                                    Tambah arsip baru atau ubah filter
                                    pencarian.
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr v-for="a in arsips.data" :key="a.id">
                        <td
                            class="bold"
                            style="
                                font-family: monospace;
                                font-size: 12px;
                                color: var(--green-700);
                            "
                        >
                            {{ a.nomor_arsip }}
                        </td>
                        <td class="bold">{{ a.jenis }}</td>
                        <td>{{ a.pemohon_nama }}</td>
                        <td>
                            <span
                                class="cat-tag"
                                :class="catMap[a.kategori] || ''"
                                >{{ a.kategori }}</span
                            >
                        </td>
                        <td>
                            <span class="status-tag" :class="lifecycleStatus(a).cls">
                                {{ lifecycleStatus(a).label }}
                            </span>
                        </td>
                        <td>{{ formatTanggal(a.tanggal_pembuatan) }}</td>
                        <td>
                            <div class="flex gap-8">
                                <Link
                                    :href="`/arsip/${a.id}`"
                                    class="btn-sm btn-outline"
                                    style="padding: 5px 10px"
                                    >Detail</Link
                                >
                                <a
                                    v-if="a.file_path"
                                    :href="`/arsip/${a.id}/download`"
                                    class="btn-sm btn-outline"
                                    style="padding: 5px 10px"
                                    title="Unduh berkas"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        style="
                                            width: 11px;
                                            height: 11px;
                                            fill: none;
                                            stroke: currentColor;
                                            stroke-width: 2;
                                        "
                                    >
                                        <path
                                            d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"
                                        />
                                        <polyline points="7,10 12,15 17,10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div
            style="
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: 16px;
            "
        >
            <div class="text-muted">
                Menampilkan
                <span style="font-weight: 600; color: var(--ink)"
                    >{{ arsips.from ?? 0 }}–{{ arsips.to ?? 0 }}</span
                >
                dari {{ arsips.total }} arsip
            </div>
            <div class="flex gap-8">
                <Link
                    v-for="link in arsips.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    class="btn-sm btn-outline"
                    :style="
                        link.active
                            ? {
                                  background: 'var(--green-50)',
                                  borderColor: 'var(--green-200)',
                                  color: 'var(--green-700)',
                              }
                            : {}
                    "
                    preserve-state
                    preserve-scroll
                    v-html="link.label"
                />
            </div>
        </div>
    </CakraLayout>
</template>

<style scoped>
.th-sort {
    cursor: pointer;
    user-select: none;
    white-space: nowrap;
    transition:
        color 0.15s ease,
        background 0.15s ease;
}
.th-sort:hover {
    color: var(--green-700);
    background: var(--green-50);
}
.th-sort-active {
    color: var(--green-700);
}
.sort-ico {
    display: inline-block;
    margin-left: 6px;
    font-size: 11px;
    opacity: 0.6;
}
.th-sort-active .sort-ico {
    opacity: 1;
    font-weight: 700;
}
.status-tag {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.status-aktif {
    background: #eef9f3;
    color: #1a4f30;
}
.status-inaktif {
    background: #e8f4fb;
    color: #134d7a;
}
.status-kadaluarsa {
    background: #fdecea;
    color: #8b1e1e;
}
</style>
