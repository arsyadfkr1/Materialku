<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import {
    Compass,
    ArrowRight,
    Calculator,
    Package,
    Search,
    Layers,
} from 'lucide-vue-next';

const props = defineProps({
    setting: Object,
    requestedPath: String,
});
</script>

<template>
    <PublicLayout :setting="setting">
        <Head title="404 Halaman Tidak Ditemukan - MATERIALKU" />

        <section class="py-14 sm:py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8 sm:p-12 text-center space-y-6">
                    <!-- Icon + 404 Pill -->
                    <div class="flex flex-col items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-primary-50 border border-primary/20 text-primary flex items-center justify-center shadow-xs">
                            <Compass class="w-8 h-8" />
                        </div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-extrabold tracking-widest uppercase text-slate-600">
                            Error <span class="text-primary">404</span>
                        </span>
                    </div>

                    <!-- Headline & Copy -->
                    <div class="space-y-2.5">
                        <h1 class="font-headline font-extrabold text-2xl sm:text-4xl text-secondary-900 tracking-tight">
                            Halaman Tidak Ditemukan
                        </h1>
                        <p class="text-sm text-slate-600 leading-relaxed max-w-lg mx-auto">
                            Maaf, halaman atau produk yang Anda cari tidak tersedia, sudah dipindahkan, atau alamat URL yang dimasukkan kurang tepat.
                        </p>
                        <p
                            v-if="requestedPath"
                            class="inline-block px-3 py-1 rounded-lg bg-slate-50 border border-slate-200 text-xs font-mono text-slate-500 max-w-full truncate"
                        >
                            {{ requestedPath }}
                        </p>
                    </div>

                    <!-- Primary & Secondary CTA -->
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                        <Link
                            :href="route('home')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-md shadow-primary/20 transition"
                        >
                            <span>Kembali ke Beranda</span>
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                        <Link
                            :href="route('catalog.index')"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 font-headline font-bold text-sm rounded-xl transition"
                        >
                            <Layers class="w-4 h-4 text-primary" />
                            <span>Lihat Katalog Material</span>
                        </Link>
                    </div>

                    <!-- Helpful Quick Links -->
                    <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-semibold text-slate-500">
                        <Link
                            :href="route('calculator.index')"
                            class="inline-flex items-center gap-1.5 hover:text-primary transition"
                        >
                            <Calculator class="w-3.5 h-3.5 text-primary" />
                            <span>Kalkulator Proyek</span>
                        </Link>
                        <Link
                            :href="route('order.track')"
                            class="inline-flex items-center gap-1.5 hover:text-primary transition"
                        >
                            <Package class="w-3.5 h-3.5 text-primary" />
                            <span>Lacak Pesanan</span>
                        </Link>
                        <Link
                            :href="route('contact.index')"
                            class="inline-flex items-center gap-1.5 hover:text-primary transition"
                        >
                            <Search class="w-3.5 h-3.5 text-primary" />
                            <span>Peta &amp; Hubungi Toko</span>
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
