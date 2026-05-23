<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

type Arsip = {
    id: number;
    nomor_arsip: string;
    jenis: string;
    kategori: string;
    status: string;
    pemohon_nama: string;
    pemohon_nik: string | null;
    pemohon_telp: string | null;
    pemohon_alamat: string | null;
    pemohon_rt: string | null;
    pemohon_rw: string | null;
    keperluan: string | null;
    petugas: string;
    catatan: string | null;
    tanggal_pembuatan: string;
    masa_berlaku: string | null;
    aktif_until: string | null;
    inaktif_until: string | null;
    file_path: string | null;
    file_name: string | null;
    file_size: number | null;
    file_mime: string | null;
    created_at: string;
    updated_at: string;
};

const props = defineProps<{ arsip: Arsip }>();

const statusBadgeMap: Record<string, string> = {
    Aktif: 'badge-green',
    Kadaluarsa: 'badge-red',
};

const fileExt = computed(() => {
    if (!props.arsip.file_name) return 'FILE';
    const dot = props.arsip.file_name.lastIndexOf('.');
    return dot >= 0 ? props.arsip.file_name.slice(dot + 1).toUpperCase() : 'FILE';
});

function formatTanggal(value: string | null): string {
    if (!value) return '-';
    return new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(value));
}

function formatBytes(bytes: number | null): string {
    if (!bytes) return '-';
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

function hapus() {
    if (!confirm(`Hapus arsip ${props.arsip.nomor_arsip}? Tindakan ini tidak dapat dibatalkan.`)) return;
    router.delete(`/arsip/${props.arsip.id}`);
}
</script>

<template>
    <Head :title="`${arsip.nomor_arsip} — CAKRA.ID`" />
    <CakraLayout title="Detail Arsip" subtitle="Informasi Dokumen" active="detail">
        <div class="breadcrumb">
            <Link href="/arsip">Arsip Dinamis</Link>
            <svg viewBox="0 0 24 24"><polyline points="9,18 15,12 9,6" /></svg>
            <span>{{ arsip.nomor_arsip }}</span>
        </div>

        <div class="detail-header">
            <div class="detail-badge">
                <svg viewBox="0 0 24 24" style="width: 11px; height: 11px; fill: none; stroke: currentColor; stroke-width: 2">
                    <polyline points="21,8 21,21 3,21 3,8" />
                    <rect x="1" y="3" width="22" height="5" />
                </svg>
                Arsip Dinamis — Layanan Masyarakat
            </div>
            <div class="detail-title">{{ arsip.jenis }}</div>
            <div class="detail-meta">
                <span>
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" /><line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" /></svg>
                    {{ formatTanggal(arsip.tanggal_pembuatan) }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                    {{ arsip.pemohon_nama }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" /><circle cx="12" cy="10" r="3" /></svg>
                    Desa Ceweng, Kec. Diwek
                </span>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <div class="info-key">No. Arsip</div>
                <div class="info-val" style="font-family: monospace; color: var(--green-700)">{{ arsip.nomor_arsip }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Kategori</div>
                <div class="info-val">{{ arsip.kategori }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Status</div>
                <div class="info-val"><span class="badge" :class="statusBadgeMap[arsip.status] || 'badge-gray'">{{ arsip.status }}</span></div>
            </div>
            <div class="info-box">
                <div class="info-key">NIK Pemohon</div>
                <div class="info-val" style="font-family: monospace">{{ arsip.pemohon_nik || '-' }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Petugas</div>
                <div class="info-val">{{ arsip.petugas }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Masa Berlaku</div>
                <div class="info-val">{{ arsip.kategori === 'Arsip Vital' ? 'Permanen' : formatTanggal(arsip.masa_berlaku) }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Aktif Hingga</div>
                <div class="info-val">{{ arsip.kategori === 'Arsip Vital' ? 'Permanen' : formatTanggal(arsip.aktif_until) }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Inaktif Hingga (Kadaluarsa)</div>
                <div class="info-val">{{ arsip.kategori === 'Arsip Vital' ? 'Permanen' : formatTanggal(arsip.inaktif_until) }}</div>
            </div>
            <div class="info-box">
                <div class="info-key">Keperluan</div>
                <div class="info-val">{{ arsip.keperluan || '-' }}</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="doc-preview">
                <div class="doc-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                        <polyline points="14,2 14,8 20,8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                    </svg>
                    <div class="doc-ext">{{ fileExt }}</div>
                </div>
                <div style="flex: 1">
                    <div class="doc-name">{{ arsip.file_name || 'Belum ada berkas terunggah' }}</div>
                    <div class="doc-size">
                        <template v-if="arsip.file_path">Ukuran: {{ formatBytes(arsip.file_size) }} · Diunggah {{ formatTanggal(arsip.created_at) }}</template>
                        <template v-else>Lampirkan berkas saat menambah arsip baru.</template>
                    </div>
                    <div class="doc-btns">
                        <a
                            v-if="arsip.file_path"
                            :href="`/arsip/${arsip.id}/download`"
                            class="btn-sm btn-green"
                        >
                            <svg viewBox="0 0 24 24" style="width: 12px; height: 12px; fill: none; stroke: white; stroke-width: 2">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                                <polyline points="7,10 12,15 17,10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Unduh Berkas
                        </a>
                        <button v-else class="btn-sm btn-outline" disabled>Tidak ada berkas</button>
                    </div>
                </div>
            </div>

            <div class="card" style="display: flex; flex-direction: column; gap: 12px">
                <div class="sec-title" style="font-size: 14px">Catatan &amp; Lifecycle</div>
                <div style="padding: 12px; background: var(--surface); border-radius: var(--r-md); font-size: 12px; color: var(--ink-2); line-height: 1.6">
                    {{ arsip.catatan || 'Tidak ada catatan.' }}
                </div>

                <div style="padding: 12px; background: var(--green-50); border-left: 3px solid var(--green-500); border-radius: var(--r-md); font-size: 11px; color: var(--ink-2); line-height: 1.7">
                    <strong>Aturan retensi:</strong><br />
                    • Arsip Aktif: 2 tahun sejak tanggal pembuatan<br />
                    • Setelah itu otomatis menjadi <strong>Arsip Inaktif</strong> selama 3 tahun<br />
                    • Setelah 5 tahun total → status <strong>Kadaluarsa</strong><br />
                    • Arsip Vital tersimpan permanen
                </div>

                <div style="margin-top: auto; display: flex; gap: 8px">
                    <button class="btn-sm" style="color: var(--danger); border: 1.5px solid #fdecea; background: none; padding: 7px 14px; border-radius: var(--r-sm); font-size: 12px; font-weight: 600; cursor: pointer" @click="hapus">
                        Hapus Arsip
                    </button>
                </div>
            </div>
        </div>
    </CakraLayout>
</template>
