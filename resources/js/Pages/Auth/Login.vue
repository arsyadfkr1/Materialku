<script setup>
import { ref } from 'vue';
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Mail, Lock, Eye, EyeOff, ArrowRight } from 'lucide-vue-next';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Login Admin - MATERIALKU" />

        <div class="mb-6">
            <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-secondary-900 tracking-tight">
                Masuk ke Portal Admin
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola pesanan masuk, katalog produk material, dan pengaturan toko.
            </p>
        </div>

        <div v-if="status" class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-semibold text-emerald-700">
            {{ status }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <InputLabel for="email" value="Email Admin" class="text-xs font-bold text-slate-700" />

                <div class="relative mt-1.5">
                    <Mail class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border-slate-300 focus:border-primary focus:ring-primary/20"
                        v-model="form.email"
                        placeholder="admin@materialku.com"
                        required
                        autofocus
                        autocomplete="username"
                    />
                </div>

                <InputError class="mt-1.5" :message="form.errors.email" />
            </div>

            <div>
                <InputLabel for="password" value="Kata Sandi" class="text-xs font-bold text-slate-700" />

                <div class="relative mt-1.5">
                    <Lock class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <TextInput
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        class="block w-full pl-10 pr-10 py-2.5 text-sm rounded-xl border-slate-300 focus:border-primary focus:ring-primary/20"
                        v-model="form.password"
                        placeholder="Masukkan kata sandi"
                        required
                        autocomplete="current-password"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 cursor-pointer"
                        :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    >
                        <EyeOff v-if="showPassword" class="w-4 h-4" />
                        <Eye v-else class="w-4 h-4" />
                    </button>
                </div>

                <InputError class="mt-1.5" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center cursor-pointer">
                    <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-slate-300 text-primary focus:ring-primary" />
                    <span class="ms-2 text-xs font-medium text-slate-600">Ingat saya</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-xs font-semibold text-slate-500 hover:text-primary transition"
                >
                    Lupa kata sandi?
                </Link>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full mt-2 inline-flex items-center justify-center gap-2 py-3 px-4 bg-primary hover:bg-primary-600 text-white font-headline font-bold text-sm rounded-xl shadow-md shadow-primary/20 transition disabled:opacity-50 cursor-pointer"
            >
                <span>{{ form.processing ? 'Memproses...' : 'Masuk ke Dashboard' }}</span>
                <ArrowRight v-if="!form.processing" class="w-4 h-4" />
            </button>
        </form>
    </GuestLayout>
</template>
