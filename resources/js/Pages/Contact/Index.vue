<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import GisZoneMap from '@/Components/GisZoneMap.vue';
import {
    MapPin,
    Clock,
    Phone,
    MessageCircle,
    ChevronDown,
    ChevronUp,
    Store,
    HelpCircle,
    CheckCircle2,
    ArrowRight,
    FileText,
    Banknote,
    XCircle,
    Ruler,
    ShoppingCart,
} from 'lucide-vue-next';

const props = defineProps({
    setting: Object,
    shippingConfig: Object,
});

const gisSectionRef = ref(null);
const scrollToGis = () => {
    if (gisSectionRef.value) {
        gisSectionRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
};

// --- FAQ State ---
const openFaq = ref(null);

const faqs = [
    {
        id: 1,
        icon: FileText,
        question: 'Apakah ada nota atau faktur resmi dari toko?',
        answer:
            'Ya, setiap transaksi pembelian akan mendapatkan nota resmi dari toko yang mencantumkan rincian barang, jumlah, dan total harga. Nota dapat diberikan secara fisik saat pengiriman atau dikirim via WhatsApp dalam format digital.',
    },
    {
        id: 2,
        icon: Banknote,
        question: 'Apakah perlu DP (uang muka) sebelum barang dikirim?',
        answer:
            'Untuk pesanan di bawah Rp 2.000.000, pembayaran bisa COD (bayar saat barang tiba). Untuk pesanan di atas Rp 2.000.000 atau material potong/custom (seperti hebel, baja ringan, keramik volume besar), diperlukan DP minimal 50% terlebih dahulu sebelum armada berangkat.',
    },
    {
        id: 3,
        icon: XCircle,
        question: 'Bagaimana cara membatalkan pesanan yang sudah diajukan?',
        answer:
            'Pembatalan pesanan dapat dilakukan dengan menghubungi kami via WhatsApp sebelum armada pengiriman berangkat. Jika pesanan sudah dalam proses pengiriman, pembatalan tidak dapat dilakukan. Untuk pesanan yang sudah membayar DP dan dibatalkan sebelum barang disiapkan, DP dapat dikembalikan penuh dalam 1-2 hari kerja.',
    },
    {
        id: 4,
        icon: Ruler,
        question: 'Ruangan saya berbentuk L, bagaimana cara menghitung di kalkulator?',
        answer:
            'Untuk ruangan berbentuk L, hitung dengan membagi ruangan menjadi dua persegi panjang terpisah. Misalnya bagian A (5m × 4m = 20m²) dan bagian B (3m × 2m = 6m²). Masukkan angka pertama ke kalkulator, catat hasilnya, lalu masukkan angka kedua dan tambahkan keduanya. Jika bingung, hubungi kami via WhatsApp dan tim kami siap membantu kalkulasi.',
    },
    {
        id: 5,
        icon: ShoppingCart,
        question: 'Apakah ada minimum pembelian?',
        answer:
            'Tidak ada minimum pembelian untuk pengambilan langsung di toko (self-pickup). Namun untuk layanan pengiriman, minimum pembelian adalah Rp 500.000 untuk Zona 1 (dalam kota Bandar Lampung) dan Rp 1.000.000 untuk Zona 2 (pinggiran kota/luar kota). Hal ini dikarenakan biaya armada dan tenaga angkut yang perlu diperhitungkan.',
    },
];

function toggleFaq(id) {
    openFaq.value = openFaq.value === id ? null : id;
}

// WhatsApp link builder
function waLink(message = '') {
    const number = props.setting?.store_whatsapp ?? '6281234567890';
    const encoded = encodeURIComponent(message || 'Halo, saya ingin bertanya mengenai produk di MATERIALKU.');
    return `https://wa.me/${number}?text=${encoded}`;
}

const operasionalHours = computed(() => [
    { day: 'Senin – Sabtu', hours: props.setting?.weekday_hours || '07.30 – 17.00 WIB', open: true },
    { day: 'Minggu', hours: props.setting?.sunday_hours || '08.00 – 14.00 WIB', open: true },
]);
</script>

<template>
    <Head title="Hubungi Toko & Peta Zona Per Km – MATERIALKU" />
    <PublicLayout :setting="setting">
        <!-- ===== HERO HEADER ===== -->
        <section class="bg-white py-10 sm:py-12 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-5">
                    <Link :href="route('home')" class="hover:text-primary transition font-medium">Beranda</Link>
                    <span>/</span>
                    <span class="text-secondary-900 font-semibold">Hubungi Toko &amp; Peta GIS</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-primary-50 text-primary-700 font-headline font-bold text-xs uppercase tracking-wider mb-3">
                            LAYANAN PELANGGAN &amp; PEMETAAN ZONA
                        </span>
                        <h1 class="font-headline font-extrabold text-3xl sm:text-4xl text-secondary-900 tracking-tight mb-3">
                            Hubungi Toko &amp; Peta Zona Per Km
                        </h1>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Konsultasikan stok, harga grosir, serta cek estimasi jarak dan ongkos kirim per kilometer dari gudang <span class="font-semibold text-secondary-900">{{ setting?.store_name ?? 'TB. Mandiri Sejahtera Abadi' }}</span>.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a
                            :href="waLink()"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2.5 bg-tertiary-600 hover:bg-tertiary-500 text-white font-headline font-bold px-6 py-3.5 rounded-xl shadow-md transition text-sm"
                        >
                            <MessageCircle class="w-5 h-5" />
                            <span>Chat Admin WhatsApp</span>
                        </a>
                        <button
                            type="button"
                            @click="scrollToGis"
                            class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-secondary-900 border border-slate-300 font-headline font-bold px-5 py-3.5 rounded-xl transition text-sm"
                        >
                            <MapPin class="w-4 h-4 text-primary" />
                            <span>Cek Jarak di Peta</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== INFO CARDS ===== -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Alamat -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col gap-4">
                    <div class="w-11 h-11 bg-primary-50 rounded-xl flex items-center justify-center">
                        <MapPin class="w-5 h-5 text-primary" />
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-secondary-900 text-base mb-1">Alamat Toko &amp; Gudang</h3>
                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            {{ setting?.store_address ?? 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung' }}
                        </p>
                    </div>
                    <button
                        @click="scrollToGis"
                        class="inline-flex items-center gap-1 text-primary text-xs font-bold hover:underline mt-auto cursor-pointer"
                    >
                        <span>Lihat di Peta Zona Per Km</span>
                        <ArrowRight class="w-4 h-4" />
                    </button>
                </div>

                <!-- Jam Operasional -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col gap-4">
                    <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center">
                        <Clock class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-secondary-900 text-base mb-3">Jam Operasional</h3>
                        <ul class="space-y-2">
                            <li
                                v-for="item in operasionalHours"
                                :key="item.day"
                                class="flex justify-between items-center text-xs sm:text-sm"
                            >
                                <span class="text-slate-600">{{ item.day }}</span>
                                <span class="text-tertiary-700 font-semibold tabular-nums">
                                    {{ item.hours }}
                                </span>
                            </li>
                        </ul>
                        <p
                            v-if="setting?.holiday_note"
                            class="mt-3 text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-2 rounded-xl"
                        >
                            ℹ️ {{ setting.holiday_note }}
                        </p>
                    </div>
                </div>

                <!-- Kontak Langsung -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col gap-4">
                    <div class="w-11 h-11 bg-tertiary-50 rounded-xl flex items-center justify-center">
                        <Phone class="w-5 h-5 text-tertiary-600" />
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-secondary-900 text-base mb-3">Kontak Langsung</h3>
                        <div class="space-y-2.5">
                            <a
                                :href="waLink()"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex items-center gap-3 p-3 bg-tertiary-50 rounded-xl hover:bg-tertiary-100/70 transition group border border-tertiary-200/60"
                            >
                                <MessageCircle class="w-4 h-4 text-tertiary-600 shrink-0" />
                                <div>
                                    <p class="text-[11px] text-slate-500 leading-none mb-1">WhatsApp CS</p>
                                    <p class="font-semibold text-secondary-900 text-xs sm:text-sm tabular-nums">
                                        +{{ setting?.store_whatsapp ?? '6281234567890' }}
                                    </p>
                                </div>
                            </a>
                            <a
                                :href="`tel:+${setting?.store_whatsapp ?? '6281234567890'}`"
                                class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition group border border-slate-200"
                            >
                                <Phone class="w-4 h-4 text-slate-500 shrink-0" />
                                <div>
                                    <p class="text-[11px] text-slate-400 leading-none mb-1">Telepon Toko</p>
                                    <p class="font-semibold text-secondary-800 text-xs sm:text-sm tabular-nums">
                                        +{{ setting?.store_whatsapp ?? '6281234567890' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== WEB GIS INTERAKTIF ZONA PER KM ===== -->
        <section ref="gisSectionRef" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
            <GisZoneMap v-if="shippingConfig" :shipping-config="shippingConfig" />
        </section>

        <!-- ===== QUICK WHATSAPP TOPICS ===== -->
        <section class="bg-secondary-900 py-12 border-y border-secondary-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-8">
                    <h2 class="font-headline text-2xl font-bold text-white mb-1.5">Topik Bantuan Cepat WhatsApp</h2>
                    <p class="text-slate-400 text-xs sm:text-sm">Pilih topik agar pesan Anda langsung diarahkan ke tim terkait</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a
                        :href="waLink('Halo, saya ingin menanyakan harga dan ketersediaan produk.')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-2xl p-5 text-center text-white transition cursor-pointer"
                    >
                        <Store class="w-6 h-6 mx-auto mb-2.5 text-primary-300" />
                        <p class="text-xs sm:text-sm font-semibold">Cek Harga &amp; Stok</p>
                    </a>
                    <a
                        :href="waLink('Halo, saya ingin menanyakan cara pemesanan material.')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-2xl p-5 text-center text-white transition cursor-pointer"
                    >
                        <ShoppingCart class="w-6 h-6 mx-auto mb-2.5 text-primary-300" />
                        <p class="text-xs sm:text-sm font-semibold">Cara Pemesanan</p>
                    </a>
                    <a
                        :href="waLink('Halo, saya ingin menghitung kebutuhan material untuk proyek saya.')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-2xl p-5 text-center text-white transition cursor-pointer"
                    >
                        <Ruler class="w-6 h-6 mx-auto mb-2.5 text-primary-300" />
                        <p class="text-xs sm:text-sm font-semibold">Konsultasi Proyek</p>
                    </a>
                    <a
                        :href="waLink('Halo, saya ingin menanyakan mengenai pengiriman material.')"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-white/5 hover:bg-white/10 border border-white/15 rounded-2xl p-5 text-center text-white transition cursor-pointer"
                    >
                        <CheckCircle2 class="w-6 h-6 mx-auto mb-2.5 text-primary-300" />
                        <p class="text-xs sm:text-sm font-semibold">Info Pengiriman</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== FAQ TRANSAKSI ===== -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-10">
                    <span class="inline-block text-primary font-bold text-xs uppercase tracking-widest mb-2">
                        PERTANYAAN UMUM
                    </span>
                    <h2 class="font-headline text-2xl md:text-3xl font-extrabold text-secondary-900 mb-2">
                        FAQ Pemesanan &amp; Transaksi
                    </h2>
                    <p class="text-slate-500 max-w-xl mx-auto text-xs sm:text-sm">
                        Jawaban atas pertanyaan seputar nota, pembayaran, pembatalan pesanan, dan konsultasi material.
                    </p>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="faq in faqs"
                        :key="faq.id"
                        class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden"
                    >
                        <button
                            @click="toggleFaq(faq.id)"
                            class="w-full flex items-center gap-4 px-6 py-4 text-left hover:bg-slate-50 transition cursor-pointer"
                        >
                            <div class="w-9 h-9 bg-primary-50 rounded-lg flex items-center justify-center shrink-0">
                                <component :is="faq.icon" class="w-4 h-4 text-primary" />
                            </div>
                            <span class="font-headline font-bold text-secondary-900 flex-1 text-sm">
                                {{ faq.question }}
                            </span>
                            <ChevronDown
                                v-if="openFaq !== faq.id"
                                class="w-5 h-5 text-slate-400 shrink-0 transition"
                            />
                            <ChevronUp
                                v-else
                                class="w-5 h-5 text-primary shrink-0 transition"
                            />
                        </button>
                        <div v-if="openFaq === faq.id" class="px-6 pb-5 pt-1">
                            <div class="ml-[52px] border-l-2 border-primary-100 pl-4">
                                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">{{ faq.answer }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Link ke FAQ Pengiriman -->
                <div class="mt-8 p-5 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col md:flex-row items-start md:items-center gap-4">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center shrink-0">
                        <HelpCircle class="w-5 h-5 text-primary" />
                    </div>
                    <div class="flex-1">
                        <p class="font-headline font-bold text-secondary-900 text-sm">Pertanyaan seputar zona per km &amp; batas pengiriman?</p>
                        <p class="text-slate-500 text-xs mt-0.5">Lihat skema lengkap armada dan batas 25 km di halaman Informasi Pengiriman.</p>
                    </div>
                    <Link
                        :href="route('shipping.info')"
                        class="inline-flex items-center gap-2 bg-secondary-900 hover:bg-secondary-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shrink-0"
                    >
                        <span>Informasi Pengiriman</span>
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
