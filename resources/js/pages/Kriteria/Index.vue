<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2, X } from 'lucide-vue-next';
import { ref } from 'vue';

interface Kriteria {
    id: number;
    kode_kriteria: string;
    nama_kriteria: string;
    bobot: number;
    bobot_normalisasi: number;
    atribut: 'benefit' | 'cost';
}

defineProps<{
    kriterias: Kriteria[];
    totalBobotAwal: number;
    totalBobotNormalisasi: number;
}>();

const modalOpen = ref(false);
const editingId = ref<number | null>(null);

const form = useForm({
    kode_kriteria: '',
    nama_kriteria: '',
    bobot: 0,
    atribut: 'benefit' as 'benefit' | 'cost',
});

const openCreate = () => {
    editingId.value = null;
    form.reset();
    form.atribut = 'benefit';
    form.clearErrors();
    modalOpen.value = true;
};

const openEdit = (item: Kriteria) => {
    editingId.value = item.id;
    form.kode_kriteria = item.kode_kriteria;
    form.nama_kriteria = item.nama_kriteria;
    form.bobot = item.bobot;
    form.atribut = item.atribut;
    form.clearErrors();
    modalOpen.value = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/kriteria/${editingId.value}`, {
            onSuccess: () => (modalOpen.value = false),
        });
    } else {
        form.post('/kriteria', {
            onSuccess: () => (modalOpen.value = false),
        });
    }
};

const destroyItem = (item: Kriteria) => {
    if (confirm(`Hapus kriteria ${item.kode_kriteria} — ${item.nama_kriteria}?`)) {
        router.delete(`/kriteria/${item.id}`);
    }
};
</script>

<template>
    <AppLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-zinc-900">Data Kriteria & Bobot</h1>
                <p class="mt-1 text-sm text-zinc-500">Atur kriteria penilaian, bobot awal, dan jenis atribut (Benefit / Cost).</p>
            </div>
            <button
                type="button"
                @click="openCreate"
                class="inline-flex items-center gap-2 rounded-md bg-teal-700 px-4 py-2 text-sm font-medium text-white hover:bg-teal-800 active:scale-[0.98]"
            >
                <Plus class="h-4 w-4" />
                <span>Tambah Kriteria</span>
            </button>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-zinc-200 bg-zinc-50 text-xs font-medium text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 w-28">Kode</th>
                            <th class="px-4 py-3">Nama Kriteria</th>
                            <th class="px-4 py-3 w-28">Jenis</th>
                            <th class="px-4 py-3 text-right w-32">Bobot Awal</th>
                            <th class="px-4 py-3 text-right w-40">Bobot Normalisasi</th>
                            <th class="px-4 py-3 text-right w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr v-for="item in kriterias" :key="item.id" class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3 font-mono text-xs font-medium text-zinc-900">{{ item.kode_kriteria }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900">{{ item.nama_kriteria }}</td>
                            <td class="px-4 py-3">
                                <span
                                    :class="[
                                        'inline-flex rounded px-2 py-0.5 text-xs font-medium',
                                        item.atribut === 'benefit'
                                            ? 'bg-teal-50 text-teal-800'
                                            : 'bg-amber-50 text-amber-800',
                                    ]"
                                >
                                    {{ item.atribut === 'benefit' ? 'Benefit' : 'Cost' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums text-zinc-900">{{ item.bobot }}</td>
                            <td class="px-4 py-3 text-right tabular-nums font-medium text-teal-800">{{ item.bobot_normalisasi.toFixed(4) }}</td>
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
                        <tr v-if="!kriterias.length">
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-zinc-500">
                                Belum ada data kriteria.
                            </td>
                        </tr>
                    </tbody>
                    <tfoot v-if="kriterias.length" class="border-t border-zinc-200 bg-zinc-50 text-sm font-semibold">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-zinc-700">Total Bobot</td>
                            <td class="px-4 py-3 text-right tabular-nums text-zinc-900">{{ totalBobotAwal }}</td>
                            <td class="px-4 py-3 text-right tabular-nums text-teal-800">{{ totalBobotNormalisasi.toFixed(4) }}</td>
                            <td />
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="modalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-900/40 p-4">
            <div class="w-full max-w-md rounded-xl border border-zinc-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold text-zinc-900">
                        {{ editingId ? 'Edit Kriteria' : 'Tambah Kriteria' }}
                    </h2>
                    <button type="button" @click="modalOpen = false" class="rounded p-1 text-zinc-400 hover:text-zinc-700">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form @submit.prevent="submit" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Kode Kriteria</label>
                        <input
                            v-model="form.kode_kriteria"
                            type="text"
                            required
                            placeholder="Contoh: C1"
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.kode_kriteria" class="mt-1 text-xs text-red-600">{{ form.errors.kode_kriteria }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-zinc-700">Nama Kriteria</label>
                        <input
                            v-model="form.nama_kriteria"
                            type="text"
                            required
                            class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                        />
                        <p v-if="form.errors.nama_kriteria" class="mt-1 text-xs text-red-600">{{ form.errors.nama_kriteria }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700">Bobot Awal</label>
                            <input
                                v-model.number="form.bobot"
                                type="number"
                                step="any"
                                min="0"
                                required
                                class="mt-1.5 block w-full rounded-md border border-zinc-300 px-3 py-2 text-sm tabular-nums focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                            />
                            <p v-if="form.errors.bobot" class="mt-1 text-xs text-red-600">{{ form.errors.bobot }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-zinc-700">Jenis Kriteria</label>
                            <select
                                v-model="form.atribut"
                                class="mt-1.5 block w-full rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm focus:border-teal-700 focus:outline-none focus:ring-1 focus:ring-teal-700"
                            >
                                <option value="benefit">Benefit</option>
                                <option value="cost">Cost</option>
                            </select>
                        </div>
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
