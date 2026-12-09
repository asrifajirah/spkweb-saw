<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    user: { id: number; name: string; username: string; email: string };
}>();

const profileForm = useForm({
    name: props.user.name,
    username: props.user.username,
    email: props.user.email,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updateProfile = () => {
    profileForm.put('/profil');
};

const updatePassword = () => {
    passwordForm.put('/profil/password', {
        onSuccess: () => passwordForm.reset(),
    });
};
</script>

<template>
    <AppLayout>
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-zinc-900">Profil Pengguna</h1>
            <p class="mt-1 text-sm text-zinc-500">Kelola informasi akun dan keamanan password Anda.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-xl border border-zinc-200 bg-white p-6">
                <h2 class="text-base font-semibold text-zinc-900">Informasi Akun</h2>
                <form @submit.prevent="updateProfile" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Nama Lengkap</label>
                        <input
                            v-model="profileForm.name"
                            type="text"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="profileForm.errors.name" class="mt-1 text-xs text-red-600">{{ profileForm.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Username</label>
                        <input
                            v-model="profileForm.username"
                            type="text"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="profileForm.errors.username" class="mt-1 text-xs text-red-600">{{ profileForm.errors.username }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Email</label>
                        <input
                            v-model="profileForm.email"
                            type="email"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="profileForm.errors.email" class="mt-1 text-xs text-red-600">{{ profileForm.errors.email }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="profileForm.processing"
                        class="rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
                    >
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-6">
                <h2 class="text-base font-semibold text-zinc-900">Ubah Password</h2>
                <form @submit.prevent="updatePassword" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Password Saat Ini</label>
                        <input
                            v-model="passwordForm.current_password"
                            type="password"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="passwordForm.errors.current_password" class="mt-1 text-xs text-red-600">{{ passwordForm.errors.current_password }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Password Baru</label>
                        <input
                            v-model="passwordForm.password"
                            type="password"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="passwordForm.errors.password" class="mt-1 text-xs text-red-600">{{ passwordForm.errors.password }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Konfirmasi Password Baru</label>
                        <input
                            v-model="passwordForm.password_confirmation"
                            type="password"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="passwordForm.processing"
                        class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800 disabled:opacity-50 active:scale-[0.98]"
                    >
                        Perbarui Password
                    </button>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
