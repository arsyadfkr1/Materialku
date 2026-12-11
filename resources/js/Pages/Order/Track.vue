<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import {
    Search,
    Package,
    Clock,
    Truck,
    CheckCircle2,
    XCircle,
    MessageSquare,
    AlertCircle,
    FileText,
    ArrowRight,
    Printer,
    Upload,
    Image as ImageIcon,
    ExternalLink,
    Star,
} from 'lucide-vue-next';

const props = defineProps({
    searchedCode: String,
    order: Object,
    notFound: Boolean,
    whatsappUrl: String,
    setting: Object,
});

const page = usePage();

// Upload Bukti Transfer / DP Form
const proofPreview = ref('');
const proofForm = useForm({
    payment_proof: null,
    payment_proof_note: '',
});

const handleProofFileChange = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    proofForm.payment_proof = file;
    proofPreview.value = URL.createObjectURL(file);
};

const submitPaymentProof = () => {
    if (!props.order || !proofForm.payment_proof) return;
    proofForm.post(route('order.upload-payment-proof', props.order.order_code), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            proofForm.reset();
            proofPreview.value = '';
        },
    });
};

// Rating & Ulasan Form (Khusus Pesanan Selesai)
const reviewForm = useForm({
    rating: 5,
    customer_role: '',
    comment: '',
});

const submitReview = () => {
    if (!props.order) return;
    reviewForm.post(route('order.store-testimonial', props.order.order_code), {
        preserveScroll: true,
        onSuccess: () => {
            reviewForm.reset();
        },
    });
};

const getPaymentBadge = (status) => {
    switch (status) {
        case 'verified':
            return { label: 'Pembayaran Terverifikasi', class: 'bg-emerald-100 text-emerald-800 border-emerald-200' };
        case 'pending_verification':
            return { label: 'Menunggu Verifikasi Admin', class: 'bg-amber-100 text-amber-800 border-amber-200' };
        case 'rejected':
            return { label: 'Bukti Ditolak — Upload Ulang', class: 'bg-red-100 text-red-800 border-red-200' };
        default:
            return { label: 'Belum Upload Bukti', class: 'bg-slate-100 text-slate-600 border-slate-200' };
    }
};

const printReceipt = () => {
    window.print();
};

const orderCodeInput = ref(props.searchedCode || '');

const submitSearch = () => {
    const code = orderCodeInput.value.trim();
    if (!code) return;
    router.get(
        route('order.track'),
        { order_code: code },
        { preserveState: false }
    );
};

const steps = [
    { key: 'Menunggu Konfirmasi', label: 'Menunggu Konfirmasi', icon: Clock },
    { key: 'Diproses', label: 'Diproses Toko', icon: Package },
    { key: 'Dikirim', label: 'Dalam Pengiriman', icon: Truck },
    { key: 'Selesai', label: 'Selesai', icon: CheckCircle2 },
];

const currentStepIndex = computed(() => {
    if (!props.order) return -1;
    return steps.findIndex((s) => s.key === props.order.status);
});

const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    return new Date(dateStr).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const getStatusBadge = (status) => {
    switch (status) {
        case 'Diproses':
            return 'bg-blue-100 text-blue-800 border-blue-200';
        case 'Dikirim':
            return 'bg-purple-100 text-purple-800 border-purple-200';
        case 'Selesai':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'Dibatalkan':
            return 'bg-red-100 text-red-800 border-red-200';
        default:
            return 'bg-amber-100 text-amber-800 border-amber-200';
    }
};
</script>

<template>
    <PublicLayout :setting="setting">
        <Head title="Lacak Status Pesanan - MATERIALKU" />

        <section class="bg-gradient-to-b from-white to-slate-50 border-b border-slate-200 py-12 print:hidden">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-4">
                <span class="inline-block px-3 py-1 rounded-full bg-primary-50 text-primary text-xs font-bold uppercase tracking-wider">
                    Pelacakan Pesanan Tamu
                </span>
                <h1 class="font-headline font-extrabold text-3xl sm:text-4xl text-secondary-900">
                    Lacak Status Pesanan Anda
                </h1>
                <p class="text-sm text-slate-600 max-w-xl mx-auto">
                    Masukkan kode pesanan yang Anda dapatkan saat checkout (contoh: <span class="font-mono font-bold text-slate-800">MK-...</span>) untuk memantau progres pengiriman dari toko.
                </p>

                <form @submit.prevent="submitSearch" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-xl mx-auto">
                    <div class="relative flex-1">
                        <Search class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="orderCodeInput"
                            type="text"
                            required
                            placeholder="Masukkan Kode Pesanan (mis. MK-20261209-001)"
                            class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-slate-300 bg-white text-sm font-mono uppercase focus:border-primary focus:ring-primary shadow-2xs"
                        />
                    </div>
                    <button
                        type="submit"
                        class="px-6 py-3.5 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-md shadow-primary/20 transition cursor-pointer shrink-0"
                    >
                        Cek Status
                    </button>
                </form>
            </div>
        </section>

        <section class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-6 print:py-0 print:px-0">
            <!-- Flash Notifications -->
            <div
                v-if="page.props.flash?.success"
                class="print:hidden p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5"
            >
                <CheckCircle2 class="w-5 h-5 text-emerald-600 shrink-0" />
                <span>{{ page.props.flash.success }}</span>
            </div>
            <div
                v-if="page.props.flash?.error"
                class="print:hidden p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold flex items-center gap-2.5"
            >
                <AlertCircle class="w-5 h-5 text-red-600 shrink-0" />
                <span>{{ page.props.flash.error }}</span>
            </div>

            <!-- Not Found Alert -->
            <div v-if="notFound" class="bg-red-50 border border-red-200 rounded-2xl p-6 text-center space-y-2">
                <AlertCircle class="w-10 h-10 text-red-500 mx-auto" />
                <h2 class="font-headline font-bold text-lg text-red-900">
                    Pesanan "{{ searchedCode }}" Tidak Ditemukan
                </h2>
                <p class="text-sm text-red-700">
                    Pastikan kode pesanan yang Anda masukkan sudah benar, atau hubungi admin toko jika Anda lupa kode pesanan.
                </p>
            </div>

            <!-- Order Found -->
            <div v-if="order" class="space-y-6">
                <!-- Print-Only Official Kop Toko -->
                <div class="hidden print:block border-b-2 border-slate-900 pb-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-primary">MATERIALKU • NOTA ESTIMASI &amp; RAB MATERIAL</p>
                            <h2 class="font-headline font-extrabold text-xl text-slate-900 mt-0.5">
                                {{ setting?.store_name || 'TB. Mandiri Sejahtera Abadi' }}
                            </h2>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ setting?.store_address || 'Jl. Soekarno-Hatta No. 88, By Pass, Kota Bandar Lampung' }}
                            </p>
                            <p class="text-xs text-slate-600">
                                WhatsApp Resmi: +{{ setting?.store_whatsapp || '6281234567890' }}
                            </p>
                        </div>
                        <div class="text-right text-xs">
                            <p class="font-bold text-slate-500 uppercase">Kode Pesanan</p>
                            <p class="font-mono font-extrabold text-base text-slate-900">{{ order.order_code }}</p>
                            <p class="text-slate-500 mt-1">Status: <strong class="text-slate-900">{{ order.status }}</strong></p>
                        </div>
                    </div>
                </div>

                <!-- Header Card & Progress Stepper -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-2xs space-y-6 print:border-0 print:shadow-none print:p-0">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode Pesanan</span>
                            <h2 class="font-mono font-extrabold text-2xl text-secondary-900 mt-0.5">
                                {{ order.order_code }}
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">
                                Pemesan: <strong class="text-slate-700">{{ order.customer_name }}</strong> • Dibuat {{ formatDate(order.created_at) }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-center">
                            <span :class="getStatusBadge(order.status)" class="px-4 py-1.5 rounded-full border text-xs font-extrabold">
                                {{ order.status }}
                            </span>
                            <button
                                type="button"
                                @click="printReceipt"
                                class="print:hidden inline-flex items-center gap-1.5 px-4 py-1.5 bg-secondary-900 hover:bg-secondary-800 text-white rounded-xl text-xs font-bold transition cursor-pointer"
                            >
                                <Printer class="w-3.5 h-3.5" />
                                <span>Cetak / PDF Nota (RAB)</span>
                            </button>
                        </div>
                    </div>

                    <!-- Cancelled Notice -->
                    <div v-if="order.status === 'Dibatalkan'" class="p-4 rounded-2xl bg-red-50 border border-red-200 flex items-center gap-3 text-red-800 text-sm">
                        <XCircle class="w-5 h-5 text-red-600 shrink-0" />
                        <span>Pesanan ini telah dibatalkan. Silakan hubungi admin toko untuk informasi lebih lanjut.</span>
                    </div>

                    <!-- Stepper -->
                    <div v-else class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div
                            v-for="(step, idx) in steps"
                            :key="step.key"
                            :class="[
                                'p-4 rounded-2xl border text-center transition',
                                idx <= currentStepIndex
                                    ? 'bg-primary-50/70 border-primary/40 text-secondary-900'
                                    : 'bg-slate-50 border-slate-200 text-slate-400'
                            ]"
                        >
                            <div
                                :class="[
                                    'w-10 h-10 rounded-xl mx-auto mb-2 flex items-center justify-center',
                                    idx <= currentStepIndex ? 'bg-primary text-white' : 'bg-slate-200 text-slate-500'
                                ]"
                            >
                                <component :is="step.icon" class="w-5 h-5" />
                            </div>
                            <p class="text-xs font-bold">{{ step.label }}</p>
                        </div>
                    </div>

                    <!-- Admin Note -->
                    <div v-if="order.admin_note" class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-sm text-blue-900">
                        <p class="font-bold text-xs uppercase tracking-wider text-blue-700 mb-1">Catatan dari Admin Toko:</p>
                        <p>{{ order.admin_note }}</p>
                    </div>
                </div>

                <!-- Riwayat Status & Daftar Barang -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Timeline Riwayat Status -->
                    <div class="lg:col-span-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-4">
                        <h3 class="font-headline font-bold text-base text-secondary-900 flex items-center gap-2">
                            <Clock class="w-4 h-4 text-primary" />
                            <span>Riwayat Perubahan Status</span>
                        </h3>

                        <div v-if="order.status_histories && order.status_histories.length > 0" class="space-y-4">
                            <div
                                v-for="hist in order.status_histories"
                                :key="hist.id"
                                class="relative pl-5 border-l-2 border-primary/30 pb-1"
                            >
                                <span class="w-2.5 h-2.5 rounded-full bg-primary absolute -left-[6px] top-1"></span>
                                <p class="text-xs font-bold text-slate-900">
                                    {{ hist.to_status }}
                                    <span v-if="hist.from_status" class="font-normal text-slate-400">
                                        (dari {{ hist.from_status }})
                                    </span>
                                </p>
                                <p class="text-[11px] text-slate-500">{{ formatDate(hist.created_at) }}</p>
                                <p v-if="hist.note" class="text-xs text-slate-600 mt-1 bg-slate-50 p-2 rounded-lg border border-slate-100">
                                    {{ hist.note }}
                                </p>
                            </div>
                        </div>
                        <p v-else class="text-xs text-slate-500">
                            Pesanan baru dibuat dan sedang menunggu konfirmasi admin toko.
                        </p>
                    </div>

                    <!-- Rincian Material -->
                    <div class="lg:col-span-6 bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-4 flex flex-col justify-between">
                        <div class="space-y-4">
                            <h3 class="font-headline font-bold text-base text-secondary-900 flex items-center gap-2">
                                <FileText class="w-4 h-4 text-primary" />
                                <span>Material Dipesan</span>
                            </h3>
                            <div class="divide-y divide-slate-100">
                                <div v-for="item in order.items" :key="item.id" class="py-2.5 flex justify-between gap-3 text-xs">
                                    <div>
                                        <p class="font-bold text-slate-800">{{ item.name_snapshot }}</p>
                                        <p class="text-slate-500">{{ item.quantity }} {{ item.unit_snapshot }} × {{ formatRupiah(item.price_snapshot) }}</p>
                                    </div>
                                    <p class="font-bold text-slate-900 shrink-0">{{ formatRupiah(item.subtotal) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            <div class="flex justify-between items-center text-xs text-slate-600">
                                <span>Subtotal Material</span>
                                <span class="font-bold text-slate-900">{{ formatRupiah(order.material_total) }}</span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-slate-600">
                                <span>
                                    Ongkos Kirim
                                    <span v-if="order.distance_km" class="text-slate-400">({{ order.distance_km }} km · {{ order.shipping_zone }})</span>
                                </span>
                                <span v-if="order.shipping_cost === null || order.shipping_cost === undefined" class="font-semibold text-primary">
                                    Dikonfirmasi via WA
                                </span>
                                <span v-else-if="Number(order.shipping_cost) === 0" class="font-bold text-emerald-700">
                                    GRATIS ONGKIR
                                </span>
                                <span v-else class="font-bold text-slate-900">
                                    {{ formatRupiah(order.shipping_cost) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm pt-2 border-t border-slate-100">
                                <span class="text-slate-700 font-bold">Estimasi Total</span>
                                <span class="font-extrabold text-lg text-primary">
                                    {{ formatRupiah(Number(order.material_total || 0) + Number(order.shipping_cost || 0)) }}
                                </span>
                            </div>
                            <a
                                v-if="whatsappUrl"
                                :href="whatsappUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="print:hidden w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold flex items-center justify-center gap-2 transition"
                            >
                                <MessageSquare class="w-4 h-4" />
                                <span>Chat Admin via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Upload Bukti Transfer / Pembayaran DP -->
                <div class="print:hidden bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 flex items-center gap-2">
                                <Upload class="w-4 h-4 text-primary" />
                                <span>Bukti Transfer / Pembayaran DP</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Unggah foto struk/screenshot transfer untuk mempercepat verifikasi pesanan oleh admin toko.
                            </p>
                        </div>
                        <span
                            :class="getPaymentBadge(order.payment_status).class"
                            class="px-3 py-1 rounded-full border text-xs font-bold self-start sm:self-center shrink-0"
                        >
                            {{ getPaymentBadge(order.payment_status).label }}
                        </span>
                    </div>

                    <!-- Preview Bukti yang Sudah Diupload -->
                    <div v-if="order.payment_proof_path" class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        <a :href="order.payment_proof_path" target="_blank" class="w-24 h-24 rounded-xl overflow-hidden border border-slate-300 bg-white shrink-0 block hover:opacity-90 transition">
                            <img :src="order.payment_proof_path" alt="Bukti Transfer" class="w-full h-full object-cover" />
                        </a>
                        <div class="space-y-1 text-xs flex-1">
                            <p class="font-bold text-slate-800">Bukti pembayaran terakhir telah diunggah</p>
                            <p v-if="order.payment_proof_uploaded_at" class="text-slate-500">
                                Diunggah: {{ formatDate(order.payment_proof_uploaded_at) }}
                            </p>
                            <p v-if="order.payment_proof_note" class="text-slate-700 italic">
                                "{{ order.payment_proof_note }}"
                            </p>
                            <a :href="order.payment_proof_path" target="_blank" class="inline-flex items-center gap-1 text-primary font-bold hover:underline pt-1">
                                <span>Lihat Foto Penuh</span>
                                <ExternalLink class="w-3.5 h-3.5" />
                            </a>
                        </div>
                    </div>

                    <!-- Form Upload (Aktif selama belum Dibatalkan dan belum Terverifikasi) -->
                    <form
                        v-if="order.status !== 'Dibatalkan' && order.payment_status !== 'verified'"
                        @submit.prevent="submitPaymentProof"
                        class="space-y-4 pt-1"
                    >
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Pilih Foto Bukti Transfer (JPG/PNG/WEBP, Maks. 3 MB) *
                                </label>
                                <input
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    @change="handleProofFileChange"
                                    class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-primary-50 file:text-primary hover:file:bg-primary-100 cursor-pointer"
                                />
                                <p v-if="proofForm.errors.payment_proof" class="text-xs text-red-600 mt-1">
                                    {{ proofForm.errors.payment_proof }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Catatan Pembayaran (Opsional)
                                </label>
                                <input
                                    v-model="proofForm.payment_proof_note"
                                    type="text"
                                    placeholder="Mis. DP 50% a.n. Budi via BCA"
                                    class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                                />
                            </div>
                        </div>

                        <div v-if="proofPreview" class="flex items-center gap-3 p-3 rounded-xl bg-orange-50/70 border border-orange-200">
                            <img :src="proofPreview" alt="Pratinjau" class="w-16 h-16 rounded-lg object-cover border border-white shadow-xs" />
                            <span class="text-xs font-semibold text-slate-700">Foto siap dikirim. Klik tombol di bawah untuk mengunggah.</span>
                        </div>

                        <button
                            type="submit"
                            :disabled="proofForm.processing || !proofForm.payment_proof"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-600 text-white rounded-xl text-xs font-bold shadow-sm disabled:opacity-50 transition cursor-pointer"
                        >
                            <ImageIcon class="w-4 h-4" />
                            <span>{{ proofForm.processing ? 'Mengunggah...' : (order.payment_proof_path ? 'Upload Ulang Bukti Transfer' : 'Kirim Bukti Transfer') }}</span>
                        </button>
                    </form>
                </div>

                <!-- Beri Rating & Ulasan (Khusus Pesanan Selesai) -->
                <div v-if="order.status === 'Selesai'" class="print:hidden bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="font-headline font-bold text-base text-secondary-900 flex items-center gap-2">
                                <Star class="w-4 h-4 text-amber-500 fill-amber-400" />
                                <span>Ulasan &amp; Penilaian Pengalaman Belanja</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pesanan Anda telah selesai. Bagikan pengalaman Anda untuk tampil di beranda MATERIALKU.
                            </p>
                        </div>
                    </div>

                    <!-- Ulasan Sudah Dikirim -->
                    <div v-if="order.testimonial" class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 space-y-2">
                        <div class="flex items-center gap-1 text-amber-400">
                            <Star
                                v-for="i in 5"
                                :key="i"
                                :class="i <= order.testimonial.rating ? 'fill-amber-400 text-amber-400' : 'text-slate-300'"
                                class="w-4 h-4"
                            />
                            <span class="text-xs font-bold text-slate-700 ml-1">{{ order.testimonial.rating }} / 5</span>
                        </div>
                        <p class="text-xs text-slate-700 italic">"{{ order.testimonial.comment }}"</p>
                        <p class="text-[11px] text-slate-500 font-semibold">
                            — {{ order.testimonial.customer_name }} ({{ order.testimonial.customer_role || 'Pelanggan Terverifikasi' }})
                        </p>
                    </div>

                    <!-- Form Ulasan -->
                    <form v-else @submit.prevent="submitReview" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Rating *</label>
                            <div class="flex items-center gap-1.5">
                                <button
                                    v-for="star in 5"
                                    :key="star"
                                    type="button"
                                    @click="reviewForm.rating = star"
                                    class="p-1 rounded-lg hover:bg-amber-50 transition cursor-pointer"
                                    :aria-label="`Beri rating ${star} bintang`"
                                >
                                    <Star
                                        :class="star <= reviewForm.rating ? 'fill-amber-400 text-amber-400' : 'text-slate-300'"
                                        class="w-7 h-7"
                                    />
                                </button>
                                <span class="text-xs font-bold text-slate-700 ml-2">{{ reviewForm.rating }} dari 5 bintang</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Profesi / Keterangan (Opsional)</label>
                            <input
                                v-model="reviewForm.customer_role"
                                type="text"
                                placeholder="Mis. Pemilik Rumah / Mandor / Kontraktor"
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulasan Anda *</label>
                            <textarea
                                v-model="reviewForm.comment"
                                rows="3"
                                required
                                minlength="5"
                                placeholder="Ceritakan pengalaman hitung material, pengiriman armada, atau pelayanan toko..."
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                            ></textarea>
                            <p v-if="reviewForm.errors.comment" class="text-xs text-red-600 mt-1">{{ reviewForm.errors.comment }}</p>
                        </div>

                        <button
                            type="submit"
                            :disabled="reviewForm.processing"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold shadow-sm disabled:opacity-50 transition cursor-pointer"
                        >
                            <Star class="w-4 h-4 fill-white" />
                            <span>{{ reviewForm.processing ? 'Mengirim...' : 'Kirim Ulasan' }}</span>
                        </button>
                    </form>
                </div>

                <!-- Print-Only Signature & Disclaimer -->
                <div class="hidden print:grid grid-cols-2 gap-8 pt-6 border-t border-slate-200 text-xs text-slate-700">
                    <div>
                        <p class="font-bold">Catatan Estimasi:</p>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Dokumen ini merupakan nota estimasi belanja material (RAB) dari sistem MATERIALKU.
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">{{ setting?.store_name || 'TB. Mandiri Sejahtera Abadi' }}</p>
                        <div class="h-12"></div>
                        <p class="text-[11px] text-slate-500 border-t border-slate-300 inline-block pt-1 px-6">Admin Operasional Toko</p>
                    </div>
                </div>
            </div>

            <!-- Empty state before searching -->
            <div v-if="!searchedCode && !order" class="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3 print:hidden">
                <Package class="w-12 h-12 text-slate-300 mx-auto" />
                <h2 class="font-headline font-bold text-base text-slate-800">
                    Belum Ada Kode Pesanan Dimasukkan
                </h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Masukkan kode pesanan Anda di kolom pencarian di atas untuk melihat status terkini.
                </p>
                <div class="pt-2">
                    <Link :href="route('catalog.index')" class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                        <span>Belanja Material di Katalog</span>
                        <ArrowRight class="w-3.5 h-3.5" />
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
