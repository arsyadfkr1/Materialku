<script setup>
import { computed } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Store, Phone, MapPin, MessageSquare, CheckCircle2, Save, Clock } from 'lucide-vue-next';

const props = defineProps({
    setting: Object,
});

const page = usePage();

const form = useForm({
    store_name: props.setting?.store_name || '',
    store_whatsapp: props.setting?.store_whatsapp || '',
    store_address: props.setting?.store_address || '',
    weekday_hours: props.setting?.weekday_hours || '07.30 – 17.00 WIB',
    sunday_hours: props.setting?.sunday_hours || '08.00 – 14.00 WIB',
    holiday_note: props.setting?.holiday_note || '',
    message_template: props.setting?.message_template || '',
});

const lastUpdated = computed(() => {
    if (!props.setting?.updated_at) return null;
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'long',
        timeStyle: 'short',
    }).format(new Date(props.setting.updated_at));
});

const placeholders = ['{ORDER_CODE}', '{CUSTOMER_NAME}', '{ORDER_ITEMS}', '{MATERIAL_TOTAL}'];

const insertPlaceholder = (tag) => {
    form.message_template = (form.message_template || '') + ' ' + tag;
};

const previewMessage = computed(() => {
    return (form.message_template || '')
        .replaceAll('{ORDER_CODE}', 'MK-20261209-001')
        .replaceAll('{CUSTOMER_NAME}', 'Budi Santoso')
        .replaceAll('{ORDER_ITEMS}', '- Keramik Granit 60x60 x 10 dus (Rp 850.000)')
        .replaceAll('{MATERIAL_TOTAL}', 'Rp 850.000');
});

const submit = () => {
    form.patch(route('admin.settings.update'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AuthenticatedLayout>
        <Head title="Pengaturan Toko - Admin MATERIALKU" />

        <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div>
                <h1 class="font-headline font-extrabold text-2xl text-slate-900">
                    Pengaturan Informasi Toko
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola identitas toko fisik, nomor WhatsApp tujuan checkout, dan template pesan otomatis.
                </p>
            </div>

            <div
                v-if="page.props.flash?.success"
                class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center gap-2.5"
            >
                <CheckCircle2 class="w-5 h-5 text-emerald-600 shrink-0" />
                <span>{{ page.props.flash.success }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form @submit.prevent="submit" class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs space-y-5">
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5">
                            <Store class="w-4 h-4 text-primary" />
                            <span>Nama Toko / Gudang *</span>
                        </label>
                        <input
                            v-model="form.store_name"
                            type="text"
                            required
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary"
                        />
                        <p v-if="form.errors.store_name" class="text-xs text-red-600 mt-1">{{ form.errors.store_name }}</p>
                    </div>

                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5">
                            <Phone class="w-4 h-4 text-emerald-600" />
                            <span>Nomor WhatsApp Admin (Format 628...) *</span>
                        </label>
                        <input
                            v-model="form.store_whatsapp"
                            type="text"
                            required
                            placeholder="6281234567890"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary"
                        />
                        <p class="text-[11px] text-slate-500 mt-1">Gunakan awalan kode negara 62 tanpa tanda + atau spasi.</p>
                        <p v-if="form.errors.store_whatsapp" class="text-xs text-red-600 mt-1">{{ form.errors.store_whatsapp }}</p>
                    </div>

                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 mb-1.5">
                            <MapPin class="w-4 h-4 text-primary" />
                            <span>Alamat Lengkap Toko & Gudang *</span>
                        </label>
                        <textarea
                            v-model="form.store_address"
                            rows="2"
                            required
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-primary focus:ring-primary"
                        ></textarea>
                        <p v-if="form.errors.store_address" class="text-xs text-red-600 mt-1">{{ form.errors.store_address }}</p>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-1.5 text-xs font-bold text-slate-800">
                                <Clock class="w-4 h-4 text-blue-600" />
                                <span>Jam Operasional Toko</span>
                            </span>
                            <span v-if="lastUpdated" class="text-[10px] text-slate-500">
                                Diperbarui: {{ lastUpdated }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Senin – Sabtu *</label>
                                <input
                                    v-model="form.weekday_hours"
                                    type="text"
                                    required
                                    placeholder="07.30 – 17.00 WIB"
                                    class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                                />
                                <p v-if="form.errors.weekday_hours" class="text-xs text-red-600 mt-1">{{ form.errors.weekday_hours }}</p>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Minggu / Hari Libur *</label>
                                <input
                                    v-model="form.sunday_hours"
                                    type="text"
                                    required
                                    placeholder="08.00 – 14.00 WIB"
                                    class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                                />
                                <p v-if="form.errors.sunday_hours" class="text-xs text-red-600 mt-1">{{ form.errors.sunday_hours }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Libur / Pengumuman Toko (Opsional)</label>
                            <input
                                v-model="form.holiday_note"
                                type="text"
                                placeholder="Mis. Libur Hari Raya: 10–12 April. Pengiriman kembali normal 13 April."
                                class="w-full rounded-xl border-slate-300 text-xs focus:border-primary focus:ring-primary"
                            />
                            <p v-if="form.errors.holiday_note" class="text-xs text-red-600 mt-1">{{ form.errors.holiday_note }}</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                <MessageSquare class="w-4 h-4 text-blue-600" />
                                <span>Template Pesan WhatsApp Checkout *</span>
                            </label>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-2">
                            <button
                                v-for="tag in placeholders"
                                :key="tag"
                                type="button"
                                @click="insertPlaceholder(tag)"
                                class="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-primary-50 text-slate-700 hover:text-primary text-[11px] font-mono font-semibold border border-slate-200 cursor-pointer"
                            >
                                + {{ tag }}
                            </button>
                        </div>
                        <textarea
                            v-model="form.message_template"
                            rows="7"
                            required
                            class="w-full rounded-xl border-slate-300 text-xs font-mono focus:border-primary focus:ring-primary"
                        ></textarea>
                        <p v-if="form.errors.message_template" class="text-xs text-red-600 mt-1">{{ form.errors.message_template }}</p>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-600 text-white text-sm font-bold rounded-xl shadow-sm disabled:opacity-50 cursor-pointer"
                        >
                            <Save class="w-4 h-4" />
                            <span>{{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}</span>
                        </button>
                    </div>
                </form>

                <!-- Preview WhatsApp -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-2xs">
                        <h3 class="font-headline font-bold text-sm text-slate-900 mb-3">
                            Pratinjau Pesan WhatsApp
                        </h3>
                        <div class="bg-[#E5DDD5] rounded-2xl p-4 border border-slate-200">
                            <div class="bg-white rounded-xl p-3.5 shadow-2xs text-xs text-slate-800 whitespace-pre-line leading-relaxed">
                                {{ previewMessage }}
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-3">
                            Nomor tujuan aktif: <strong class="text-slate-800">https://wa.me/{{ form.store_whatsapp || '6281234567890' }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
