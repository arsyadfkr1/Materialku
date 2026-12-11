<script setup>
import { Link } from '@inertiajs/vue3';
import { Building2, ArrowLeft } from 'lucide-vue-next';
</script>

<template>
    <div class="relative min-h-screen flex flex-col items-center justify-center bg-slate-50 px-4 py-10 overflow-hidden">
        <!-- Subtle architectural grid background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f038_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f038_1px,transparent_1px)] bg-[size:32px_32px] pointer-events-none"></div>

        <div class="relative w-full max-w-md space-y-6">
            <!-- Brand Header -->
            <div class="flex flex-col items-center text-center">
                <Link :href="route('home')" class="inline-flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-secondary-900 group-hover:bg-primary transition-colors flex items-center justify-center text-white shadow-md shadow-secondary-900/15">
                        <Building2 class="w-5 h-5" />
                    </div>
                    <div class="text-left">
                        <div class="flex items-center gap-2">
                            <span class="font-headline font-extrabold text-xl tracking-tight text-secondary-900 leading-none">
                                MATERIAL<span class="text-primary">KU</span>
                            </span>
                            <span class="px-1.5 py-0.5 rounded bg-orange-100 text-primary text-[10px] font-extrabold tracking-wider uppercase">
                                Admin
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium mt-0.5">
                            TB. Mandiri Sejahtera Abadi
                        </p>
                    </div>
                </Link>
            </div>

            <!-- Main Card -->
            <div class="w-full bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 p-7 sm:p-8">
                <slot />
            </div>

            <!-- Footer Link -->
            <div class="flex flex-col items-center gap-2 text-xs text-slate-500">
                <Link
                    :href="route('home')"
                    class="inline-flex items-center gap-1.5 font-semibold text-slate-600 hover:text-primary transition"
                >
                    <ArrowLeft class="w-3.5 h-3.5" />
                    <span>Kembali ke Beranda Toko</span>
                </Link>
                <p class="text-[11px] text-slate-400">
                    © 2026 MATERIALKU · Portal Operasional Toko
                </p>
            </div>
        </div>
    </div>
</template>
