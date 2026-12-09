<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Scale } from 'lucide-vue-next';

const form = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <div class="flex min-h-screen flex-col justify-center bg-zinc-50 px-4 py-12 sm:px-6">
        <div class="mx-auto w-full max-w-sm">
            <Link href="/" class="mb-8 flex items-center justify-center gap-2.5 font-semibold tracking-tight text-zinc-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-teal-700 text-white">
                    <Scale class="h-4 w-4" :stroke-width="1.75" />
                </span>
                <span>SPK Metode SAW</span>
            </Link>

            <div class="rounded-xl border border-zinc-200 bg-white p-6">
                <h1 class="text-lg font-semibold text-zinc-900">Buat Akun Baru</h1>
                <p class="mt-1 text-sm text-zinc-500">Mulai kelola data alternatif dan perhitungan SAW Anda.</p>

                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-700">Nama Lengkap</label>
                        <input
                            id="name"
                            v-model="form.name"
                            type="text"
                            required
                            autofocus
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-zinc-700">Username</label>
                        <input
                            id="username"
                            v-model="form.username"
                            type="text"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.username" class="mt-1 text-xs text-red-600">{{ form.errors.username }}</p>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-zinc-700">Email</label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.email" class="mt-1 text-xs text-red-600">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-zinc-700">Password</label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-zinc-700">Konfirmasi Password</label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-md bg-teal-700 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
                    >
                        {{ form.processing ? 'Mendaftar...' : 'Register' }}
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-zinc-600">
                    Sudah punya akun?
                    <Link href="/login" class="font-medium text-teal-700 hover:text-teal-800">Login</Link>
                </p>
            </div>
        </div>
    </div>
</template>
