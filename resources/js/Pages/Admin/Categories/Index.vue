<script setup>
import { ref } from 'vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import {
    Layers,
    Plus,
    Pencil,
    Trash2,
    CheckCircle2,
    AlertTriangle,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    categories: Array,
});

const page = usePage();

const isModalOpen = ref(false);
const editingCategory = ref(null);

const form = useForm({
    name: '',
});

const openCreateModal = () => {
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
    isModalOpen.value = true;
};

const openEditModal = (cat) => {
    editingCategory.value = cat;
    form.clearErrors();
    form.name = cat.name;
    isModalOpen.value = true;
};

const submitForm = () => {
    if (editingCategory.value) {
        form.patch(route('admin.categories.update', editingCategory.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    } else {
        form.post(route('admin.categories.store'), {
            preserveScroll: true,
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            },
        });
    }
};

const deletingCategory = ref(null);
const confirmDelete = (cat) => {
    deletingCategory.value = cat;
};
const executeDelete = () => {
    if (!deletingCategory.value) return;
    router.delete(route('admin.categories.destroy', deletingCategory.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deletingCategory.value = null;
        },
        onFinish: () => {
            deletingCategory.value = null;
        },
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Kelola Kategori Material - Admin MATERIALKU" />

        <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="font-headline font-extrabold text-2xl text-slate-900">
                        Manajemen Kategori Material
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Tambah, ubah, atau hapus kategori produk bangunan pada katalog MaterialKu.
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateModal"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary hover:bg-primary-600 text-white font-bold text-sm rounded-xl shadow-sm transition cursor-pointer"
                >
                    <Plus class="w-4 h-4" />
                    <span>Tambah Kategori</span>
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

            <!-- Flash Error -->
            <div
                v-if="page.props.flash?.error"
                class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium flex items-center gap-2.5"
            >
                <AlertTriangle class="w-5 h-5 text-red-600 shrink-0" />
                <span>{{ page.props.flash.error }}</span>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-4">Nama Kategori</th>
                                <th class="py-3.5 px-4">Slug URL</th>
                                <th class="py-3.5 px-4">Jumlah Produk</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <tr v-for="cat in categories" :key="cat.id" class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-primary-50 text-primary flex items-center justify-center shrink-0">
                                            <Layers class="w-4 h-4" />
                                        </div>
                                        <span class="font-bold text-slate-900">{{ cat.name }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-xs text-slate-500">
                                    {{ cat.slug }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        {{ cat.materials_count ?? 0 }} Produk
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="openEditModal(cat)"
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-primary-50 text-slate-700 hover:text-primary transition cursor-pointer"
                                            title="Edit Kategori"
                                        >
                                            <Pencil class="w-4 h-4" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="confirmDelete(cat)"
                                            class="p-2 rounded-lg bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-600 transition cursor-pointer"
                                            title="Hapus Kategori"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!categories || categories.length === 0">
                                <td colspan="4" class="py-10 text-center text-slate-500 text-sm">
                                    Belum ada kategori material.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODAL TAMBAH / EDIT KATEGORI -->
        <div v-if="isModalOpen" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-headline font-extrabold text-lg text-slate-900">
                        {{ editingCategory ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h3>
                    <button type="button" @click="isModalOpen = false" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500 cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kategori *</label>
                        <input
                            v-model="form.name"
                            type="text"
                            required
                            placeholder="Contoh: Atap & Plafon"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary"
                        />
                        <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div class="pt-2 flex justify-end gap-3">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded-xl bg-primary hover:bg-primary-600 text-white text-sm font-bold disabled:opacity-50 cursor-pointer">
                            {{ form.processing ? 'Menyimpan...' : (editingCategory ? 'Simpan Perubahan' : 'Tambah Kategori') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL KONFIRMASI HAPUS -->
        <div v-if="deletingCategory" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
                <div class="flex items-center gap-3 text-red-600">
                    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                        <AlertTriangle class="w-5 h-5" />
                    </div>
                    <h3 class="font-headline font-extrabold text-lg text-slate-900">Hapus Kategori?</h3>
                </div>
                <p class="text-sm text-slate-600">
                    Anda yakin ingin menghapus kategori <strong>{{ deletingCategory.name }}</strong>?
                </p>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="deletingCategory = null" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold cursor-pointer">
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
