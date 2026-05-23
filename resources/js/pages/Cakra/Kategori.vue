<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Kategori Arsip — CAKRA.ID" />
    <CakraLayout title="Kategori Arsip" subtitle="Klasifikasi Dokumen" active="kategori">
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">Kelola Kategori Arsip</div>
                <div class="sec-sub">Klasifikasi arsip berdasarkan nilai guna dan masa retensi</div>
            </div>
        </div>

        <div class="grid-3">
            <Link href="/arsip?kategori=Arsip Vital" class="kat-card" style="border-top: 3px solid var(--danger)">
                <div class="kat-head">
                    <div class="kat-icon" style="background: #fdecea; color: var(--danger)">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </div>
                    <div>
                        <div class="kat-name">Arsip Vital</div>
                        <div class="kat-num">Dokumen permanen</div>
                    </div>
                </div>
                <div class="kat-bar"><div class="kat-fill" style="width: 28%; background: var(--danger)" /></div>
                <div style="font-size: 11px; color: var(--ink-3)">Dokumen permanen bernilai tinggi — tidak dapat dimusnahkan.</div>
                <div style="font-size: 10px; color: var(--danger); font-weight: 600; margin-top: 2px">Retensi: Permanen</div>
            </Link>

            <Link href="/arsip?kategori=Arsip Aktif" class="kat-card" style="border-top: 3px solid var(--green-500)">
                <div class="kat-head">
                    <div class="kat-icon" style="background: var(--green-50); color: var(--green-600)">
                        <svg viewBox="0 0 24 24">
                            <polyline points="21,8 21,21 3,21 3,8" />
                            <rect x="1" y="3" width="22" height="5" />
                            <line x1="10" y1="12" x2="14" y2="12" />
                        </svg>
                    </div>
                    <div>
                        <div class="kat-name">Arsip Aktif</div>
                        <div class="kat-num">Operasional berjalan</div>
                    </div>
                </div>
                <div class="kat-bar"><div class="kat-fill" style="width: 60%; background: var(--green-500)" /></div>
                <div style="font-size: 11px; color: var(--ink-3)">Dokumen yang masih digunakan secara langsung dalam kegiatan operasional.</div>
                <div style="font-size: 10px; color: var(--green-600); font-weight: 600; margin-top: 2px">Retensi: 2 Tahun</div>
            </Link>

            <Link href="/arsip?kategori=Arsip Inaktif" class="kat-card" style="border-top: 3px solid var(--info)">
                <div class="kat-head">
                    <div class="kat-icon" style="background: #e8f2fb; color: var(--info)">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z" />
                            <line x1="12" y1="11" x2="12" y2="17" />
                            <line x1="9" y1="14" x2="15" y2="14" />
                        </svg>
                    </div>
                    <div>
                        <div class="kat-name">Arsip Inaktif</div>
                        <div class="kat-num">Referensi simpan</div>
                    </div>
                </div>
                <div class="kat-bar"><div class="kat-fill" style="width: 80%; background: var(--info)" /></div>
                <div style="font-size: 11px; color: var(--ink-3)">Dokumen yang sudah tidak digunakan secara langsung namun masih disimpan.</div>
                <div style="font-size: 10px; color: var(--info); font-weight: 600; margin-top: 2px">Retensi: 3 Tahun</div>
            </Link>
        </div>

        <div class="card mt-20">
            <div class="sec-head"><div class="sec-title">Panduan Klasifikasi &amp; Siklus Retensi</div></div>
            <div class="grid-3" style="margin-top: 8px; gap: 20px">
                <div style="padding: 16px; background: #fdecea; border-radius: var(--r-md); border-left: 4px solid var(--danger)">
                    <div style="font-size: 13px; font-weight: 700; color: var(--danger); margin-bottom: 6px">🔴 Arsip Vital</div>
                    <div style="font-size: 12px; color: var(--ink-2); line-height: 1.6">
                        Arsip yang keberadaannya merupakan persyaratan dasar bagi kelangsungan operasional organisasi.
                        Tidak dapat digantikan dan tidak boleh dimusnahkan.<br /><br />
                        <strong>Contoh:</strong> Surat Tanah, Akta, APBDes, Peraturan Desa.
                    </div>
                </div>
                <div style="padding: 16px; background: var(--green-50); border-radius: var(--r-md); border-left: 4px solid var(--green-500)">
                    <div style="font-size: 13px; font-weight: 700; color: var(--green-700); margin-bottom: 6px">🟢 Arsip Aktif</div>
                    <div style="font-size: 12px; color: var(--ink-2); line-height: 1.6">
                        Arsip yang masih dipergunakan secara langsung. Frekuensi penggunaan tinggi dan disimpan di unit pengolah.
                        Setelah <strong>2 tahun</strong> otomatis berpindah menjadi Inaktif.<br /><br />
                        <strong>Contoh:</strong> Surat Pengantar KTP, Domisili, Keterangan Tidak Mampu.
                    </div>
                </div>
                <div style="padding: 16px; background: #e8f2fb; border-radius: var(--r-md); border-left: 4px solid var(--info)">
                    <div style="font-size: 13px; font-weight: 700; color: #134d7a; margin-bottom: 6px">🔵 Arsip Inaktif</div>
                    <div style="font-size: 12px; color: var(--ink-2); line-height: 1.6">
                        Arsip yang sudah tidak digunakan langsung namun disimpan untuk referensi.
                        Setelah <strong>3 tahun</strong> berstatus Inaktif → <strong>Kadaluarsa</strong>.<br /><br />
                        <strong>Total siklus hidup:</strong> 5 tahun (2 aktif + 3 inaktif).
                    </div>
                </div>
            </div>

            <div style="margin-top: 24px; padding: 16px; background: var(--surface); border-radius: var(--r-md); border: 1px solid var(--border)">
                <div style="font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 8px">📋 Jadwal Retensi Arsip (JRA) CAKRA.ID</div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 12px; font-size: 12px; color: var(--ink-2)">
                    <div>
                        <div class="info-key" style="margin-bottom: 4px">Tahun 0–2</div>
                        <span class="cat-tag cat-aktif">Arsip Aktif</span>
                    </div>
                    <div>
                        <div class="info-key" style="margin-bottom: 4px">Tahun 2–5</div>
                        <span class="cat-tag cat-inaktif">Arsip Inaktif</span>
                    </div>
                    <div>
                        <div class="info-key" style="margin-bottom: 4px">Tahun 5+</div>
                        <span class="badge badge-red">Kadaluarsa</span>
                    </div>
                    <div>
                        <div class="info-key" style="margin-bottom: 4px">Vital</div>
                        <span class="cat-tag cat-vital">Permanen</span>
                    </div>
                </div>
            </div>
        </div>
    </CakraLayout>
</template>
