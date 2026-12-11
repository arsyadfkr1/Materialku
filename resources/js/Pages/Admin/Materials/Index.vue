<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Package,
    Plus,
    Search,
    Pencil,
    Trash2,
    CheckCircle2,
    Calculator,
    X,
    RotateCcw,
    Image as ImageIcon,
    AlertTriangle,
    Layers,
} from 'lucide-vue-next';

const props = defineProps({
    materials: Object,
    categories: Array,
    stats: Object,
    filters: Object,
});

const page = usePage();

// Filter State
const search = ref(props.filters?.search || '');
const categoryId = ref(props.filters?.category_id || 'all');
const availability = ref(props.filters?.availability || 'all');

const applyFilters = () => {
    router.get(
        route('admin.materials.index'),
        {
            search: search.value || undefined,
            category_id: categoryId.value !== 'all' ? categoryId.value : undefined,
            availability: availability.value !== 'all' ? availability.value : undefined,
        },
        { preserveState: true, replace: true }
    );
};

const resetFilters = () => {
    search.value = '';
    categoryId.value = 'all';
    availability.value = 'all';
    router.get(route('admin.materials.index'), {}, { preserveState: true, replace: true });
};

// Format Rupiah
const formatRupiah = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val || 0);
};

const availabilityMeta = (status) => {
    switch (status) {
        case 'available':
            return { label: 'Tersedia', class: 'bg-emerald-100 text-emerald-800 border-emerald-200' };
        case 'limited':
            return { label: 'Stok Terbatas', class: 'bg-amber-100 text-amber-800 border-amber-200' };
        case 'preorder':
            return { label: 'Pre-Order', class: 'bg-blue-100 text-blue-800 border-blue-200' };
        default:
            return { label: 'Habis', class: 'bg-red-100 text-red-800 border-red-200' };
    }
};

// Modal Form (Tambah / Edit)
const isModalOpen = ref(false);
const editingMaterial = ref(null);
const imagePreview = ref('');

const form = useForm({
    category_id: '',
    name: '',
    price: '',
    sale_unit: 'pcs',
    spec_badge: '',
    unit_detail: '',
    sub_price_badge: '',
    description: '',
    image_path: '',
    image_file: null,
    is_active: true,
    availability_status: 'available',
    stock_badge: 'Tersedia',
    calculator_enabled: false,
    calculation_type: 'none',
    coverage_per_box: '',
    spread_per_liter_per_coat: '',
    package_volume_liters: '',
    default_coats: 2,
    waste_ratio: 0.10,
    calculation_note: '',
});

const openCreateModal = () => {
    editingMaterial.value = null;
    form.reset();
    form.clearErrors();
    form.category_id = props.categories?.[0]?.id || '';
    form.sale_unit = 'dus';
    form.is_active = true;
    form.availability_status = 'available';
    form.stock_badge = 'Tersedia';
    form.calculation_type = 'none';
    form.default_coats = 2;
    form.waste_ratio = 0.10;
    imagePreview.value = '';
    isModalOpen.value = true;
};

const openEditModal = (mat) => {
    editingMaterial.value = mat;
    form.clearErrors();
    form.category_id = mat.category_id;
    form.name = mat.name;
    form.price = mat.price;
    form.sale_unit = mat.sale_unit;
    form.spec_badge = mat.spec_badge || '';
    form.unit_detail = mat.unit_detail || '';
    form.sub_price_badge = mat.sub_price_badge || '';
    form.description = mat.description || '';
    form.image_path = mat.image_path || '';
    form.image_file = null;
    form.is_active = !!mat.is_active;
    form.availability_status = mat.availability_status || 'available';
    form.stock_badge = mat.stock_badge || '';
    form.calculator_enabled = !!mat.calculator_enabled;
    form.calculation_type = mat.calculation_type || 'none';
    form.coverage_per_box = mat.coverage_per_box ?? '';
    form.spread_per_liter_per_coat = mat.spread_per_liter_per_coat ?? '';
    form.package_volume_liters = mat.package_volume_liters ?? '';
    form.default_coats = mat.default_coats ?? 2;
    form.waste_ratio = mat.waste_ratio ?? 0.10;
    form.calculation_note = mat.calculation_note || '';
    imagePreview.value = mat.image_path || '';
    isModalOpen.value = true;
};

const handleFileChange = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    form.image_file = file;
    imagePreview.value = URL.createObjectURL(file);
};

const submitForm = () => {
    const targetRoute = editingMaterial.value
        ? route('admin.materials.update', editingMaterial.value.id)
        : route('admin.materials.store');

    form.post(targetRoute, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            isModalOpen.value = false;
            form.reset();
        },
    });
};

// Delete Confirmation Modal
const deletingMaterial = ref(null);
const confirmDelete = (mat) => {
    deletingMaterial.value = mat;
};
const executeDelete = () => {
    if (!deletingMaterial.value) return;
    router.delete(route('admin.materials.destroy', deletingMaterial.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deletingMaterial.value = null;
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Kelola Produk Material - Admin MATERIALKU" />

        <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline font-extrabold text-2xl text-slate-900">
                        Manajemen Produk Material
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Tambah, edit harga/stok, dan atur kalkulator material toko Anda.
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateModal"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow-sm transition cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    <span>Tambah Produk</span>
                </button>
            </div>

            <!-- Flash Success -->
            <div
                v-if="page.props.flash?.success"
                class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2.5"
            >
                <CheckCircle2 class="w-5 h-5 text-emerald-600 shrink-0" />
                <span>{{ page.props.flash.success }}</span>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Total Produk</span>
                        <Package class="w-5 h-5 text-slate-400" />
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ stats?.total ?? 0 }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Produk Aktif</span>
                        <CheckCircle2 class="w-5 h-5 text-emerald-500" />
                    </div>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-2">{{ stats?.active ?? 0 }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Stok Tersedia</span>
                        <Layers class="w-5 h-5 text-primary" />
                    </div>
                    <p class="text-2xl font-extrabold text-primary mt-2">{{ stats?.available ?? 0 }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-500 uppercase">Pakai Kalkulator</span>
                        <Calculator class="w-5 h-5 text-blue-500" />
                    </div>
                    <p class="text-2xl font-extrabold text-blue-700 mt-2">{{ stats?.calculator ?? 0 }}</p>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <Search class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @keyup.enter="applyFilters"
                        type="text"
                        placeholder="Cari nama produk, spesifikasi, atau deskripsi..."
                        class="w-full pl-10 pr-4 py-2 text-sm border border-slate-300 rounded-xl focus:border-primary focus:ring-primary"
                    />
                </div>
                <select
                    v-model="categoryId"
                    @change="applyFilters"
                    class="px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:border-primary focus:ring-primary"
                >
                    <option value="all">Semua Kategori</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <select
                    v-model="availability"
                    @change="applyFilters"
                    class="px-3.5 py-2 text-sm border border-slate-300 rounded-xl focus:border-primary focus:ring-primary"
                >
                    <option value="all">Semua Status Stok</option>
                    <option value="available">Tersedia</option>
                    <option value="limited">Stok Terbatas</option>
                    <option value="preorder">Pre-Order</option>
                    <option value="unavailable">Habis</option>
                </select>
                <button
                    type="button"
                    @click="applyFilters"
                    class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold rounded-xl transition cursor-pointer"
                >
                    Filter
                </button>
                <button
                    type="button"
                    @click="resetFilters"
                    class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition inline-flex items-center gap-1.5 cursor-pointer"
                >
                    <RotateCcw class="w-4 h-4" />
                    <span>Reset</span>
                </button>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-4">Produk</th>
                                <th class="py-3.5 px-4">Kategori</th>
                                <th class="py-3.5 px-4">Harga & Satuan</th>
                                <th class="py-3.5 px-4">Stok</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="mat in materials.data" :key="mat.id" class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                            <img
                                                v-if="mat.image_path"
                                                :src="mat.image_path"
                                                :alt="mat.name"
                                                class="w-full h-full object-cover"
                                            />
                                            <ImageIcon v-else class="w-5 h-5 text-slate-400" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900">{{ mat.name }}</p>
                                            <p class="text-xs text-slate-500">{{ mat.spec_badge || mat.unit_detail || '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
                                        {{ mat.category?.name || '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-extrabold text-primary">{{ formatRupiah(mat.price) }}</p>
                                    <p class="text-xs text-slate-500">per {{ mat.sale_unit }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span
                                        :class="availabilityMeta(mat.availability_status).class"
                                        class="px-2.5 py-1 rounded-full border text-xs font-bold inline-block"
                                    >
                                        {{ availabilityMeta(mat.availability_status).label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col gap-1 items-start">
                                        <span
                                            :class="mat.is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200'"
                                            class="px-2 py-0.5 rounded border text-[11px] font-bold"
                                        >
                                            {{ mat.is_active ? 'Aktif di Toko' : 'Disembunyikan' }}
                                        </span>
                                        <span
                                            v-if="mat.calculator_enabled"
                                            class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-semibold"
                                        >
                                            Kalkulator: {{ mat.calculation_type }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="openEditModal(mat)"
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-primary-50 text-slate-700 hover:text-primary transition cursor-pointer"
                                            title="Edit Produk"
                                        >
                                            <Pencil class="w-4 h-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="confirmDelete(mat)"
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-600 transition cursor-pointer"
                                            title="Hapus Produk"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!materials.data || materials.data.length === 0">
                                <td colspan="6" class="py-12 text-center text-slate-500 text-sm">
                                    Belum ada produk yang sesuai filter.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="materials.links && materials.links.length > 3" class="px-4 py-3 border-t border-slate-100 flex flex-wrap gap-1.5 justify-end">
                    <Link
                        v-for="(link, i) in materials.links"
                        :key="i"
                        :href="link.url || '#'"
                        v-html="link.label"
                        :class="[
                            'px-3 py-1.5 rounded-lg text-xs font-semibold transition',
                            link.active ? 'bg-primary text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200',
                            !link.url ? 'opacity-40 pointer-events-none' : ''
                        ]"
                    />
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH / EDIT PRODUK -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                    <h3 class="font-headline font-extrabold text-lg text-slate-900">
                        {{ editingMaterial ? 'Edit Produk Material' : 'Tambah Produk Material Baru' }}
                    </h3>
                    <button type="button" @click="isModalOpen = false" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
                            <input v-model="form.name" type="text" required class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="Contoh: Semen Tiga Roda 50kg" />
                            <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                            <select v-model="form.category_id" required class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary">
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                            </select>
                            <p v-if="form.errors.category_id" class="text-xs text-red-600 mt-1">{{ form.errors.category_id }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Harga (Rp) *</label>
                            <input v-model="form.price" type="number" min="0" step="100" required class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="85000" />
                            <p v-if="form.errors.price" class="text-xs text-red-600 mt-1">{{ form.errors.price }}</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Jual *</label>
                            <input v-model="form.sale_unit" type="text" required class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="dus / sak / kaleng / batang" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status Ketersediaan *</label>
                            <select v-model="form.availability_status" required class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary">
                                <option value="available">Tersedia</option>
                                <option value="limited">Stok Terbatas</option>
                                <option value="preorder">Pre-Order</option>
                                <option value="unavailable">Habis</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Badge Spesifikasi</label>
                            <input v-model="form.spec_badge" type="text" class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="1 Dus = 1.44 m²" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Detail Satuan</label>
                            <input v-model="form.unit_detail" type="text" class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="per Dus (isi 4 pcs)" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Produk</label>
                            <textarea v-model="form.description" rows="3" class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary" placeholder="Deskripsi lengkap produk..."></textarea>
                        </div>

                        <!-- Gambar Produk -->
                        <div class="sm:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">Foto Produk (Upload File atau URL)</label>
                            <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
                                <div v-if="imagePreview" class="w-16 h-16 rounded-xl overflow-hidden border border-slate-300 shrink-0 bg-white">
                                    <img :src="imagePreview" alt="Preview" class="w-full h-full object-cover" />
                                </div>
                                <div class="flex-1 w-full space-y-2">
                                    <input type="file" accept="image/*" @change="handleFileChange" class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-50 file:text-primary hover:file:bg-primary-100" />
                                    <input v-model="form.image_path" type="text" class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary" placeholder="Atau masukkan URL gambar (https://...)" />
                                </div>
                            </div>
                        </div>

                        <!-- Toggle Aktif & Kalkulator -->
                        <div class="sm:col-span-2 flex flex-wrap gap-6 pt-1">
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" />
                                <span>Tampilkan Produk di Toko Publik</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
                                <input v-model="form.calculator_enabled" type="checkbox" class="rounded border-slate-300 text-primary focus:ring-primary" />
                                <span>Aktifkan Kalkulator Proyek</span>
                            </label>
                        </div>

                        <!-- Pengaturan Kalkulator -->
                        <div v-if="form.calculator_enabled" class="sm:col-span-2 p-4 rounded-2xl bg-blue-50/60 border border-blue-200 space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Kalkulator</label>
                                    <select v-model="form.calculation_type" class="w-full rounded-xl border-slate-300 text-sm">
                                        <option value="none">Tidak Ada</option>
                                        <option value="ceramic">Keramik / Lantai (m² per Dus)</option>
                                        <option value="paint">Cat Dinding (m²/Liter & Kaleng)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Rasio Cadangan / Waste (mis. 0.10 = 10%)</label>
                                    <input v-model="form.waste_ratio" type="number" step="0.01" min="0" max="0.5" class="w-full rounded-xl border-slate-300 text-sm" />
                                </div>
                                <div v-if="form.calculation_type === 'ceramic'">
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Cakupan per Dus (m²)</label>
                                    <input v-model="form.coverage_per_box" type="number" step="0.01" min="0" class="w-full rounded-xl border-slate-300 text-sm" placeholder="1.44" />
                                </div>
                                <template v-if="form.calculation_type === 'paint'">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Daya Sebar (m² / Liter / Lapis)</label>
                                        <input v-model="form.spread_per_liter_per_coat" type="number" step="0.1" min="0" class="w-full rounded-xl border-slate-300 text-sm" placeholder="10" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Volume Kemasan (Liter)</label>
                                        <input v-model="form.package_volume_liters" type="number" step="0.1" min="0" class="w-full rounded-xl border-slate-300 text-sm" placeholder="5" />
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">Default Lapisan</label>
                                        <input v-model="form.default_coats" type="number" min="1" max="5" class="w-full rounded-xl border-slate-300 text-sm" placeholder="2" />
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-600 text-white text-sm font-bold shadow-sm disabled:opacity-50 cursor-pointer">
                            {{ form.processing ? 'Menyimpan...' : (editingMaterial ? 'Simpan Perubahan' : 'Tambah Produk') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL KONFIRMASI HAPUS -->
        <div v-if="deletingMaterial" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center gap-3 text-red-600">
                    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                        <AlertTriangle class="w-5 h-5" />
                    </div>
                    <h3 class="font-headline font-extrabold text-lg text-slate-900">Hapus Produk?</h3>
                </div>
                <p class="text-sm text-slate-600">
                    Anda yakin ingin menghapus <strong>{{ deletingMaterial.name }}</strong> dari katalog toko?
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="deletingMaterial = null" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold cursor-pointer">
                        Batal
                    </button>
                    <button type="button" @click="executeDelete" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold cursor-pointer">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
