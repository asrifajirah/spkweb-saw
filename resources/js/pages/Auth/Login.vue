<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, Scale } from 'lucide-vue-next';
import { ref } from 'vue';

const showPassword = ref(false);

const form = useForm({
    login: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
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
                <h1 class="text-lg font-semibold text-zinc-900">Masuk ke Akun</h1>
                <p class="mt-1 text-sm text-zinc-500">Gunakan email atau username terdaftar.</p>

                <form @submit.prevent="submit" class="mt-6 space-y-4">
                    <div>
                        <label for="login" class="block text-sm font-medium text-zinc-700">Email atau Username</label>
                        <input
                            id="login"
                            v-model="form.login"
                            type="text"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                            placeholder="nama@email.com atau username"
                        />
                        <p v-if="form.errors.login" class="mt-1 text-xs text-red-600">{{ form.errors.login }}</p>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-zinc-700">Password</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password"
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                class="block w-full rounded-md border border-zinc-300 bg-white py-2 pl-3 pr-10 text-sm text-zinc-900 placeholder-zinc-400 focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-zinc-400 hover:text-zinc-600"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            >
                                <EyeOff v-if="showPassword" class="h-4 w-4" />
                                <Eye v-else class="h-4 w-4" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="mt-1 text-xs text-red-600">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-zinc-600">
                        <input
                            v-model="form.remember"
                            type="checkbox"
                            class="h-4 w-4 rounded border-zinc-300 text-teal-700 focus:ring-teal-700"
                        />
                        <span>Ingat saya</span>
                    </label>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-md bg-teal-700 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
                    >
                        {{ form.processing ? 'Memproses...' : 'Login' }}
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-zinc-600">
                    Belum punya akun?
                    <Link href="/register" class="font-medium text-teal-700 hover:text-teal-800">Daftar sekarang</Link>
                </p>
            </div>
        </div>
    </div>
</template>
