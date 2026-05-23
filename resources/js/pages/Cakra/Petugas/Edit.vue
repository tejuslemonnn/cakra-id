<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

type Petugas = {
    id: number;
    nama: string;
    jabatan: string | null;
    telepon: string | null;
    email: string | null;
    aktif: boolean;
};

const props = defineProps<{ petugas: Petugas }>();

const form = useForm({
    nama: props.petugas.nama,
    jabatan: props.petugas.jabatan ?? '',
    telepon: props.petugas.telepon ?? '',
    email: props.petugas.email ?? '',
    aktif: props.petugas.aktif,
});

function submit() {
    form.put(`/petugas/${props.petugas.id}`);
}
</script>

<template>
    <Head :title="`Edit ${petugas.nama} — CAKRA.ID`" />
    <CakraLayout title="Edit Petugas" subtitle="Kelola Petugas Desa" active="petugas">
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">Edit Petugas — {{ petugas.nama }}</div>
                <div class="sec-sub">Perubahan akan langsung berlaku pada daftar dropdown petugas.</div>
            </div>
            <Link href="/petugas" class="btn-sm btn-outline">← Kembali</Link>
        </div>

        <form @submit.prevent="submit">
            <div class="card" style="max-width: 640px">
                <div class="form-row full">
                    <div>
                        <label class="field-label">Nama Lengkap</label>
                        <input v-model="form.nama" class="field-input" type="text" />
                        <div v-if="form.errors.nama" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.nama }}</div>
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="field-label">Jabatan</label>
                        <input v-model="form.jabatan" class="field-input" type="text" />
                    </div>
                    <div>
                        <label class="field-label">Telepon</label>
                        <input v-model="form.telepon" class="field-input" type="text" />
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="field-label">Email</label>
                        <input v-model="form.email" class="field-input" type="email" />
                        <div v-if="form.errors.email" style="color: var(--danger); font-size: 11px; margin-top: 4px">{{ form.errors.email }}</div>
                    </div>
                    <div>
                        <label class="field-label">Status</label>
                        <label class="flex items-center gap-8" style="padding: 10px 0">
                            <input v-model="form.aktif" type="checkbox" />
                            <span>Aktif — dapat dipilih saat membuat arsip</span>
                        </label>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-sm btn-green" style="padding: 10px 24px" :disabled="form.processing">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                    <Link href="/petugas" class="btn-sm btn-outline">Batal</Link>
                </div>
            </div>
        </form>
    </CakraLayout>
</template>
