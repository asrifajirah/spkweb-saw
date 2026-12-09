<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2, X } from 'lucide-vue-next';
import { ref, watch } from 'vue';

interface Alternatif {
    id: number;
    kode_alternatif: string;
    nama_alternatif: string;
    keterangan: string | null;
}

const props = defineProps<{
    alternatifs: {
        data: Alternatif[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        from: number | null;
    };
    filters: { search: string };
}>();

const search = ref(props.filters.search);
let searchTimer: ReturnType<typeof setTimeout>;
watch(search, (val) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get('/alternatif', { search: val }, { preserveState: true, replace: true });
    }, 300);
});

const modalOpen = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    kode_alternatif: '',
    nama_alternatif: '',
    keterangan: '',
});

const openCreate = () => {
    editingId.value = null;
    form.reset();
    form.clearErrors();
    modalOpen.value = true;
};

const openEdit = (item: Alternatif) => {
    editingId.value = item.id;
    form.kode_alternatif = item.kode_alternatif;
    form.nama_alternatif = item.nama_alternatif;
    form.keterangan = item.keterangan ?? '';
    form.clearErrors();
    modalOpen.value = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/alternatif/${editingId.value}`, {
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/alternatif', {
            onSuccess: () => (modalOpen.value = false),
        });
    }
};

const destroyItem = (item: Alternatif) => {
    if (confirm(`Hapus alternatif ${item.kode_alternatif} — ${item.nama_alternatif}?`)) {
        router.delete(`/alternatif/${item.id}`);
    }
};
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Data Alternatif</h1>
                <p class="mt-1 text-sm text-zinc-500">Kelola kandidat atau opsi keputusan yang akan dinilai.</p>
            </div>
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 active:scale-[0.98]"
            >
                <Plus class="h-4 w-4" />
                <span>Tambah Alternatif</span>
            </button>
        </div>

        <div class="mb-4 flex items-center gap-2">
            <div class="relative w-full max-w-xs">
                <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-zinc-400" />
                <input
                    v-model="search"
                    type="text"
                    placeholder="Cari kode atau nama"
                    class="block w-full rounded-md border border-zinc-300 bg-white py-2 pl-9 pr-3 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                />
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 w-14">No</th>
                            <th class="px-4 py-3 w-32">Kode</th>
                            <th class="px-4 py-3">Nama Alternatif</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3 text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr v-for="(item, index) in alternatifs.data" :key="item.id" class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3 tabular-nums text-zinc-500">{{ (alternatifs.from ?? 1) + index }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-medium text-zinc-900">{{ item.kode_alternatif }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900">{{ item.nama_alternatif }}</td>
                            <td class="px-4 py-3 text-zinc-600">{{ item.keterangan || '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="openEdit(item)"
                                        class="rounded p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900"
                                        aria-label="Edit"
                                    >
                                        <Pencil class="h-4 w-4" />
                                    </button>
                                    <button
                                        type="button"
                                        @click="destroyItem(item)"
                                        class="rounded p-1.5 text-zinc-500 hover:bg-red-50 hover:text-red-700"
                                        aria-label="Hapus"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!alternatifs.data.length">
                            <td colspan="5" class="px-4 py-10 text-center text-sm text-zinc-500">
                                Belum ada data alternatif.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="alternatifs.links.length > 3" class="flex items-center justify-end gap-1 border-t border-zinc-200 px-4 py-3">
                <template v-for="(link, idx) in alternatifs.links" :key="idx">
                    <Link
                        v-if="link.url"
                        :href="link.url"
                        v-html="link.label"
                        :class="[
                            'rounded px-2.5 py-1 text-xs font-medium',
                            link.active ? 'bg-teal-700 text-white' : 'text-zinc-600 hover:bg-zinc-100',
                        ]"
                    />
                    <span v-else v-html="link.label" class="px-2.5 py-1 text-xs text-zinc-400" />
                </template>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/40 p-4">
            <div class="w-full max-w-md rounded-xl border border-zinc-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">
                        {{ editingId ? 'Edit Alternatif' : 'Tambah Alternatif' }}
                    </h2>
                    <button type="button" @click="modalOpen = false" class="rounded p-1 text-zinc-400 hover:text-zinc-700">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Kode Alternatif</label>
                        <input
                            v-model="form.kode_alternatif"
                            type="text"
                            required
                            placeholder="Contoh: A1"
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.kode_alternatif" class="mt-1 text-xs text-red-600">{{ form.errors.kode_alternatif }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Nama Alternatif</label>
                        <input
                            v-model="form.nama_alternatif"
                            type="text"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.nama_alternatif" class="mt-1 text-xs text-red-600">{{ form.errors.nama_alternatif }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Keterangan</label>
                        <textarea
                            v-model="form.keterangan"
                            rows="3"
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="modalOpen = false"
                            class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 disabled:opacity-50 active:scale-[0.98]"
                        >
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>
