<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

type RecentArsip = {
    id: number;
    nomor_arsip: string;
    jenis: string;
    pemohon_nama: string;
    tanggal_pembuatan: string;
    status: string;
    kategori: string;
};

const props = defineProps<{
    stats: {
        total: number;
        baru_bulan_ini: number;
        aktif: number;
        kadaluarsa: number;
        pemohon: number;
    };
    perKategori: { vital: number; aktif: number; inaktif: number };
    recent: RecentArsip[];
    monthlyChart: { labels: string[]; values: number[] };
    tahunSekarang: number;
}>();

const totalKategori = computed(() =>
    Math.max(1, props.perKategori.vital + props.perKategori.aktif + props.perKategori.inaktif),
);

const statusBadgeMap: Record<string, string> = {
    Aktif: 'badge-green',
    Kadaluarsa: 'badge-red',
};

const monthlyMax = computed(() => Math.max(1, ...props.monthlyChart.values));

function formatTanggal(value: string): string {
    if (!value) return '-';
    const date = new Date(value);
    return new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).format(date);
}
</script>

<template>
    <Head title="Dasbor — CAKRA.ID" />
    <CakraLayout title="Dasbor" subtitle="Ringkasan Kearsipan" active="dashboard">
        <div class="stats-grid">
            <div class="stat-card c-green">
                <div class="stat-icon c-green">
                    <svg viewBox="0 0 24 24">
                        <polyline points="21,8 21,21 3,21 3,8" />
                        <rect x="1" y="3" width="22" height="5" />
                    </svg>
                </div>
                <div class="stat-num">{{ stats.total }}</div>
                <div class="stat-label">Total Arsip</div>
                <div class="stat-trend up">↑ {{ stats.baru_bulan_ini }} arsip bulan ini</div>
            </div>
            <div class="stat-card c-gold">
                <div class="stat-icon c-gold">
                    <svg viewBox="0 0 24 24">
                        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                    </svg>
                </div>
                <div class="stat-num">{{ stats.pemohon }}</div>
                <div class="stat-label">Total Pemohon</div>
                <div class="stat-trend up">Unik tercatat</div>
            </div>
            <div class="stat-card c-blue">
                <div class="stat-icon c-blue">
                    <svg viewBox="0 0 24 24">
                        <polyline points="20,6 9,17 4,12" />
                    </svg>
                </div>
                <div class="stat-num">{{ stats.aktif }}</div>
                <div class="stat-label">Berstatus Aktif</div>
                <div class="stat-trend up">Sedang berlaku</div>
            </div>
            <div class="stat-card c-red">
                <div class="stat-icon c-red">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
                <div class="stat-num">{{ stats.kadaluarsa }}</div>
                <div class="stat-label">Arsip Kadaluarsa</div>
                <div class="stat-trend warn">Perlu pembaruan</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <div class="sec-head">
                    <div>
                        <div class="sec-title">Arsip Masuk Terbaru</div>
                        <div class="sec-sub">5 arsip terakhir</div>
                    </div>
                    <Link href="/arsip" class="btn-sm btn-outline">Lihat Semua</Link>
                </div>
                <div v-if="recent.length === 0" class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 24 24"><polyline points="21,8 21,21 3,21 3,8" /><rect x="1" y="3" width="22" height="5" /></svg>
                    </div>
                    <div class="empty-text">Belum ada arsip</div>
                    <div class="empty-sub">Tambahkan arsip baru untuk mulai mencatat.</div>
                </div>
                <Link
                    v-for="item in recent"
                    :key="item.id"
                    :href="`/arsip/${item.id}`"
                    class="activity-item"
                    style="text-decoration: none; cursor: pointer"
                >
                    <div class="act-icon add">
                        <svg viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                            <polyline points="14,2 14,8 20,8" />
                        </svg>
                    </div>
                    <div style="flex: 1">
                        <div class="act-text"><strong>{{ item.jenis }}</strong></div>
                        <div class="act-time">{{ item.pemohon_nama }} · {{ formatTanggal(item.tanggal_pembuatan) }}</div>
                    </div>
                    <span class="badge" :class="statusBadgeMap[item.status] || 'badge-gray'">{{ item.status }}</span>
                </Link>
            </div>

            <div class="card">
                <div class="sec-head">
                    <div>
                        <div class="sec-title">Distribusi Kategori</div>
                        <div class="sec-sub">Pembagian arsip aktif</div>
                    </div>
                </div>
                <div class="prog-wrap">
                    <div class="prog-label"><span>Arsip Vital</span><span class="fw-600 text-danger">{{ perKategori.vital }} berkas</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.vital / totalKategori) * 100 + '%', background: 'var(--danger)' }" /></div>
                </div>
                <div class="prog-wrap">
                    <div class="prog-label"><span>Arsip Aktif</span><span class="fw-600 text-green">{{ perKategori.aktif }} berkas</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.aktif / totalKategori) * 100 + '%', background: 'var(--green-500)' }" /></div>
                </div>
                <div class="prog-wrap">
                    <div class="prog-label"><span>Arsip Inaktif</span><span class="fw-600" style="color: var(--info)">{{ perKategori.inaktif }} berkas</span></div>
                    <div class="prog-bar"><div class="prog-fill" :style="{ width: (perKategori.inaktif / totalKategori) * 100 + '%', background: 'var(--info)' }" /></div>
                </div>

                <div style="margin-top: 18px; padding: 12px; background: var(--green-50); border-radius: var(--r-md); border-left: 3px solid var(--green-500); font-size: 12px; color: var(--ink-2); line-height: 1.6">
                    <strong>Retensi Arsip:</strong> Aktif 2 tahun → Inaktif 3 tahun → Kadaluarsa.
                    Arsip vital tersimpan permanen.
                </div>
            </div>
        </div>

        <div class="card mt-20">
            <div class="sec-head">
                <div>
                    <div class="sec-title">Arsip per Bulan ({{ tahunSekarang }})</div>
                    <div class="sec-sub">Distribusi bulanan arsip masuk</div>
                </div>
            </div>
            <div class="chart-bars">
                <div
                    v-for="(value, idx) in monthlyChart.values"
                    :key="idx"
                    class="chart-bar"
                    :style="{ height: value ? (value / monthlyMax) * 100 + '%' : '4px' }"
                    :title="`${monthlyChart.labels[idx]}: ${value} arsip`"
                />
            </div>
            <div class="chart-labels">
                <div v-for="(label, idx) in monthlyChart.labels" :key="idx" class="chart-lbl">{{ label }}</div>
            </div>
        </div>
    </CakraLayout>
</template>
