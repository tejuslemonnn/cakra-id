<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

type TopSuratItem = { name: string; total: number };

const props = defineProps<{
    tahun: number;
    tahunTersedia: number[];
    ringkasan: {
        total: number;
        aktif: number;
        kadaluarsa: number;
        pemohon_unik: number;
    };
    monthly: { labels: string[]; values: number[] };
    perKategori: { vital: number; aktif: number; inaktif: number };
    topSurat: TopSuratItem[][];
}>();

const tahunPilih = ref<number>(props.tahun);
const bulanAktif = ref<number | null>(null);

const monthlyMax = computed(() => Math.max(1, ...props.monthly.values));

const topSuratTampil = computed<TopSuratItem[]>(() => {
    if (bulanAktif.value === null) {
        return aggregateAll();
    }
    return props.topSurat[bulanAktif.value] ?? [];
});

const labelTampil = computed<string>(() => {
    if (bulanAktif.value === null) {
        return `Sepanjang ${props.tahun}`;
    }
    return `${props.monthly.labels[bulanAktif.value]} ${props.tahun}`;
});

const totalKategori = computed(() =>
    Math.max(1, props.perKategori.vital + props.perKategori.aktif + props.perKategori.inaktif),
);

function aggregateAll(): TopSuratItem[] {
    const map = new Map<string, number>();
    props.topSurat.forEach((bulan) => {
        bulan.forEach((item) => {
            map.set(item.name, (map.get(item.name) ?? 0) + item.total);
        });
    });
    return Array.from(map, ([name, total]) => ({ name, total }))
        .sort((a, b) => b.total - a.total)
        .slice(0, 5);
}

watch(tahunPilih, (val) => {
    bulanAktif.value = null;
    router.get('/laporan', { tahun: val }, { preserveState: true, preserveScroll: true, replace: true });
});

function pilihBulan(idx: number) {
    bulanAktif.value = bulanAktif.value === idx ? null : idx;
}

function unduhCsv() {
    window.location.href = `/laporan/export/csv?tahun=${tahunPilih.value}`;
}

function unduhPdf() {
    window.open(`/laporan/export/pdf?tahun=${tahunPilih.value}`, '_blank');
}
</script>

<template>
    <Head title="Statistik & Laporan — CAKRA.ID" />
    <CakraLayout title="Statistik &amp; Laporan" subtitle="Analisis Kearsipan" active="laporan">
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">Statistik &amp; Laporan {{ tahun }}</div>
                <div class="sec-sub">Analisis kearsipan Desa Ceweng — pilih tahun untuk melihat data lain</div>
            </div>
            <div class="flex gap-8">
                <select v-model.number="tahunPilih" class="filter-select">
                    <option v-for="y in tahunTersedia" :key="y" :value="y">Tahun {{ y }}</option>
                </select>
                <button type="button" class="btn-sm btn-outline" @click="unduhCsv">
                    <svg viewBox="0 0 24 24" style="width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 2">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                        <polyline points="7,10 12,15 17,10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    Unduh Excel (CSV)
                </button>
                <button type="button" class="btn-sm btn-green" @click="unduhPdf">
                    <svg viewBox="0 0 24 24" style="width: 13px; height: 13px; fill: none; stroke: white; stroke-width: 2">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <polyline points="14,2 14,8 20,8" />
                    </svg>
                    Unduh PDF
                </button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card c-green">
                <div class="stat-icon c-green"><svg viewBox="0 0 24 24"><polyline points="21,8 21,21 3,21 3,8" /><rect x="1" y="3" width="22" height="5" /></svg></div>
                <div class="stat-num">{{ ringkasan.total }}</div>
                <div class="stat-label">Total Arsip {{ tahun }}</div>
            </div>
            <div class="stat-card c-gold">
                <div class="stat-icon c-gold"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" /><circle cx="9" cy="7" r="4" /></svg></div>
                <div class="stat-num">{{ ringkasan.pemohon_unik }}</div>
                <div class="stat-label">Pemohon Unik</div>
            </div>
            <div class="stat-card c-blue">
                <div class="stat-icon c-blue"><svg viewBox="0 0 24 24"><polyline points="20,6 9,17 4,12" /></svg></div>
                <div class="stat-num">{{ ringkasan.aktif }}</div>
                <div class="stat-label">Status Aktif</div>
            </div>
            <div class="stat-card c-red">
                <div class="stat-icon c-red"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" /></svg></div>
                <div class="stat-num">{{ ringkasan.kadaluarsa }}</div>
                <div class="stat-label">Kadaluarsa</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <div class="sec-head">
                    <div>
                        <div class="sec-title">Arsip per Bulan ({{ tahun }})</div>
                        <div class="sec-sub">
                            Klik salah satu bulan untuk melihat jenis surat terpopuler bulan tsb.
                            <span v-if="bulanAktif !== null" style="color: var(--green-700); font-weight: 600">
                                · <a href="#" @click.prevent="bulanAktif = null">reset</a>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="chart-bars">
                    <button
                        v-for="(value, idx) in monthly.values"
                        :key="idx"
                        type="button"
                        class="chart-bar-btn"
                        :class="{ active: bulanAktif === idx }"
                        :style="{ height: value ? (value / monthlyMax) * 100 + '%' : '4px' }"
                        :title="`${monthly.labels[idx]}: ${value} arsip`"
                        @click="pilihBulan(idx)"
                    />
                </div>
                <div class="chart-labels">
                    <div
                        v-for="(label, idx) in monthly.labels"
                        :key="idx"
                        class="chart-lbl"
                        :class="{ active: bulanAktif === idx }"
                    >
                        {{ label }}
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="sec-head">
                    <div>
                        <div class="sec-title">Jenis Surat Terpopuler</div>
                        <div class="sec-sub">{{ labelTampil }}</div>
                    </div>
                </div>
                <div v-if="topSuratTampil.length === 0" class="empty-state" style="padding: 30px 16px">
                    <div class="empty-text">Tidak ada data</div>
                    <div class="empty-sub">Belum ada arsip pada periode ini.</div>
                </div>
                <div v-else>
                    <div v-for="item in topSuratTampil" :key="item.name" class="prog-wrap">
                        <div class="prog-label">
                            <span>{{ item.name }}</span>
                            <span class="fw-600 text-green">{{ item.total }}</span>
                        </div>
                        <div class="prog-bar">
                            <div
                                class="prog-fill"
                                :style="{
                                    width: Math.round((item.total / Math.max(1, topSuratTampil[0].total)) * 100) + '%',
                                    background: 'var(--green-400)',
                                }"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-20">
            <div class="sec-head"><div class="sec-title">Ringkasan per Kategori</div></div>
            <div class="grid-3" style="margin-top: 8px">
                <div>
                    <div class="prog-label"><span>Arsip Vital</span><span class="fw-600 text-danger">{{ perKategori.vital }}</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.vital / totalKategori) * 100 + '%', background: 'var(--danger)' }" /></div>
                </div>
                <div>
                    <div class="prog-label"><span>Arsip Aktif</span><span class="fw-600 text-green">{{ perKategori.aktif }}</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.aktif / totalKategori) * 100 + '%', background: 'var(--green-500)' }" /></div>
                </div>
                <div>
                    <div class="prog-label"><span>Arsip Inaktif</span><span class="fw-600" style="color: var(--info)">{{ perKategori.inaktif }}</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.inaktif / totalKategori) * 100 + '%', background: 'var(--info)' }" /></div>
                </div>
            </div>
        </div>
    </CakraLayout>
</template>

<style scoped>
.chart-bar-btn {
    flex: 1;
    border-radius: 3px 3px 0 0;
    min-width: 8px;
    background: var(--green-200);
    transition: background 0.2s ease, transform 0.15s ease;
    cursor: pointer;
    border: none;
    padding: 0;
}
.chart-bar-btn:hover {
    background: var(--green-500);
    transform: scaleY(1.04);
}
.chart-bar-btn.active {
    background: var(--green-700);
}
.chart-lbl.active {
    color: var(--green-700);
    font-weight: 700;
}
</style>
