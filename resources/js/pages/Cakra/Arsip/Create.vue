<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps<{
    nextNomor: string;
    petugasList: string[];
}>();

const JENIS_OPSI = [
    'Surat Keterangan Domisili',
    'Surat Keterangan Penghasilan',
    'Surat Keterangan Tidak Mampu',
    'Surat Pengantar KTP',
    'Surat Pengantar Kartu Keluarga',
    'Surat Keterangan Kelahiran',
    'Surat Keterangan Kematian',
    'Surat Pengantar Nikah',
    'Surat Keterangan Usaha',
    'Surat Pengantar SKCK',
    'Surat Tanah / Girik',
];

const KEPERLUAN_OPSI = [
    'Pengajuan Beasiswa',
    'Lamaran Kerja',
    'Administrasi Bank',
    'Keperluan Sekolah',
    'Pengajuan Bansos',
];

const todayStr = new Date().toISOString().slice(0, 10);
const defaultBerlaku = new Date();
defaultBerlaku.setFullYear(defaultBerlaku.getFullYear() + 1);

const jenisChoice = ref<string>('');
const jenisCustom = ref<string>('');
const keperluanChoice = ref<string>(KEPERLUAN_OPSI[0]);
const keperluanCustom = ref<string>('');

const form = useForm({
    nomor_arsip: props.nextNomor,
    jenis: '',
    kategori: '',
    status: 'Aktif',
    tanggal_pembuatan: todayStr,
    masa_berlaku: defaultBerlaku.toISOString().slice(0, 10),
    catatan: '',
    pemohon_nama: '',
    pemohon_nik: '',
    pemohon_telp: '',
    pemohon_alamat: '',
    pemohon_rt: 'RT 001',
    pemohon_rw: 'RW 001',
    keperluan: KEPERLUAN_OPSI[0],
    petugas: props.petugasList[0] ?? '',
    file: null as File | null,
});

const filePreview = ref<{ name: string; size: number } | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

const jenisIsCustom = computed(() => jenisChoice.value === '__custom__');
const keperluanIsCustom = computed(() => keperluanChoice.value === '__custom__');

function syncJenis() {
    form.jenis = jenisIsCustom.value ? jenisCustom.value : jenisChoice.value;
}
function syncKeperluan() {
    form.keperluan = keperluanIsCustom.value ? keperluanCustom.value : keperluanChoice.value;
}

function onFileChange(event: Event) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] ?? null;
    form.file = file;
    filePreview.value = file ? { name: file.name, size: file.size } : null;
}

function pickFile() {
    fileInput.value?.click();
}

function submit() {
    syncJenis();
    syncKeperluan();
    form.post('/arsip', { forceFormData: true });
}

function formatBytes(bytes: number): string {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}
</script>

<template>
    <Head title="Tambah Arsip — CAKRA.ID" />
    <CakraLayout title="Tambah Arsip" subtitle="Formulir Pencatatan Baru" active="tambah">
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">Tambah Arsip Baru</div>
                <div class="sec-sub">Formulir pencatatan arsip dinamis layanan masyarakat</div>
            </div>
            <Link href="/arsip" class="btn-sm btn-outline">← Kembali</Link>
        </div>

        <form @submit.prevent="submit">
            <div class="grid-2" style="align-items: start">
                <div>
                    <div class="card" style="margin-bottom: 20px">
                        <div class="sec-title" style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border)">Informasi Dokumen</div>

                        <div class="form-row">
                            <div>
                                <label class="field-label">Nomor Arsip</label>
                                <input
                                    v-model="form.nomor_arsip"
                                    class="field-input"
                                    type="text"
                                    placeholder="Contoh: ARK/2026/DS-100"
                                    style="font-family: monospace"
                                />
                                <div v-if="form.errors.nomor_arsip" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.nomor_arsip }}</div>
                                <div v-else style="color: var(--ink-3); font-size: 11px; margin-top: 4px">
                                    Saran otomatis: <strong>{{ props.nextNomor }}</strong> · ketik manual untuk override.
                                </div>
                            </div>
                            <div>
                                <label class="field-label">Tanggal Pembuatan</label>
                                <input v-model="form.tanggal_pembuatan" class="field-input" type="date" />
                                <div v-if="form.errors.tanggal_pembuatan" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.tanggal_pembuatan }}</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label class="field-label">Jenis Surat / Dokumen</label>
                                <select v-model="jenisChoice" class="field-input" @change="syncJenis">
                                    <option value="">-- Pilih Jenis --</option>
                                    <option v-for="j in JENIS_OPSI" :key="j" :value="j">{{ j }}</option>
                                    <option value="__custom__">Lainnya</option>
                                </select>
                                <input
                                    v-if="jenisIsCustom"
                                    v-model="jenisCustom"
                                    type="text"
                                    class="field-input"
                                    placeholder="Tulis jenis surat / dokumen"
                                    style="margin-top: 8px"
                                    @input="syncJenis"
                                />
                                <div v-if="form.errors.jenis" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.jenis }}</div>
                            </div>
                            <div>
                                <label class="field-label">Kategori</label>
                                <select v-model="form.kategori" class="field-input">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option>Arsip Vital</option>
                                    <option>Arsip Aktif</option>
                                    <option>Arsip Inaktif</option>
                                </select>
                                <div v-if="form.errors.kategori" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.kategori }}</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div>
                                <label class="field-label">Status Dokumen</label>
                                <select v-model="form.status" class="field-input">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Kadaluarsa">Kadaluarsa</option>
                                </select>
                                <div v-if="form.errors.status" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.status }}</div>
                            </div>
                            <div>
                                <label class="field-label">Masa Berlaku</label>
                                <input v-model="form.masa_berlaku" class="field-input" type="date" />
                            </div>
                        </div>

                        <div class="form-row full">
                            <div>
                                <label class="field-label">Keterangan / Catatan</label>
                                <textarea v-model="form.catatan" class="field-input" placeholder="Tambahkan keterangan atau catatan penting..." />
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="sec-title" style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border)">Unggah Dokumen</div>
                        <input
                            ref="fileInput"
                            type="file"
                            style="display: none"
                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                            @change="onFileChange"
                        />
                        <div class="upload-zone" @click="pickFile">
                            <div class="upload-icon">
                                <svg viewBox="0 0 24 24">
                                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
                                    <polyline points="17,8 12,3 7,8" />
                                    <line x1="12" y1="3" x2="12" y2="15" />
                                </svg>
                            </div>
                            <div v-if="!filePreview" class="upload-text">Klik untuk memilih berkas</div>
                            <div v-else class="upload-text">{{ filePreview.name }}</div>
                            <div class="upload-hint">
                                <template v-if="filePreview">{{ formatBytes(filePreview.size) }} dipilih · klik untuk ganti</template>
                                <template v-else>Mendukung: PDF, JPG, PNG, DOC — Maks. 10MB per berkas</template>
                            </div>
                        </div>
                        <div v-if="form.errors.file" style="color: var(--danger); font-size: 11px; margin-top: 8px">{{ form.errors.file }}</div>
                        <div v-if="form.progress" style="margin-top: 12px; font-size: 11px; color: var(--ink-3)">
                            Mengunggah: {{ form.progress.percentage }}%
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card" style="margin-bottom: 20px">
                        <div class="sec-title" style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border)">Data Pemohon</div>
                        <div class="form-row full">
                            <div>
                                <label class="field-label">Nama Lengkap Pemohon</label>
                                <input v-model="form.pemohon_nama" class="field-input" type="text" placeholder="Tulis nama lengkap sesuai KTP" />
                                <div v-if="form.errors.pemohon_nama" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.pemohon_nama }}</div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div>
                                <label class="field-label">NIK</label>
                                <input v-model="form.pemohon_nik" class="field-input" type="text" placeholder="16 digit NIK" />
                            </div>
                            <div>
                                <label class="field-label">No. Telepon</label>
                                <input v-model="form.pemohon_telp" class="field-input" type="text" placeholder="08xx-xxxx-xxxx" />
                            </div>
                        </div>
                        <div class="form-row full">
                            <div>
                                <label class="field-label">Alamat Lengkap</label>
                                <textarea v-model="form.pemohon_alamat" class="field-input" placeholder="RT/RW, Dusun, Desa Ceweng, Kec. Diwek..." style="min-height: 70px" />
                            </div>
                        </div>
                        <div class="form-row">
                            <div>
                                <label class="field-label">RT</label>
                                <select v-model="form.pemohon_rt" class="field-input">
                                    <option>RT 001</option><option>RT 002</option><option>RT 003</option><option>RT 004</option>
                                </select>
                            </div>
                            <div>
                                <label class="field-label">RW</label>
                                <select v-model="form.pemohon_rw" class="field-input">
                                    <option>RW 001</option><option>RW 002</option><option>RW 003</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div>
                                <label class="field-label">Keperluan</label>
                                <select v-model="keperluanChoice" class="field-input" @change="syncKeperluan">
                                    <option v-for="k in KEPERLUAN_OPSI" :key="k" :value="k">{{ k }}</option>
                                    <option value="__custom__">Lainnya</option>
                                </select>
                                <input
                                    v-if="keperluanIsCustom"
                                    v-model="keperluanCustom"
                                    type="text"
                                    class="field-input"
                                    placeholder="Tulis keperluan"
                                    style="margin-top: 8px"
                                    @input="syncKeperluan"
                                />
                            </div>
                            <div>
                                <label class="field-label">Petugas</label>
                                <select v-model="form.petugas" class="field-input">
                                    <option v-if="petugasList.length === 0" value="" disabled>— Belum ada petugas —</option>
                                    <option v-for="p in petugasList" :key="p" :value="p">{{ p }}</option>
                                </select>
                                <div v-if="form.errors.petugas" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.petugas }}</div>
                                <div v-if="petugasList.length === 0" style="color: var(--ink-3); font-size: 11px; margin-top: 4px">
                                    Tambahkan petugas di menu <Link href="/petugas" style="color: var(--green-600); font-weight: 600">Petugas</Link>.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="border: 1.5px solid var(--green-100); background: var(--green-50)">
                        <div class="sec-title" style="color: var(--green-800); margin-bottom: 12px">Pratinjau</div>
                        <div style="font-size: 22px; font-weight: 700; color: var(--green-800); font-family: monospace">{{ form.nomor_arsip || '—' }}</div>
                        <div style="font-size: 12px; color: var(--ink-3); margin-top: 4px">Desa Ceweng · Kec. Diwek · Kab. Jombang</div>
                        <div style="font-size: 11px; color: var(--ink-3); margin-top: 2px">Tanggal: {{ form.tanggal_pembuatan }}</div>
                        <div style="margin-top: 12px; padding: 10px; background: var(--white); border-radius: var(--r-sm); font-size: 11px; color: var(--ink-2); line-height: 1.6">
                            <strong>Retensi otomatis:</strong><br />
                            • <span class="text-green fw-600">Aktif 2 tahun</span> sejak tanggal pembuatan<br />
                            • Lalu <span style="color: var(--info)" class="fw-600">Inaktif 3 tahun</span><br />
                            • Total 5 tahun → <span class="text-danger fw-600">Kadaluarsa</span><br />
                            • Arsip Vital tersimpan permanen.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-20">
                <div class="form-actions">
                    <button type="submit" class="btn-sm btn-green" style="padding: 10px 24px; font-size: 13px" :disabled="form.processing">
                        <svg viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: white; stroke-width: 2">
                            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                            <polyline points="17,21 17,13 7,13 7,21" />
                            <polyline points="7,3 7,8 15,8" />
                        </svg>
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Arsip' }}
                    </button>
                    <button type="button" class="btn-sm btn-outline" @click="form.reset()">Bersihkan Formulir</button>
                </div>
            </div>
        </form>
    </CakraLayout>
</template>
