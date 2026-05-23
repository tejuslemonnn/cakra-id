<script setup lang="ts">
import CakraLayout from '@/layouts/CakraLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

type Petugas = {
    id: number;
    nama: string;
    jabatan: string | null;
    telepon: string | null;
    email: string | null;
    aktif: boolean;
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

const props = defineProps<{
    petugas: Paginated<Petugas>;
    filters: { q?: string };
}>();

const q = ref(props.filters.q ?? '');

let timer: ReturnType<typeof setTimeout>;
watch(q, () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(
            '/petugas',
            { q: q.value || undefined },
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }, 350);
});

function hapus(p: Petugas) {
    if (!confirm(`Hapus petugas "${p.nama}"?`)) {
        return;
    }
    router.delete(`/petugas/${p.id}`);
}
</script>

<template>
    <Head title="Petugas — CAKRA.ID" />
    <CakraLayout title="Petugas" subtitle="Kelola Petugas Desa" active="petugas">
        <div class="sec-head mb-20">
            <div>
                <div class="sec-title" style="font-size: 18px">Kelola Petugas</div>
                <div class="sec-sub">Daftar petugas yang dapat melayani pembuatan arsip — {{ petugas.total }} terdaftar</div>
            </div>
            <Link href="/petugas/create" class="btn-sm btn-green">
                <svg viewBox="0 0 24 24" style="width: 13px; height: 13px; fill: none; stroke: white; stroke-width: 2.5">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Tambah Petugas
            </Link>
        </div>

        <div class="filter-bar">
            <div class="filter-input" style="flex: 1">
                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <input v-model="q" type="text" placeholder="Cari nama, jabatan, atau email..." />
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-if="petugas.data.length === 0">
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" /><circle cx="12" cy="7" r="4" /></svg>
                                </div>
                                <div class="empty-text">Belum ada petugas</div>
                                <div class="empty-sub">Tambahkan petugas baru untuk dapat dipilih saat membuat arsip.</div>
                            </div>
                        </td>
                    </tr>
                    <tr v-for="p in petugas.data" :key="p.id">
                        <td class="bold">{{ p.nama }}</td>
                        <td>{{ p.jabatan ?? '-' }}</td>
                        <td>{{ p.telepon ?? '-' }}</td>
                        <td>{{ p.email ?? '-' }}</td>
                        <td>
                            <span class="badge" :class="p.aktif ? 'badge-green' : 'badge-gray'">
                                {{ p.aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="flex gap-8">
                                <Link :href="`/petugas/${p.id}/edit`" class="btn-sm btn-outline" style="padding: 5px 10px">Edit</Link>
                                <button
                                    type="button"
                                    class="btn-sm"
                                    style="color: var(--danger); border: 1.5px solid #fdecea; background: none; padding: 5px 10px; border-radius: var(--r-sm); font-size: 12px; font-weight: 600; cursor: pointer"
                                    @click="hapus(p)"
                                >
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 16px">
            <div class="text-muted">
                Menampilkan <span style="font-weight: 600; color: var(--ink)">{{ petugas.from ?? 0 }}–{{ petugas.to ?? 0 }}</span> dari {{ petugas.total }} petugas
            </div>
            <div class="flex gap-8">
                <Link
                    v-for="link in petugas.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    class="btn-sm btn-outline"
                    :style="link.active ? { background: 'var(--green-50)', borderColor: 'var(--green-200)', color: 'var(--green-700)' } : {}"
                    preserve-state
                    preserve-scroll
                    v-html="link.label"
                />
            </div>
        </div>
    </CakraLayout>
</template>
