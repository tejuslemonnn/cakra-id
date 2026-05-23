<script setup lang="ts">
import TextLink from '@/components/TextLink.vue';
import { login } from '@/routes';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        title: 'Pendaftaran ditutup',
        description: 'Akun hanya dibuat oleh administrator desa.',
    },
});
</script>

<template>
    <Head title="Pendaftaran ditutup" />

    <div class="flex flex-col gap-4 text-center text-sm text-muted-foreground">
        <p>
            Pendaftaran akun publik dinonaktifkan untuk sistem CAKRA.ID. Silakan hubungi administrator Desa Ceweng untuk membuat akun.
        </p>
        <TextLink :href="login()">Kembali ke halaman masuk</TextLink>
    </div>
</template>
