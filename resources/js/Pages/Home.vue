<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { useCartStore } from '@/Stores/cartStore';
import {
    Calculator,
    ShoppingCart,
    Truck,
    ShieldCheck,
    CheckCircle2,
    MessageSquare,
    ArrowRight,
    Star,
    Layers,
    Sparkles,
    Check,
    MapPin,
    Clock,
    Phone,
    HelpCircle,
    Info,
    ExternalLink,
    BrickWall,
    DoorClosed,
    Building2,
    Wrench
} from 'lucide-vue-next';

const props = defineProps({
    setting: Object,
    categories: Array,
    featuredMaterials: Array,
    totalActiveMaterials: Number,
    shippingConfig: Object,
    testimonials: Array,
    testimonialsCount: Number,
    averageRating: Number,
    heroMaterials: Object,
});

const getInitials = (name) => {
    if (!name) return 'MK';
    const parts = name.trim().split(/\s+/);
    if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
    return (parts[0][0] + parts[1][0]).toUpperCase();
};

const avatarColors = ['bg-secondary-900', 'bg-primary', 'bg-tertiary-600'];

const categoryVisualMeta = {
    keramik: {
        icon: Layers,
        subtitle: 'Lantai, Dinding, Granit & Anti Selip',
        accent: 'bg-primary-50 text-primary',
    },
    'cat-pelapis': {
        icon: Sparkles,
        subtitle: 'Cat Interior, Eksterior & Primer Alkali',
        accent: 'bg-amber-50 text-amber-700',
    },
    'semen-mortar': {
        icon: BrickWall,
        subtitle: 'Semen PCC, Perekat Hebel & Acian',
        accent: 'bg-slate-100 text-secondary-800',
    },
    'besi-baja': {
        icon: ShieldCheck,
        subtitle: 'Besi Beton SNI, Ulir & Baja Ringan',
        accent: 'bg-emerald-50 text-tertiary-700',
    },
    'bata-agregat': {
        icon: BrickWall,
        subtitle: 'Bata Ringan Hebel, Bata Merah & Pasir Cor',
        accent: 'bg-orange-50 text-orange-700',
    },
    'atap-plafon': {
        icon: Layers,
        subtitle: 'Atap Spandek, Genteng Metal & Papan Gypsum',
        accent: 'bg-sky-50 text-sky-700',
    },
    'alat-pertukangan': {
        icon: Wrench,
        subtitle: 'Gerobak Pasir, Roll Cat, Meteran & Cetok Semen',
        accent: 'bg-indigo-50 text-indigo-700',
    },
};

const getCategoryMeta = (slug) => {
    return categoryVisualMeta[slug] || {
        icon: Layers,
        subtitle: 'Material Bangunan Terverifikasi',
        accent: 'bg-slate-100 text-secondary-800',
    };
};

const cart = useCartStore();

// --- State Hero Calculator ---
const activeTab = ref('ceramic'); // 'ceramic' or 'paint'

// Ceramic State
const ceramicLength = ref(4);
const ceramicWidth = ref(3);
const ceramicWaste = ref(10); // 10%
const ceramicCoverage = ref(props.heroMaterials?.ceramic?.coverage_per_box || 1.44);
const ceramicPrice = ref(props.heroMaterials?.ceramic?.price || 85000);

const ceramicArea = computed(() => {
    return Math.round(ceramicLength.value * ceramicWidth.value * 100) / 100;
});
const ceramicRequiredArea = computed(() => {
    return Math.round(ceramicArea.value * (1 + ceramicWaste.value / 100) * 100) / 100;
});
const ceramicBoxes = computed(() => {
    if (ceramicCoverage.value <= 0) return 0;
    return Math.ceil(ceramicRequiredArea.value / ceramicCoverage.value);
});
const ceramicTotalCost = computed(() => {
    return ceramicBoxes.value * ceramicPrice.value;
});

// Paint State
const paintLength = ref(10);
const paintHeight = ref(3);
const paintOpeningArea = ref(0);
const paintCoats = ref(2);
const paintSpread = ref(props.heroMaterials?.paint?.spread_per_liter_per_coat || 10);
const paintVolume = ref(props.heroMaterials?.paint?.package_volume_liters || 5);
const paintWaste = ref(10);
const paintPrice = ref(props.heroMaterials?.paint?.price || 150000);

const paintGrossArea = computed(() => {
    return Math.round(paintLength.value * paintHeight.value * 100) / 100;
});
const paintNetArea = computed(() => {
    return Math.max(0, Math.round((paintGrossArea.value - paintOpeningArea.value) * 100) / 100);
});
const paintLitersNeeded = computed(() => {
    if (paintSpread.value <= 0) return 0;
    const liters = (paintNetArea.value * paintCoats.value / paintSpread.value) * (1 + paintWaste.value / 100);
    return Math.round(liters * 100) / 100;
});
const paintCans = computed(() => {
    if (paintVolume.value <= 0) return 0;
    return Math.ceil(paintLitersNeeded.value / paintVolume.value);
});
const paintTotalCost = computed(() => {
    return paintCans.value * paintPrice.value;
});

// Format Rupiah Helper
const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);
};

// Add Hero Calculation directly to Cart
const addHeroCalculationToCart = () => {
    if (activeTab.value === 'ceramic') {
        const prod = props.heroMaterials?.ceramic || {
            id: 1,
            name: 'Keramik Granit Motif Marmer 60x60',
            price: 85000,
            sale_unit: 'dus',
        };
        cart.addItem(prod, ceramicBoxes.value, {
            type: 'ceramic',
            length: ceramicLength.value,
            width: ceramicWidth.value,
            waste_percent: ceramicWaste.value,
            boxes: ceramicBoxes.value,
        });
        if (window.materialkuToast) {
            window.materialkuToast(`Berhasil menambahkan ${ceramicBoxes.value} dus ${prod.name} ke keranjang!`);
        }
    } else {
        const prod = props.heroMaterials?.paint || {
            id: 3,
            name: 'Cat Tembok Interior Premium Putih 5L',
            price: 150000,
            sale_unit: 'kaleng',
        };
        cart.addItem(prod, paintCans.value, {
            type: 'paint',
            length: paintLength.value,
            height: paintHeight.value,
            coats: paintCoats.value,
            waste_percent: paintWaste.value,
            cans: paintCans.value,
        });
        if (window.materialkuToast) {
            window.materialkuToast(`Berhasil menambahkan ${paintCans.value} kaleng ${prod.name} ke keranjang!`);
        }
    }
};

// Active category filter for featured section
const selectedCategoryFilter = ref('all');
const filteredFeaturedMaterials = computed(() => {
    if (selectedCategoryFilter.value === 'all') {
        return props.featuredMaterials || [];
    }
    return (props.featuredMaterials || []).filter(
        (m) => m.category?.slug === selectedCategoryFilter.value
    );
});

// Direct add to cart from card
const addProductDirect = (product) => {
    cart.addItem(product, 1);
    if (window.materialkuToast) {
        window.materialkuToast(`${product.name} telah ditambahkan ke keranjang.`);
    }
};
</script>

<template>
    <PublicLayout :setting="setting">
        <Head title="MATERIALKU - Web Pemesanan Produk Material Bangunan" />

        <!-- 1. HERO SECTION -->
        <section class="relative bg-gradient-to-b from-white via-slate-50/70 to-[#F8FAFC] pt-10 pb-16 lg:pt-14 lg:pb-20 border-b border-slate-200 overflow-hidden">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#e2e8f028_1px,transparent_1px),linear-gradient(to_bottom,#e2e8f028_1px,transparent_1px)] bg-[size:32px_32px] pointer-events-none"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    
                    <!-- Left Column: Copywriting & Value Propositions -->
                    <div class="lg:col-span-7 space-y-6">
                        <!-- Small Badge -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-secondary-800 text-xs font-bold tracking-wide shadow-2xs">
                            <Truck class="w-4 h-4 text-primary" />
                            <span>Pengiriman Armada Mandiri · Zona Jarak Per Km (Maks. {{ shippingConfig?.max_order_distance_km ?? 25 }} km)</span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="font-headline font-extrabold text-3xl sm:text-4xl lg:text-[44px] text-secondary-900 tracking-tight leading-[1.12]">
                            Hitung Material Akurat, <br class="hidden sm:inline" />
                            <span class="text-primary">Belanja Bangunan</span>
                            Tanpa Ribet Bikin Akun.
                        </h1>

                        <!-- Subtitle -->
                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl font-normal">
                            Masukkan dimensi bidang pekerjaan dan hitung otomatis hingga satuan dus atau kaleng dengan cadangan waste terukur. Estimasi ongkir dihitung transparan per kilometer langsung ke WhatsApp resmi toko.
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-wrap items-center gap-3.5 pt-1">
                            <Link
                                :href="route('calculator.index')"
                                class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-md shadow-primary/20 transition"
                            >
                                <Calculator class="w-4 h-4" />
                                <span>Mulai Kalkulator Proyek</span>
                            </Link>

                            <Link
                                :href="route('catalog.index')"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 font-headline font-bold text-sm rounded-xl transition hover:border-secondary-900 shadow-2xs"
                            >
                                <span>Jelajahi Katalog Lengkap</span>
                                <ArrowRight class="w-4 h-4 text-slate-500" />
                            </Link>
                        </div>

                        <!-- 4 Selling Points Badges -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-6 border-t border-slate-200/90">
                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 shadow-2xs">
                                <div class="w-7 h-7 rounded-lg bg-primary-50 text-primary flex items-center justify-center mb-2">
                                    <ShieldCheck class="w-4 h-4" />
                                </div>
                                <h4 class="font-bold text-xs text-secondary-900">100% Produk SNI</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Langsung dari distributor</p>
                            </div>

                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 shadow-2xs">
                                <div class="w-7 h-7 rounded-lg bg-tertiary-50 text-tertiary-600 flex items-center justify-center mb-2">
                                    <CheckCircle2 class="w-4 h-4" />
                                </div>
                                <h4 class="font-bold text-xs text-secondary-900">Harga Resmi Server</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Tervalidasi saat checkout</p>
                            </div>

                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 shadow-2xs">
                                <div class="w-7 h-7 rounded-lg bg-slate-100 text-secondary-800 flex items-center justify-center mb-2">
                                    <MapPin class="w-4 h-4" />
                                </div>
                                <h4 class="font-bold text-xs text-secondary-900">Ongkir Per Km</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Batas kirim maks. {{ shippingConfig?.max_order_distance_km ?? 25 }} km</p>
                            </div>

                            <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 shadow-2xs">
                                <div class="w-7 h-7 rounded-lg bg-primary-50 text-primary flex items-center justify-center mb-2">
                                    <MessageSquare class="w-4 h-4" />
                                </div>
                                <h4 class="font-bold text-xs text-secondary-900">Order Tamu Cepat</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5">Otomatis ke WhatsApp</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Interactive Quick Calculator Card -->
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                            <!-- Card Header -->
                            <div class="bg-secondary-900 text-white p-5 flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white">
                                        <Calculator class="w-4 h-4" />
                                    </div>
                                    <div>
                                        <h3 class="font-headline font-bold text-base">Kalkulator Cepat Ruang</h3>
                                        <p class="text-xs text-slate-400">Estimasi akurat satuan jual &amp; biaya</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    Live Hitung
                                </span>
                            </div>

                            <!-- Tabs Toggle -->
                            <div class="grid grid-cols-2 p-1.5 bg-slate-100 border-b border-slate-200 text-xs font-bold">
                                <button
                                    @click="activeTab = 'ceramic'"
                                    :class="activeTab === 'ceramic' ? 'bg-white text-primary shadow-xs' : 'text-slate-600 hover:text-secondary-900'"
                                    class="py-2.5 rounded-xl transition font-headline"
                                >
                                    Keramik Lantai (Dus)
                                </button>
                                <button
                                    @click="activeTab = 'paint'"
                                    :class="activeTab === 'paint' ? 'bg-white text-primary shadow-xs' : 'text-slate-600 hover:text-secondary-900'"
                                    class="py-2.5 rounded-xl transition font-headline"
                                >
                                    Cat Dinding & Plafon (Kaleng)
                                </button>
                            </div>

                            <!-- Form Body -->
                            <div class="p-5 space-y-4 text-xs">
                                <!-- TAB 1: KERAMIK -->
                                <div v-if="activeTab === 'ceramic'" class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Panjang Ruang (P)</label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    v-model.number="ceramicLength"
                                                    min="0.5"
                                                    step="0.5"
                                                    class="w-full pr-8 py-2 text-sm font-semibold rounded-lg border-slate-300 focus:border-primary focus:ring-primary/20"
                                                />
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">m</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Lebar Ruang (L)</label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    v-model.number="ceramicWidth"
                                                    min="0.5"
                                                    step="0.5"
                                                    class="w-full pr-8 py-2 text-sm font-semibold rounded-lg border-slate-300 focus:border-primary focus:ring-primary/20"
                                                />
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">m</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <label class="font-bold text-secondary-800">Cadangan / Potongan (Waste Buffer)</label>
                                            <span class="font-bold text-primary">{{ ceramicWaste }}%</span>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <button
                                                type="button"
                                                v-for="w in [5, 10, 15]"
                                                :key="w"
                                                @click="ceramicWaste = w"
                                                :class="ceramicWaste === w ? 'bg-primary text-white border-primary' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                                                class="py-1.5 rounded-lg border font-semibold text-xs transition"
                                            >
                                                {{ w }}% {{ w === 10 ? '(Standar)' : '' }}
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Calculation Breakdown Box -->
                                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                                        <div class="flex justify-between text-slate-600">
                                            <span>Luas Bersih Lantai:</span>
                                            <span class="font-semibold text-secondary-900">{{ ceramicArea }} m²</span>
                                        </div>
                                        <div class="flex justify-between text-slate-600">
                                            <span>Kebutuhan + Waste ({{ ceramicWaste }}%):</span>
                                            <span class="font-semibold text-secondary-900">{{ ceramicRequiredArea }} m²</span>
                                        </div>
                                        <div class="pt-2 border-t border-slate-200 flex items-baseline justify-between">
                                            <div>
                                                <span class="text-[11px] text-slate-500 block">Rekomendasi Beli:</span>
                                                <span class="font-headline font-extrabold text-2xl text-primary leading-none">
                                                    {{ ceramicBoxes }} Dus
                                                </span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-[11px] text-slate-500 block">Estimasi Biaya:</span>
                                                <span class="font-headline font-bold text-base text-secondary-900">
                                                    {{ formatRupiah(ceramicTotalCost) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 2: CAT -->
                                <div v-else class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Panjang Dinding</label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    v-model.number="paintLength"
                                                    min="1"
                                                    step="0.5"
                                                    class="w-full pr-8 py-2 text-sm font-semibold rounded-lg border-slate-300 focus:border-primary focus:ring-primary/20"
                                                />
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">m</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Tinggi Dinding</label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    v-model.number="paintHeight"
                                                    min="1"
                                                    step="0.5"
                                                    class="w-full pr-8 py-2 text-sm font-semibold rounded-lg border-slate-300 focus:border-primary focus:ring-primary/20"
                                                />
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">m</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Luas Bukaan (Pintu/Jendela)</label>
                                            <div class="relative">
                                                <input
                                                    type="number"
                                                    v-model.number="paintOpeningArea"
                                                    min="0"
                                                    step="0.5"
                                                    class="w-full pr-8 py-2 text-sm font-semibold rounded-lg border-slate-300 focus:border-primary focus:ring-primary/20"
                                                />
                                                <span class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 font-medium">m²</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block font-bold text-secondary-800 mb-1">Jumlah Lapisan</label>
                                            <div class="grid grid-cols-2 gap-1">
                                                <button
                                                    type="button"
                                                    v-for="c in [2, 3]"
                                                    :key="c"
                                                    @click="paintCoats = c"
                                                    :class="paintCoats === c ? 'bg-primary text-white border-primary' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100'"
                                                    class="py-2 rounded-lg border font-semibold text-xs transition"
                                                >
                                                    {{ c }} Lapis
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Calculation Breakdown Box -->
                                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                                        <div class="flex justify-between text-slate-600">
                                            <span>Luas Bersih Dinding:</span>
                                            <span class="font-semibold text-secondary-900">{{ paintNetArea }} m²</span>
                                        </div>
                                        <div class="flex justify-between text-slate-600">
                                            <span>Liter Cat Dibutuhkan:</span>
                                            <span class="font-semibold text-secondary-900">{{ paintLitersNeeded }} Liter</span>
                                        </div>
                                        <div class="pt-2 border-t border-slate-200 flex items-baseline justify-between">
                                            <div>
                                                <span class="text-[11px] text-slate-500 block">Rekomendasi Beli:</span>
                                                <span class="font-headline font-extrabold text-2xl text-primary leading-none">
                                                    {{ paintCans }} Kaleng (5L)
                                                </span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-[11px] text-slate-500 block">Estimasi Biaya:</span>
                                                <span class="font-headline font-bold text-base text-secondary-900">
                                                    {{ formatRupiah(paintTotalCost) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Button: Add to Cart -->
                                <button
                                    @click="addHeroCalculationToCart"
                                    type="button"
                                    class="w-full flex items-center justify-center gap-2 py-3.5 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-md shadow-primary/20 transition transform active:scale-98"
                                >
                                    <ShoppingCart class="w-4 h-4" />
                                    <span>+ Masukkan Hasil Hitungan ke Keranjang</span>
                                </button>

                                <p class="text-[11px] text-center text-slate-400 italic">
                                    *Perhitungan estimasi otomatis berdasarkan spesifikasi kemasan toko mitra resmi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. TOKO FISIK MITRA & GUDANG MATERIAL (HUBUNGI TOKO) -->
        <section id="kontak-toko" class="py-12 bg-[#F8FAFC] border-b border-slate-200 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-5">
                            <span class="bg-primary-50 text-primary-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                LOKASI GUDANG &amp; TOKO FISIK
                            </span>
                            <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900">
                                {{ setting?.store_name || 'TB. Mandiri Sejahtera Abadi' }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Gedung pusat keagenan semen, keramik grosir, cat dinding, serta besi konstruksi bersertifikasi SNI. Memiliki armada truk mandiri siap kirim ke seluruh wilayah Lampung.
                            </p>

                            <div class="space-y-3 pt-2 text-xs text-slate-600">
                                <div class="flex items-start gap-3">
                                    <MapPin class="w-4 h-4 text-primary shrink-0 mt-0.5" />
                                    <div>
                                        <p class="font-bold text-secondary-900">Alamat Toko &amp; Gudang:</p>
                                        <p>{{ setting?.store_address || 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <Clock class="w-4 h-4 text-tertiary-600 shrink-0 mt-0.5" />
                                    <div>
                                        <p class="font-bold text-secondary-900">Jam Operasional Layanan Toko:</p>
                                        <p>
                                            Senin - Sabtu: {{ setting?.weekday_hours || '07.30 – 17.00 WIB' }} • Minggu: {{ setting?.sunday_hours || '08.00 – 14.00 WIB' }}
                                        </p>
                                        <p v-if="setting?.holiday_note" class="mt-1 text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg inline-block">
                                            ℹ️ {{ setting.holiday_note }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-2 flex flex-wrap gap-3">
                                <a
                                    :href="`https://wa.me/${setting?.store_whatsapp || '6281234567890'}?text=${encodeURIComponent('Halo ' + (setting?.store_name || 'Toko Mandiri Sejahtera') + ', saya ingin tanya ketersediaan stok...')}`"
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-tertiary-600 hover:bg-tertiary-500 text-white rounded-xl text-xs font-bold transition shadow-sm"
                                >
                                    <MessageSquare class="w-4 h-4" />
                                    <span>Chat Langsung Admin Toko</span>
                                </a>

                                <Link
                                    :href="route('contact.index')"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 rounded-xl text-xs font-bold transition shadow-xs group"
                                >
                                    <span>Buka Peta &amp; Info Lengkap</span>
                                    <ArrowRight class="w-4 h-4 text-primary group-hover:translate-x-0.5 transition" />
                                </Link>
                            </div>
                        </div>

                        <!-- Warehouse Photo Card -->
                        <div class="lg:col-span-5 relative rounded-2xl overflow-hidden shadow-lg border border-slate-200 group h-full min-h-[280px] bg-slate-900">
                            <img
                                src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=900&auto=format&fit=crop"
                                alt="Gedung Pusat Toko TB. Mandiri Sejahtera Abadi"
                                class="w-full h-full object-cover min-h-[280px] group-hover:scale-105 transition duration-500 opacity-90"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>

                            <div class="absolute top-4 left-4">
                                <span class="bg-primary/95 text-white text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider shadow-md">
                                    GUDANG PUSAT 500+ TON
                                </span>
                            </div>

                            <div class="absolute bottom-4 left-4 right-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                                <span class="bg-slate-900/90 backdrop-blur-md px-3 py-1.5 rounded-xl border border-slate-700/80 font-bold text-xs text-white shadow-md">
                                    🏢 Gedung Pusat Toko {{ setting?.store_name || 'TB. Mandiri Sejahtera' }}
                                </span>
                                <span class="bg-tertiary-600/95 text-white px-2.5 py-1 rounded-lg font-bold text-[11px] shadow-sm flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    Stok Siap Kirim
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. KATEGORI MATERIAL TERBANYAK (DATA VALID DATABASE) -->
        <section class="py-16 bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-primary font-bold text-xs uppercase tracking-widest font-headline">
                            DATA KATALOG & PERMINTAAN AKTUAL
                        </span>
                        <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900 mt-1">
                            Kategori Material Terbanyak
                        </h2>
                        <p class="text-sm text-slate-500 mt-2 max-w-2xl">
                            Disusun langsung dari {{ totalActiveMaterials || 0 }} material aktif di katalog serta akumulasi unit pesanan valid toko.
                        </p>
                    </div>
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline shrink-0"
                    >
                        <span>Lihat Semua Katalog</span>
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>

                <div
                    v-if="categories && categories.length > 0"
                    class="flex flex-wrap justify-center gap-5"
                >
                    <Link
                        v-for="(cat, idx) in categories"
                        :key="cat.id"
                        :href="route('catalog.index', { category: cat.slug })"
                        :class="categories.length === 6 ? 'lg:w-[calc(33.333%-0.834rem)]' : (categories.length === 5 ? 'lg:w-[calc(20%-1rem)]' : 'lg:w-[calc(25%-0.9375rem)]')"
                        class="w-full sm:w-[calc(50%-0.625rem)] p-5 rounded-2xl bg-slate-50 hover:bg-white border border-slate-200 hover:border-primary/50 hover:shadow-lg transition group flex flex-col justify-between gap-4"
                    >
                        <div class="flex items-start justify-between gap-3">
                            <div
                                :class="getCategoryMeta(cat.slug).accent"
                                class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 group-hover:scale-105 transition duration-300"
                            >
                                <component :is="getCategoryMeta(cat.slug).icon" class="w-6 h-6" />
                            </div>
                            <span
                                :class="idx === 0 ? 'bg-primary text-white' : 'bg-white text-slate-600 border border-slate-200'"
                                class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider"
                            >
                                #{{ idx + 1 }} Terbanyak
                            </span>
                        </div>

                        <div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 group-hover:text-primary transition">
                                {{ cat.name }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                {{ getCategoryMeta(cat.slug).subtitle }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-extrabold text-secondary-900 tabular-nums">{{ cat.materials_count }}</span>
                                <span class="text-slate-500 ml-1">Produk Aktif</span>
                            </div>
                            <div class="text-right">
                                <span v-if="cat.total_ordered_qty > 0" class="font-bold text-tertiary-700 tabular-nums">
                                    {{ cat.total_ordered_qty }} unit dipesan
                                </span>
                                <span v-else-if="cat.min_price" class="font-semibold text-slate-600 tabular-nums">
                                    Mulai {{ formatRupiah(cat.min_price) }}
                                </span>
                            </div>
                        </div>
                    </Link>
                </div>

                <div v-else class="p-8 rounded-2xl bg-slate-50 border border-slate-200 text-center text-sm text-slate-500">
                    Belum ada kategori material aktif di katalog saat ini.
                </div>
            </div>
        </section>

        <!-- 3. MATERIAL TERLARIS SIAP KIRIM ARMADA TOKO -->
        <section class="py-16 bg-[#F8FAFC]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header + Filter Tabs (Bertumpuk Rapi) -->
                <div class="space-y-5 mb-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider mb-1">
                                <span class="w-2 h-2 rounded-full bg-primary"></span>
                                Stok Fisik Tersedia di Gudang
                            </div>
                            <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900">
                                Material Terlaris Siap Kirim Armada Toko
                            </h2>
                        </div>
                        <Link
                            :href="route('catalog.index')"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline shrink-0"
                        >
                            <span>Lihat Semua Produk</span>
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                    </div>

                    <!-- Category Filter Buttons (Dinamis dari DB) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            @click="selectedCategoryFilter = 'all'"
                            :class="selectedCategoryFilter === 'all' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-bold transition shadow-xs cursor-pointer"
                        >
                            Semua ({{ totalActiveMaterials || featuredMaterials?.length || 0 }})
                        </button>
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            @click="selectedCategoryFilter = cat.slug"
                            :class="selectedCategoryFilter === cat.slug ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100'"
                            class="px-4 py-2 rounded-xl border text-xs font-bold transition shadow-xs cursor-pointer"
                        >
                            {{ cat.name }} ({{ cat.materials_count }})
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div
                        v-for="mat in filteredFeaturedMaterials"
                        :key="mat.id"
                        class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg hover:border-slate-300 transition duration-300 flex flex-col group"
                    >
                        <!-- Card Image Area -->
                        <Link
                            :href="route('catalog.show', mat.slug)"
                            class="relative h-44 bg-slate-100 overflow-hidden flex items-center justify-center"
                        >
                            <img
                                v-if="mat.image_path"
                                :src="mat.image_path"
                                :alt="mat.name"
                                loading="lazy"
                                class="w-full h-full object-contain p-2 transition duration-500"
                            />
                            <div v-else class="text-slate-300">
                                <Layers v-if="mat.calculation_type === 'ceramic'" class="w-16 h-16" />
                                <Sparkles v-else-if="mat.calculation_type === 'paint'" class="w-16 h-16" />
                                <Building2 v-else class="w-16 h-16" />
                            </div>

                            <!-- Top Badges -->
                            <div class="absolute top-2.5 left-2.5 right-2.5 flex items-center justify-between gap-1 pointer-events-none">
                                <span
                                    :class="mat.stock_badge === 'Stok Menipis' ? 'bg-amber-500/95' : 'bg-emerald-600/95'"
                                    class="text-white text-[10px] font-bold px-2 py-0.5 rounded-md shadow-xs"
                                >
                                    {{ mat.stock_badge || 'Tersedia' }}
                                </span>
                                <span
                                    v-if="mat.spec_badge"
                                    class="bg-secondary-900/90 backdrop-blur-xs text-white text-[10px] font-semibold px-2 py-0.5 rounded-md shadow-xs"
                                >
                                    {{ mat.spec_badge }}
                                </span>
                            </div>
                        </Link>

                        <!-- Card Body -->
                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-primary">
                                        {{ mat.category?.name || 'Material Bangunan' }}
                                    </span>
                                    <span
                                        v-if="mat.calculator_enabled"
                                        class="text-[10px] font-bold text-tertiary-700 bg-tertiary-50 px-1.5 py-0.5 rounded inline-flex items-center gap-1"
                                    >
                                        <Calculator class="w-2.5 h-2.5" />
                                        Kalkulator
                                    </span>
                                </div>
                                <Link
                                    :href="route('catalog.show', mat.slug)"
                                    class="block font-headline font-bold text-sm text-secondary-900 mt-1 line-clamp-2 leading-snug group-hover:text-primary transition min-h-[40px]"
                                >
                                    {{ mat.name }}
                                </Link>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed min-h-[32px]">
                                    {{ mat.description }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex flex-col gap-3">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div>
                                        <span class="font-headline font-extrabold text-lg text-secondary-900 tabular-nums">
                                            {{ formatRupiah(mat.price) }}
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-500"> / {{ mat.sale_unit }}</span>
                                    </div>
                                    <span v-if="mat.sub_price_badge" class="text-[10px] text-slate-600 font-semibold bg-slate-100 px-2 py-0.5 rounded shrink-0">
                                        {{ mat.sub_price_badge }}
                                    </span>
                                </div>

                                <!-- Action Buttons -->
                                <div class="grid grid-cols-2 gap-2">
                                    <Link
                                        v-if="mat.calculator_enabled"
                                        :href="route('calculator.index', { product: mat.slug })"
                                        class="flex items-center justify-center gap-1 py-2 px-2.5 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 rounded-xl font-headline font-bold text-[11px] transition"
                                    >
                                        <Calculator class="w-3.5 h-3.5 text-primary" />
                                        <span>Hitung</span>
                                    </Link>
                                    <Link
                                        v-else
                                        :href="route('catalog.show', mat.slug)"
                                        class="flex items-center justify-center gap-1 py-2 px-2.5 bg-white hover:bg-slate-50 text-secondary-800 border border-slate-200 rounded-xl font-headline font-semibold text-[11px] transition"
                                    >
                                        <span>Detail</span>
                                    </Link>

                                    <button
                                        @click="addProductDirect(mat)"
                                        class="flex items-center justify-center gap-1 py-2 px-2.5 bg-primary hover:bg-primary-600 text-white rounded-xl font-headline font-bold text-[11px] transition shadow-2xs"
                                    >
                                        <ShoppingCart class="w-3.5 h-3.5" />
                                        <span>Keranjang</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom CTA to Full Catalog -->
                <div class="mt-10 text-center">
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex items-center gap-2 px-7 py-3.5 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 font-headline font-bold text-sm rounded-xl transition shadow-2xs hover:border-primary hover:text-primary group"
                    >
                        <span>Buka Katalog Lengkap Material Bangunan</span>
                        <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- 4. CARA PEMESANAN (3 LANGKAH BELANJA TANPA AKUN) -->
        <section id="cara-pesan" class="py-16 bg-white border-b border-slate-200 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                    <div>
                        <span class="text-primary font-bold text-xs uppercase tracking-widest font-headline">
                            ALUR PEMESANAN EFISIEN
                        </span>
                        <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900 mt-1">
                            3 Langkah Belanja Tanpa Perlu Daftar Akun
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-md">
                        Hitung dimensi proyek atau pilih material langsung, lalu tentukan titik lokasi pengiriman di peta zona per km.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- 3 Steps Stacked Cleanly -->
                    <div class="lg:col-span-6 space-y-4">
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary text-white font-headline font-extrabold text-sm flex items-center justify-center shrink-0">
                                01
                            </div>
                            <div>
                                <h3 class="font-headline font-bold text-base text-secondary-900">
                                    Input Dimensi atau Pilih Katalog
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                    Masukkan panjang &amp; lebar bidang di kalkulator. Sistem otomatis mengonversi ke dus atau kaleng plus cadangan waste 5–15%.
                                </p>
                            </div>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-secondary-900 text-white font-headline font-extrabold text-sm flex items-center justify-center shrink-0">
                                02
                            </div>
                            <div>
                                <h3 class="font-headline font-bold text-base text-secondary-900">
                                    Tentukan Titik Zona &amp; Checkout Tamu
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                    Pilih lokasi proyek pada peta GIS (maksimal 25 km dari gudang) untuk menghitung estimasi ongkir per kilometer, lalu simpan pesanan.
                                </p>
                            </div>
                        </div>

                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-tertiary-600 text-white font-headline font-extrabold text-sm flex items-center justify-center shrink-0">
                                03
                            </div>
                            <div>
                                <h3 class="font-headline font-bold text-base text-secondary-900">
                                    Konfirmasi Otomatis via WhatsApp
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed mt-1">
                                    Klik tombol WhatsApp dengan format pesanan terstruktur yang terisi otomatis tanpa perlu mengetik ulang rincian material.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Mockup WhatsApp Preview Box -->
                    <div class="lg:col-span-6 bg-secondary-950 text-slate-200 rounded-2xl p-6 sm:p-7 border border-secondary-800 shadow-xl">
                        <div class="flex items-center justify-between pb-4 border-b border-secondary-800 mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-tertiary-600 flex items-center justify-center text-white">
                                    <MessageSquare class="w-4 h-4" />
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-white">Pratinjau Format WhatsApp Toko</h4>
                                    <p class="text-[11px] text-slate-400">Tersusun otomatis setelah checkout berhasil</p>
                                </div>
                            </div>
                            <span class="text-[11px] bg-secondary-800 text-slate-300 px-2.5 py-1 rounded-full font-mono">
                                wa.me
                            </span>
                        </div>

                        <div class="bg-secondary-900/90 rounded-xl p-5 border border-secondary-800 font-mono text-xs text-slate-300 space-y-2.5 leading-relaxed">
                            <p class="text-white">
                                Halo Admin {{ setting?.store_name || 'TB. Mandiri Sejahtera Abadi' }}, saya ingin mengonfirmasi pesanan berikut.
                            </p>
                            <div class="text-primary-300 font-bold">
                                Kode: MK-20261202-A7K9<br />
                                Nama: Budi Santoso
                            </div>
                            <div>
                                Detail material:<br />
                                1. Keramik Granit 60x60 — 10 dus × Rp85.000 = Rp850.000<br />
                                2. Cat Tembok Interior 5L — 2 kaleng × Rp150.000 = Rp300.000
                            </div>
                            <div class="pt-2 border-t border-secondary-800 text-white font-bold">
                                Estimasi biaya material: Rp1.150.000<br />
                                <span class="text-emerald-400 text-[11px] font-normal">Jarak pengiriman: 3.8 km (Zona 1 · Pickup Bak) · Ongkir per km: Rp28.000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. INFORMASI PENGIRIMAN & KETENTUAN LOGISTIK -->
        <section id="informasi-pengiriman" class="py-16 bg-[#F8FAFC] border-b border-slate-200 scroll-mt-20">
            <!-- Anchor alias for backward compatibility -->
            <div id="armada-pengiriman" class="-mt-20 pt-20"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="text-primary font-bold text-xs uppercase tracking-widest font-headline">
                            LAYANAN LOGISTIK & PENGIRIMAN
                        </span>
                        <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900 mt-1">
                            Informasi Pengiriman & Ketentuan Ongkir
                        </h2>
                    </div>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                        <p class="text-xs text-slate-500 max-w-sm">
                            Informasi lengkap area layanan pengiriman, skema ongkir transparan, dan armada mandiri toko tanpa kurir pihak ketiga untuk menjamin keutuhan semen, cat, dan keramik.
                        </p>
                        <Link
                            :href="route('shipping.info')"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-300 hover:border-primary text-secondary-900 hover:text-primary text-xs font-bold rounded-xl transition shadow-xs shrink-0"
                        >
                            <span>Panduan Lengkap & FAQ</span>
                            <ArrowRight class="w-3.5 h-3.5 text-primary" />
                        </Link>
                    </div>
                </div>

                <!-- 3 Pilar Informasi Pengiriman (Area Layanan, Ketentuan Ongkir, Ketentuan Kirim) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Pilar 1: Area Layanan -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-primary-50 text-primary flex items-center justify-center mb-3">
                                <MapPin class="w-5 h-5" />
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1.5">
                                Area Layanan Toko
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Melayani pengiriman ke seluruh <span class="font-semibold text-secondary-900">Kota Bandar Lampung, Kab. Lampung Selatan, dan Kab. Pesawaran</span> berdasarkan zona jarak per km dengan batas pemesanan maksimal 25 km langsung ke lokasi proyek atau rumah.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-[11px] text-tertiary-700 font-bold">
                            <CheckCircle2 class="w-4 h-4 shrink-0 text-tertiary-600" />
                            <span>Jangkauan Luas & Tepat Alamat</span>
                        </div>
                    </div>

                    <!-- Pilar 2: Ketentuan Ongkir -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-tertiary-50 text-tertiary-700 flex items-center justify-center mb-3">
                                <Truck class="w-5 h-5" />
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1.5">
                                Biaya & Ketentuan Ongkir
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Ongkir transparan dihitung per kilometer berdasarkan zona jarak tempuh armada toko. <span class="font-semibold text-secondary-900">Gratis Ongkir</span> untuk pembelanjaan proyek mulai Rp 1,5 jt pada Zona 1 (0–5 km) dari gudang pusat.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-[11px] text-primary font-bold">
                            <CheckCircle2 class="w-4 h-4 shrink-0 text-primary" />
                            <span>Tarif Adil & Dikonfirmasi di Awal</span>
                        </div>
                    </div>

                    <!-- Pilar 3: Ketentuan Kirim -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-3">
                                <Clock class="w-5 h-5" />
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1.5">
                                Jadwal & Ketentuan Kirim
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pesanan terkonfirmasi sebelum <span class="font-semibold text-secondary-900">14.00 WIB</span> dikirim di hari yang sama (Sameday). Pengiriman dilengkapi tenaga bongkar muat toko berhati-hati menangani barang pecah belah.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-[11px] text-blue-700 font-bold">
                            <CheckCircle2 class="w-4 h-4 shrink-0 text-blue-600" />
                            <span>Sameday & Bebas Khawatir Rusak</span>
                        </div>
                    </div>
                </div>

                <!-- Sub-header Armada Mandiri -->
                <div class="mb-5 flex items-center justify-between">
                    <h3 class="font-headline font-bold text-base text-secondary-900 flex items-center gap-2">
                        <span>Pilihan Armada Mandiri Toko</span>
                        <span class="text-xs font-normal text-slate-500">(Disesuaikan dengan volume barang)</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Vehicle 1: Truk Engkel -->
                    <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary flex items-center justify-center">
                                    <Truck class="w-6 h-6" />
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-md bg-slate-100 text-secondary-800">
                                    Kapasitas s/d 4 Ton
                                </span>
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1">
                                Truk Engkel 4 Roda
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                Ideal untuk pengiriman semen, bata ringan, hebel, pasir curah, atau keramik volume sedang ke area perumahan.
                            </p>
                        </div>
                        <ul class="text-xs text-slate-600 space-y-1.5 pt-4 border-t border-slate-100">
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Muat s/d 80 sak semen / 120 dus keramik</li>
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Bisa masuk jalan perumahan lebar 3-4 meter</li>
                        </ul>
                    </div>

                    <!-- Vehicle 2: Pickup Bak -->
                    <div class="p-6 rounded-2xl bg-white border-2 border-primary/30 shadow-md flex flex-col justify-between relative">
                        <span class="absolute -top-3 right-6 bg-primary text-white text-[10px] font-extrabold px-3 py-0.5 rounded-full uppercase tracking-wider">
                            Paling Cepat
                        </span>
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-primary text-white flex items-center justify-center">
                                    <Truck class="w-6 h-6" />
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-md bg-primary-50 text-primary-800">
                                    Kapasitas s/d 1.5 Ton
                                </span>
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1">
                                Pickup Bak Terbuka
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                Bahan cepat seperti kaleng cat, pipa PVC, fitting sanitari, keramik jumlah sedang, dan perkakas tukang.
                            </p>
                        </div>
                        <ul class="text-xs text-slate-600 space-y-1.5 pt-4 border-t border-slate-100">
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Kirim cepat sameday (1-3 jam)</li>
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Fleksibel masuk gang & jalan sempit</li>
                        </ul>
                    </div>

                    <!-- Vehicle 3: Truk Cold Diesel -->
                    <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-secondary-800 flex items-center justify-center">
                                    <Truck class="w-6 h-6" />
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-1 rounded-md bg-slate-100 text-secondary-800">
                                    Kapasitas s/d 10 Ton
                                </span>
                            </div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 mb-1">
                                Truk Cold Diesel / Tronton
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                Untuk proyek konstruksi skala besar: pengiriman besi beton batangan, baja ringan panjang, semen grosir sak berton-ton.
                            </p>
                        </div>
                        <ul class="text-xs text-slate-600 space-y-1.5 pt-4 border-t border-slate-100">
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Muat besi panjang 12 meter utuh</li>
                            <li class="flex items-center gap-2"><Check class="w-3.5 h-3.5 text-tertiary-600" /> Penjadwalan langsung dengan mandor proyek</li>
                        </ul>
                    </div>
                </div>

                <!-- Jangkauan Pengiriman Notice & WhatsApp Consultation -->
                <div class="mt-8 p-4 bg-white rounded-xl border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
                    <div class="flex items-center gap-3">
                        <MapPin class="w-5 h-5 text-primary shrink-0" />
                        <div>
                            <span class="font-bold text-secondary-900">Jangkauan Wilayah Layanan:</span>
                            <span class="text-slate-600 ml-1">Kota Bandar Lampung, Kab. Lampung Selatan (Natar, Jati Agung, Tj. Bintang), dan Kab. Pesawaran.</span>
                        </div>
                    </div>
                    <a
                        :href="`https://wa.me/${setting?.store_whatsapp || '6281234567890'}?text=${encodeURIComponent('Halo Admin MATERIALKU, saya mau tanya estimasi ongkir dan jangkauan kirim ke lokasi saya...')}`"
                        target="_blank"
                        class="text-primary font-bold hover:underline inline-flex items-center gap-1 shrink-0"
                    >
                        <span>Cek Estimasi Ongkir ke Alamat Anda</span>
                        <ArrowRight class="w-3.5 h-3.5" />
                    </a>
                </div>
            </div>
        </section>

        <!-- 6. TESTIMONI PELANGGAN (DINAMIS DARI DATABASE) -->
        <section v-if="testimonials && testimonials.length > 0" class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                    <span class="text-primary font-bold text-xs uppercase tracking-widest font-headline">
                        PENGALAMAN PELANGGAN
                    </span>
                    <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-secondary-900">
                        Dipercaya Kontraktor &amp; Renovasi Mandiri
                    </h2>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-slate-800">
                        <Star class="w-4 h-4 fill-amber-400 text-amber-400" />
                        <span>{{ averageRating || 5 }} / 5.0</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600 font-semibold">Dari {{ testimonialsCount || testimonials.length }} ulasan pelanggan</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        v-for="(t, idx) in testimonials"
                        :key="t.id"
                        class="p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between gap-4"
                    >
                        <div class="space-y-3">
                            <div class="flex text-amber-400">
                                <Star
                                    v-for="i in 5"
                                    :key="i"
                                    :class="i <= t.rating ? 'fill-current text-amber-400' : 'text-slate-300'"
                                    class="w-4 h-4"
                                />
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                "{{ t.comment }}"
                            </p>
                        </div>
                        <div class="pt-3 border-t border-slate-200/80 flex items-center gap-3">
                            <div
                                :class="avatarColors[idx % avatarColors.length]"
                                class="w-9 h-9 rounded-full text-white font-bold text-xs flex items-center justify-center shrink-0"
                            >
                                {{ getInitials(t.customer_name) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-xs text-secondary-900">{{ t.customer_name }}</h4>
                                <p class="text-[11px] text-slate-500">
                                    {{ t.customer_role || 'Pelanggan Terverifikasi' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. EXECUTIVE CTA BANNER -->
        <section class="pb-4 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-secondary-900 rounded-3xl p-8 sm:p-12 text-white border border-secondary-800 shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                    <div class="space-y-3 max-w-2xl">
                        <span class="text-primary-300 font-bold text-xs uppercase tracking-widest">
                            KONSULTASI PROYEK GRATIS
                        </span>
                        <h2 class="font-headline font-extrabold text-2xl sm:text-3xl text-white tracking-tight">
                            Punya Denah atau Rencana Renovasi Sendiri?
                        </h2>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Kirimkan sketsa atau ukuran ruangan Anda via WhatsApp. Tim {{ setting?.store_name || 'TB. Mandiri Sejahtera Abadi' }} siap membantu menyusun rincian material dan jadwal pengiriman armada.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row lg:flex-col gap-3 shrink-0">
                        <a
                            :href="`https://wa.me/${setting?.store_whatsapp || '6281234567890'}?text=${encodeURIComponent('Halo Admin MATERIALKU, saya punya sketsa denah renovasi dan ingin dibantu hitung estimasi material...')}`"
                            target="_blank"
                            class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-lg shadow-primary/25 transition"
                        >
                            <MessageSquare class="w-4 h-4" />
                            <span>Konsultasi via WhatsApp</span>
                        </a>
                        <p class="text-[11px] text-slate-400 text-center">
                            Jam operasional: Senin–Sabtu {{ setting?.weekday_hours || '07.30 – 17.00 WIB' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
