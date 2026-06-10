<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import Paginator from 'primevue/paginator';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { ref } from 'vue';

const props = defineProps({
    rooms: Object,
});

const toast = useToast();
const showFormDialog = ref(false);
const isEdit = ref(false);
const showDeleteDialog = ref(false);
const selectedRoom = ref(null);

const form = useForm({
    name: '',
    capacity: '',
    location: '',
});

const openCreate = () => {
    isEdit.value = false;
    selectedRoom.value = null;
    form.reset();
    form.clearErrors();
    showFormDialog.value = true;
};

const openEdit = (room) => {
    isEdit.value = true;
    selectedRoom.value = room;
    form.reset();
    form.clearErrors();
    form.name = room.name;
    form.capacity = room.capacity;
    form.location = room.location;
    showFormDialog.value = true;
};

const submit = () => {
    if (!form.name) {
        form.setError('name', 'Name is required');
        return;
    }
    if (!form.capacity) {
        form.setError('capacity', 'Capacity is required');
        return;
    }
    if (!form.location) {
        form.setError('location', 'Location is required');
        return;
    }

    if (isEdit.value) {
        form.put(route('room.update', selectedRoom.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Updated',
                    detail: 'Room updated successfully!',
                    life: 3000,
                });
                showFormDialog.value = false;
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to update room',
                    life: 3000,
                });
            },
        });
    } else {
        form.post(route('room.create'), {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Created',
                    detail: 'Room created successfully!',
                    life: 3000,
                });
                showFormDialog.value = false;
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: 'Failed to create room',
                    life: 3000,
                });
            },
        });
    }
};

const generateQrOnly = () => {
    form.transform((data) => ({
        ...data,
        generate_qr: true,
    }));

    form.put(route('room.update', selectedRoom.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'QR Generated',
                detail: 'QR code has been generated successfully!',
                life: 3000,
            });
            showFormDialog.value = false;
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to generate QR',
                life: 3000,
            });
        },
    });
};

const confirmDelete = (room) => {
    selectedRoom.value = room;
    showDeleteDialog.value = true;
};

const destroy = () => {
    if (!selectedRoom.value) return;
    router.delete(route('room.delete', selectedRoom.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'Deleted',
                detail: 'Room deleted successfully!',
                life: 3000,
            });
            showDeleteDialog.value = false;
            selectedRoom.value = null;
        },
        onError: () => {
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to delete room',
                life: 3000,
            });
        },
    });
};

const downloadQR = async (url, filename, type = 'png') => {
    const img = new Image();
    img.crossOrigin = 'anonymous';
    img.src = url;

    img.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = img.width;
        canvas.height = img.height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0);

        const mimeType = 'image/png';

        const link = document.createElement('a');
        link.download = `${filename}.${type}`;
        link.href = canvas.toDataURL(mimeType);
        link.click();
    };
};
</script>

<template>
    <Head title="Rooms" />

    <AppLayout :breadcrumbs="[{ title: 'Rooms', href: '/rooms' }]">
        <div class="p-5">
            <div class="mb-4 flex justify-end">
                <Button label="Add Room" icon="pi pi-plus" class="p-button-success" @click="openCreate" />
            </div>

            <DataTable :value="props.rooms.data" responsiveLayout="scroll" class="w-full text-sm md:text-base">
                <Column header="No" style="width: 70px; text-align: center">
                    <template #body="slotProps">
                        {{ props.rooms.from + slotProps.index }}
                    </template>
                </Column>
                <Column field="name" header="Name" style="min-width: 160px" />
                <Column field="capacity" header="Capacity" style="width: 100px; text-align: center" />
                <Column field="location" header="Location" style="min-width: 160px" />

                <Column header="QR Code" style="width: 200px" bodyClass="qr-col" headerClass="!text-center">
                    <template #body="slotProps">
                        <div class="flex flex-col items-start justify-center gap-2 py-2">
                            <template v-if="slotProps.data.qr_path">
                                <img :src="`/storage/${slotProps.data.qr_path}`" alt="QR Code" class="h-20 w-20 rounded border object-contain p-1" />
                                <a
                                    href="javascript:void(0)"
                                    @click="downloadQR(`/storage/${slotProps.data.qr_path}`, `room-${slotProps.data.id}-qr`, 'png')"
                                    class="text-xs text-blue-600 underline"
                                >
                                    Download
                                </a>
                            </template>
                            <template v-else>-</template>
                        </div>
                    </template>
                </Column>

                <Column header="Actions" style="width: 180px; text-align: center">
                    <template #body="slotProps">
                        <div class="flex justify-center gap-2">
                            <Button icon="pi pi-pencil" class="p-button-rounded p-button-info p-button-sm" @click="openEdit(slotProps.data)" />
                            <Button icon="pi pi-trash" class="p-button-rounded p-button-danger p-button-sm" @click="confirmDelete(slotProps.data)" />
                        </div>
                    </template>
                </Column>
            </DataTable>

            <div class="mt-4 flex justify-center">
                <Paginator
                    :rows="props.rooms.per_page"
                    :totalRecords="props.rooms.total"
                    :first="(props.rooms.current_page - 1) * props.rooms.per_page"
                    @page="(e) => router.get(`/rooms?page=${e.page + 1}`, {}, { preserveState: true })"
                    class="text-xs md:text-sm"
                />
            </div>
        </div>

        <Dialog v-model:visible="showFormDialog" :header="isEdit ? 'Edit Room' : 'Add Room'" modal :style="{ width: '400px' }">
            <form @submit.prevent="submit" class="space-y-3">
                <div v-if="form.errors.general" class="text-sm text-red-600">
                    {{ form.errors.general }}
                </div>

                <div>
                    <label class="mb-1 block">Name</label>
                    <input v-model="form.name" type="text" class="w-full rounded border p-2" />
                    <div v-if="form.errors.name" class="text-sm text-red-500">
                        {{ form.errors.name }}
                    </div>
                </div>

                <div>
                    <label class="mb-1 block">Capacity</label>
                    <input v-model="form.capacity" type="number" class="w-full rounded border p-2" />
                    <div v-if="form.errors.capacity" class="text-sm text-red-500">
                        {{ form.errors.capacity }}
                    </div>
                </div>

                <div>
                    <label class="mb-1 block">Location</label>
                    <input v-model="form.location" type="text" class="w-full rounded border p-2" />
                    <div v-if="form.errors.location" class="text-sm text-red-500">
                        {{ form.errors.location }}
                    </div>
                </div>

                <div class="flex justify-between gap-2">
                    <Button
                        v-if="isEdit && !selectedRoom?.qr_path"
                        type="button"
                        label="Generate QR"
                        class="p-button-info"
                        :disabled="form.processing"
                        @click="generateQrOnly"
                    />

                    <div class="ml-auto flex gap-2">
                        <Button type="button" label="Cancel" class="p-button-text" @click="showFormDialog = false" />
                        <Button type="submit" :label="isEdit ? 'Update' : 'Save'" class="p-button-success" :disabled="form.processing" />
                    </div>
                </div>
            </form>
        </Dialog>

        <Dialog v-model:visible="showDeleteDialog" header="Confirm Delete" modal :style="{ width: '350px' }">
            <p>
                Are you sure you want to delete
                <b>{{ selectedRoom?.name }}</b
                >?
            </p>
            <div class="mt-4 flex justify-end gap-2">
                <Button label="Cancel" class="p-button-text" @click="showDeleteDialog = false" />
                <Button label="Delete" class="p-button-danger" @click="destroy" />
            </div>
        </Dialog>

        <Toast />
    </AppLayout>
</template>

<style scoped>
:deep(.p-datatable-tbody > tr > td.qr-col) {
    text-align: center !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}
</style>
