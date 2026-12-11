<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useCartStore } from '@/Stores/cartStore';
import {
    ShoppingCart,
    Search,
    ArrowRight,
    Calculator,
    Menu,
    X,
    CheckCircle2,
    Building2,
    Loader2,
    Lock,
} from 'lucide-vue-next';

const props = defineProps({
    setting: {
        type: Object,
        default: () => ({
            store_name: 'TB. Mandiri Sejahtera Abadi',
            store_whatsapp: '6281234567890',
            store_address: 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung',
        }),
    },
});

const cart = useCartStore();
const isMobileMenuOpen = ref(false);
const searchQuery = ref('');
const toastMessage = ref('');
const showToast = ref(false);

// --- Live Search Autocomplete State ---
const searchResults = ref([]);
const searchTotal = ref(0);
const isLoadingSearch = ref(false);
const isSearchOpen = ref(false);
const searchContainerRef = ref(null);
const mobileSearchContainerRef = ref(null);
let searchDebounceTimer = null;

const onSearchInput = () => {
    const q = searchQuery.value.trim();
    if (q.length < 2) {
        searchResults.value = [];
        searchTotal.value = 0;
        isSearchOpen.value = false;
        isLoadingSearch.value = false;
        return;
    }

    isLoadingSearch.value = true;
    isSearchOpen.value = true;

    clearTimeout(searchDebounceTimer);
    searchDebounceTimer = setTimeout(async () => {
        try {
            const res = await fetch(`/api/search/suggestions?q=${encodeURIComponent(q)}`);
            if (res.ok) {
                const data = await res.json();
                searchResults.value = data.materials || [];
                searchTotal.value = data.total_count || 0;
            }
        } catch (e) {
            console.error('Error fetching live search suggestions:', e);
        } finally {
            isLoadingSearch.value = false;
        }
    }, 250);
};

const closeSearch = () => {
    isSearchOpen.value = false;
};

const selectMaterial = (item) => {
    isSearchOpen.value = false;
    searchQuery.value = '';
    isMobileMenuOpen.value = false;
    router.get(route('catalog.show', item.slug || item.id));
};

const goToFullSearch = () => {
    isSearchOpen.value = false;
    isMobileMenuOpen.value = false;
    handleSearch();
};

const handleClickOutside = (event) => {
    const isInsideDesktop = searchContainerRef.value && searchContainerRef.value.contains(event.target);
    const isInsideMobile = mobileSearchContainerRef.value && mobileSearchContainerRef.value.contains(event.target);
    if (!isInsideDesktop && !isInsideMobile) {
        isSearchOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', handleClickOutside);
    clearTimeout(searchDebounceTimer);
});

const handleSearch = () => {
    if (searchQuery.value.trim()) {
        router.get(route('catalog.index'), { search: searchQuery.value });
    }
};

const formatRupiah = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
};

const triggerToast = (msg) => {
    toastMessage.value = msg;
    showToast.value = true;
    setTimeout(() => {
        showToast.value = false;
    }, 3000);
};

// Expose toast to children via provide or window helper if needed
if (typeof window !== 'undefined') {
    window.materialkuToast = triggerToast;
}
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#F8FAFC] print:bg-white text-secondary-800 font-sans selection:bg-primary-100 selection:text-primary-800">
        <!-- Toast Notification -->
        <transition
            enter-active-class="transform ease-out duration-300 transition"
            enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="showToast"
                class="fixed bottom-20 right-5 z-50 flex items-center gap-3 bg-secondary-900 text-white px-5 py-3.5 rounded-xl shadow-xl border border-secondary-700 max-w-md"
            >
                <CheckCircle2 class="w-5 h-5 text-tertiary-500 shrink-0" />
                <span class="text-sm font-medium">{{ toastMessage }}</span>
            </div>
        </transition>

        <!-- Main Header -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 print:hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-[72px] gap-4">
                    <!-- Brand Logo -->
                    <Link :href="route('home')" class="flex items-center gap-3 shrink-0 group">
                        <div class="w-10 h-10 rounded-xl bg-secondary-900 group-hover:bg-primary transition-colors flex items-center justify-center text-white shadow-sm">
                            <Building2 class="w-5 h-5" />
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline font-extrabold text-xl tracking-tight text-secondary-900 leading-none">
                                MATERIAL<span class="text-primary">KU</span>
                            </span>
                            <span class="text-[11px] text-slate-500 font-medium tracking-wide mt-0.5">
                                Platform Material &amp; Estimasi Proyek
                            </span>
                        </div>
                    </Link>

                    <!-- Search Bar (Desktop with Live Autocomplete) -->
                    <div ref="searchContainerRef" class="hidden md:flex flex-1 max-w-xl mx-4 relative">
                        <form @submit.prevent="goToFullSearch" class="relative w-full">
                            <input
                                type="text"
                                v-model="searchQuery"
                                @input="onSearchInput"
                                @focus="onSearchInput"
                                @keydown.esc="closeSearch"
                                placeholder="Cari semen, keramik 60x60, cat tembok..."
                                class="w-full pl-11 pr-24 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-secondary-900 focus:ring-2 focus:ring-secondary-900/10 transition outline-none"
                            />
                            <Search class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" />
                            <div v-if="isLoadingSearch" class="absolute right-20 top-1/2 -translate-y-1/2">
                                <Loader2 class="w-4 h-4 text-primary animate-spin" />
                            </div>
                            <button
                                type="submit"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-secondary-900 text-white text-xs font-semibold rounded-lg hover:bg-primary transition"
                            >
                                Cari
                            </button>
                        </form>

                        <!-- Autocomplete Popover Dropdown (Desktop) -->
                        <div
                            v-if="isSearchOpen && searchQuery.trim().length >= 2"
                            class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-slate-200 shadow-2xl z-50 overflow-hidden"
                        >
                            <!-- Results List -->
                            <div v-if="searchResults.length > 0" class="divide-y divide-slate-100 max-h-[380px] overflow-y-auto">
                                <div class="px-4 py-2.5 bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center justify-between">
                                    <span>Material Ditemukan ({{ searchTotal }})</span>
                                    <span class="text-slate-400 font-normal">Klik untuk lihat rincian</span>
                                </div>
                                <button
                                    v-for="item in searchResults"
                                    :key="item.id"
                                    type="button"
                                    @click="selectMaterial(item)"
                                    class="w-full p-3.5 flex items-center justify-between gap-3 text-left hover:bg-slate-50 transition group"
                                >
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-11 h-11 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                            <img
                                                v-if="item.image_path"
                                                :src="item.image_path"
                                                :alt="item.name"
                                                class="w-full h-full object-cover group-hover:scale-105 transition"
                                            />
                                            <Building2 v-else class="w-5 h-5 text-slate-400" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-secondary-900 group-hover:text-primary transition truncate">
                                                {{ item.name }}
                                            </p>
                                            <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5">
                                                <span class="bg-slate-100 text-secondary-700 px-1.5 py-0.2 rounded font-medium text-[10px]">
                                                    {{ item.category?.name || 'Material' }}
                                                </span>
                                                <span v-if="item.spec_badge" class="text-slate-400 text-[10px]">
                                                    {{ item.spec_badge }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-xs font-extrabold text-primary">
                                            {{ formatRupiah(item.price) }}
                                        </p>
                                        <p class="text-[10px] text-slate-400">
                                            per {{ item.sale_unit }}
                                        </p>
                                    </div>
                                </button>

                                <!-- Footer: View All Link -->
                                <button
                                    type="button"
                                    @click="goToFullSearch"
                                    class="w-full p-3 text-center bg-slate-50 hover:bg-primary-50 text-xs font-bold text-primary transition flex items-center justify-center gap-1.5 border-t border-slate-100"
                                >
                                    <span>Lihat Semua {{ searchTotal }} Material untuk "{{ searchQuery }}"</span>
                                    <ArrowRight class="w-3.5 h-3.5" />
                                </button>
                            </div>

                            <!-- No Results State -->
                            <div v-else-if="!isLoadingSearch" class="p-6 text-center">
                                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2">
                                    <Search class="w-5 h-5" />
                                </div>
                                <p class="text-xs font-bold text-secondary-800">
                                    Material Tidak Ditemukan
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5 max-w-xs mx-auto">
                                    Tidak ada material yang cocok dengan kata kunci "{{ searchQuery }}".
                                </p>
                                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5 text-[11px]">
                                    <span class="text-slate-400">Coba kata kunci:</span>
                                    <button
                                        v-for="kw in ['Semen', 'Keramik', 'Cat Tembok', 'Besi Beton']"
                                        :key="kw"
                                        type="button"
                                        @click="searchQuery = kw; onSearchInput();"
                                        class="px-2 py-0.5 rounded bg-slate-100 hover:bg-primary-50 hover:text-primary text-secondary-700 transition font-medium"
                                    >
                                        {{ kw }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Action Buttons -->
                    <div class="flex items-center gap-2.5">
                        <!-- Cart Button with Counter -->
                        <Link
                            :href="route('cart.index')"
                            class="relative flex items-center gap-2.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200/80 text-secondary-900 rounded-xl transition border border-slate-200 font-medium"
                        >
                            <ShoppingCart class="w-4 h-4 text-secondary-800 shrink-0" />
                            <span class="hidden sm:inline text-xs font-bold text-secondary-900 tabular-nums">
                                {{ formatRupiah(cart.totalPrice) }}
                            </span>
                            <span
                                v-if="cart.totalCount > 0"
                                class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1.5 bg-primary text-white text-[10px] font-bold rounded-full flex items-center justify-center tabular-nums ring-2 ring-white shadow-xs"
                            >
                                {{ cart.totalCount }}
                            </span>
                        </Link>

                        <!-- Admin Login Icon Button -->
                        <Link
                            :href="$page.props.auth?.user ? route('dashboard') : route('login')"
                            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-secondary-900 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 rounded-xl transition"
                            :title="$page.props.auth?.user ? 'Buka Dashboard Admin' : 'Login Admin Toko'"
                        >
                            <Lock class="w-3.5 h-3.5 text-slate-500" />
                            <span class="hidden lg:inline">{{ $page.props.auth?.user ? 'Dashboard' : 'Portal Admin' }}</span>
                        </Link>

                        <!-- Mobile Menu Toggle -->
                        <button
                            @click="isMobileMenuOpen = !isMobileMenuOpen"
                            class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                            aria-label="Toggle Menu"
                        >
                            <X v-if="isMobileMenuOpen" class="w-5 h-5" />
                            <Menu v-else class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <!-- Sub Navigation Bar -->
                <nav class="hidden md:flex items-center py-2.5 text-xs font-semibold border-t border-slate-100">
                    <div class="flex items-center gap-6 lg:gap-8">
                        <Link
                            :href="route('home')"
                            :class="route().current('home') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Beranda
                        </Link>
                        <Link
                            :href="route('catalog.index')"
                            :class="route().current('catalog.*') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Katalog
                        </Link>
                        <Link
                            :href="route('calculator.index')"
                            :class="route().current('calculator.*') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Kalkulator Proyek
                        </Link>
                        <a
                            :href="route().current('home') ? '#cara-pesan' : route('home') + '#cara-pesan'"
                            class="text-slate-600 hover:text-secondary-900 transition"
                        >
                            Cara Pesan
                        </a>
                        <Link
                            :href="route('shipping.info')"
                            :class="route().current('shipping.info') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Pengiriman
                        </Link>
                        <Link
                            :href="route('contact.index')"
                            :class="route().current('contact.index') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Peta &amp; Kontak
                        </Link>
                        <Link
                            :href="route('order.track')"
                            :class="route().current('order.track') ? 'text-primary font-bold' : 'text-slate-600 hover:text-secondary-900 transition'"
                        >
                            Lacak Pesanan
                        </Link>
                    </div>
                </nav>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div v-if="isMobileMenuOpen" class="md:hidden border-t border-slate-200 px-4 py-3 bg-white space-y-3">
                <div ref="mobileSearchContainerRef" class="relative">
                    <form @submit.prevent="goToFullSearch" class="relative w-full">
                        <input
                            type="text"
                            v-model="searchQuery"
                            @input="onSearchInput"
                            @focus="onSearchInput"
                            @keydown.esc="closeSearch"
                            placeholder="Cari material..."
                            class="w-full pl-10 pr-20 py-2 text-sm bg-slate-50 border border-slate-300 rounded-lg outline-none"
                        />
                        <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <div v-if="isLoadingSearch" class="absolute right-16 top-1/2 -translate-y-1/2">
                            <Loader2 class="w-3.5 h-3.5 text-primary animate-spin" />
                        </div>
                        <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1 bg-secondary-900 text-white text-xs font-semibold rounded">
                            Cari
                        </button>
                    </form>

                    <!-- Mobile Autocomplete Popover -->
                    <div
                        v-if="isSearchOpen && searchQuery.trim().length >= 2"
                        class="absolute left-0 right-0 top-full mt-1.5 bg-white rounded-xl border border-slate-200 shadow-xl z-50 overflow-hidden"
                    >
                        <div v-if="searchResults.length > 0" class="divide-y divide-slate-100 max-h-[300px] overflow-y-auto">
                            <button
                                v-for="item in searchResults"
                                :key="item.id"
                                type="button"
                                @click="selectMaterial(item)"
                                class="w-full p-3 flex items-center justify-between gap-2 text-left hover:bg-slate-50 transition"
                            >
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-secondary-900 truncate">{{ item.name }}</p>
                                    <p class="text-[10px] text-slate-500">{{ item.category?.name }} • {{ item.sale_unit }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs font-bold text-primary">{{ formatRupiah(item.price) }}</p>
                                </div>
                            </button>
                            <button
                                type="button"
                                @click="goToFullSearch"
                                class="w-full p-2.5 text-center bg-slate-50 text-xs font-bold text-primary transition flex items-center justify-center gap-1"
                            >
                                <span>Lihat Semua {{ searchTotal }} Hasil</span>
                                <ArrowRight class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2 pt-2 text-sm font-semibold">
                    <Link :href="route('home')" class="py-2 text-slate-700 hover:text-primary">Beranda</Link>
                    <Link :href="route('catalog.index')" class="py-2 text-slate-700 hover:text-primary">Katalog Material</Link>
                    <Link :href="route('calculator.index')" class="py-2 text-slate-700 hover:text-primary">Kalkulator Proyek</Link>
                    <Link :href="route('cart.index')" class="py-2 text-slate-700 hover:text-primary flex items-center justify-between">
                        <span>Keranjang Belanja</span>
                        <span v-if="cart.totalCount > 0" class="px-2 py-0.5 rounded-full bg-primary text-white text-xs font-bold">
                            {{ cart.totalCount }}
                        </span>
                    </Link>
                    <a :href="route().current('home') ? '#cara-pesan' : route('home') + '#cara-pesan'" class="py-2 text-slate-700 hover:text-primary">Cara Pemesanan</a>
                    <Link :href="route('shipping.info')" class="py-2 text-slate-700 hover:text-primary">Informasi Pengiriman</Link>
                    <Link :href="route('contact.index')" :class="route().current('contact.index') ? 'py-2 text-primary font-bold' : 'py-2 text-slate-700 hover:text-primary'">Hubungi Toko</Link>
                    <Link :href="route('order.track')" :class="route().current('order.track') ? 'py-2 text-primary font-bold' : 'py-2 text-slate-700 hover:text-primary'">Lacak Pesanan</Link>
                    <Link :href="route('login')" class="py-2 text-primary font-bold">Masuk Admin Toko</Link>
                </div>
            </div>
        </header>

        <!-- Main Content Slot -->
        <main class="flex-1">
            <slot />
        </main>

        <!-- Clean Navigation & Legal Footer (Informasi toko ditempatkan di bagian atas Beranda) -->
        <footer class="bg-secondary-950 text-slate-400 border-t border-secondary-800 pt-12 pb-10 mt-16 print:hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10">
                    <!-- Brand Summary -->
                    <div class="space-y-3 md:col-span-5">
                        <div class="flex items-center gap-2.5 text-white">
                            <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white">
                                <Building2 class="w-5 h-5" />
                            </div>
                            <span class="font-headline font-extrabold text-xl tracking-tight text-white">
                                MATERIAL<span class="text-primary">KU</span>
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed max-w-md">
                            Platform pemesanan bahan bangunan dan kalkulator estimasi kebutuhan proyek berbasis zona jarak per kilometer, langsung terhubung dengan sistem konfirmasi toko.
                        </p>
                    </div>

                    <!-- Navigasi Utama -->
                    <div class="space-y-3 md:col-span-3">
                        <h4 class="font-headline font-bold text-xs text-white uppercase tracking-wider">Navigasi Platform</h4>
                        <ul class="text-xs space-y-2.5">
                            <li><Link :href="route('home')" class="hover:text-white transition">Beranda</Link></li>
                            <li><Link :href="route('catalog.index')" class="hover:text-white transition">Katalog Material</Link></li>
                            <li><Link :href="route('calculator.index')" class="hover:text-white transition">Kalkulator Proyek</Link></li>
                            <li><Link :href="route('cart.index')" class="hover:text-white transition">Keranjang Belanja</Link></li>
                        </ul>
                    </div>

                    <!-- Panduan & Kebijakan -->
                    <div class="space-y-3 md:col-span-4">
                        <h4 class="font-headline font-bold text-xs text-white uppercase tracking-wider">Layanan &amp; Kebijakan</h4>
                        <ul class="text-xs space-y-2.5">
                            <li><a :href="route('home') + '#cara-pesan'" class="hover:text-white transition">Cara Pemesanan Tamu</a></li>
                            <li><Link :href="route('shipping.info')" class="hover:text-white transition">Zonasi Pengiriman Per Km &amp; Batas Layanan</Link></li>
                            <li><Link :href="route('contact.index')" class="hover:text-white transition">Peta GIS &amp; Halaman Hubungi Toko</Link></li>
                            <li><Link :href="route('order.track')" class="hover:text-white transition">Lacak Status Pesanan</Link></li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Disclaimer & Copyright -->
                <div class="pt-6 border-t border-secondary-800/80 text-[11px] text-slate-500 flex flex-col md:flex-row justify-between items-center gap-3">
                    <p>
                        © 2026 <strong class="text-slate-300">MATERIALKU</strong>. All rights reserved.
                    </p>
                    <p class="text-center md:text-right max-w-xl">
                        Hasil kalkulator merupakan estimasi pembelian material, bukan jaminan kecukupan mutlak atau rekomendasi struktur teknis.
                    </p>
                </div>
            </div>
        </footer>

        <!-- Floating WhatsApp Consultation Button -->
        <a
            :href="`https://wa.me/${setting?.store_whatsapp || '6281234567890'}?text=${encodeURIComponent('Halo Admin ' + (setting?.store_name || 'TB. Mandiri Sejahtera Abadi') + ', saya ingin bertanya mengenai stok material dan pengiriman.')}`"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Tanya Admin via WhatsApp"
            title="Chat Admin Toko via WhatsApp"
            class="fixed bottom-5 right-5 z-40 print:hidden inline-flex items-center gap-2.5 group"
        >
            <span class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-full bg-white text-secondary-900 text-xs font-bold shadow-lg border border-slate-200/90 group-hover:border-[#25D366]/60 transition">
                Tanya Admin
            </span>
            <span class="w-[52px] h-[52px] rounded-full bg-gradient-to-br from-[#25D366] to-[#1EBE5D] flex items-center justify-center shadow-lg shadow-[#25D366]/35 group-hover:scale-105 transition-transform">
                <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                    <path
                        fill="#FFFFFF"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M24 7C14.611 7 7 14.611 7 24c0 3.047.801 5.908 2.203 8.382L7 41l8.818-2.164A16.92 16.92 0 0 0 24 41c9.389 0 17-7.611 17-17S33.389 7 24 7zm0 3.2c7.621 0 13.8 6.179 13.8 13.8S31.621 37.8 24 37.8c-2.502 0-4.849-.666-6.872-1.83l-.494-.284-5.233 1.284 1.307-5.098-.321-.51A13.73 13.73 0 0 1 10.2 24c0-7.621 6.179-13.8 13.8-13.8z"
                    />
                    <path
                        fill="#FFFFFF"
                        d="M31.67 27.625c-.422-.211-2.496-1.232-2.883-1.372-.387-.141-.668-.211-.95.211-.281.422-1.09 1.372-1.336 1.653-.246.282-.492.317-.914.106-.422-.211-1.781-.657-3.393-2.094-1.254-1.119-2.101-2.501-2.347-2.923-.246-.422-.026-.65.185-.86.19-.189.422-.493.633-.739.211-.246.281-.422.422-.704.141-.281.07-.528-.035-.739-.106-.211-.95-2.288-1.302-3.133-.343-.822-.691-.711-.95-.724l-.809-.014c-.281 0-.739.106-1.126.528-.387.422-1.477 1.443-1.477 3.519s1.513 4.082 1.724 4.364c.211.281 2.977 4.546 7.212 6.375 1.007.435 1.793.695 2.406.889 1.011.321 1.931.276 2.658.167.811-.121 2.496-1.02 2.848-2.006.352-.985.352-1.83.246-2.006-.106-.176-.387-.281-.809-.492z"
                    />
                </svg>
            </span>
        </a>
    </div>
</template>
