<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import Dropdown from 'primevue/dropdown';
import Paginator from 'primevue/paginator';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { ref } from 'vue';

const props = defineProps({
    users: Object,
});

const toast = useToast();
const showFormDialog = ref(false);
const showDeleteDialog = ref(false);
const isEdit = ref(false);
const selectedUser = ref(null);

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'staff',
});

const roles = [
    { label: 'Staff', value: 'staff' },
    { label: 'Admin', value: 'admin' },
];

const openCreate = () => {
    isEdit.value = false;
    selectedUser.value = null;
    form.reset();
    form.clearErrors();
    showFormDialog.value = true;
};

const openEdit = (user) => {
    isEdit.value = true;
    selectedUser.value = user;
    form.reset();
    form.clearErrors();
    form.name = user.name;
    form.email = user.email;
    form.password = '';
    form.role = user.role;
    showFormDialog.value = true;
};

const submit = () => {
    if (isEdit.value) {
        form.put(route('users.update', selectedUser.value.id), {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({ severity: 'success', summary: 'Updated', detail: 'User updated successfully!', life: 3000 });
                showFormDialog.value = false;
                form.reset();
            },
            onError: (errors) => {
                console.log(errors);
                toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to update user', life: 3000 });
            },
        });
    } else {
        form.post(route('users.store'), {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({ severity: 'success', summary: 'Created', detail: 'User created successfully!', life: 3000 });
                showFormDialog.value = false;
                form.reset();
            },
            onError: (errors) => {
                console.log(errors);
                toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to create user', life: 3000 });
            },
        });
    }
};

const confirmDelete = (user) => {
    selectedUser.value = user;
    showDeleteDialog.value = true;
};

const destroy = () => {
    if (!selectedUser.value) return;
    router.delete(route('users.delete', selectedUser.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            toast.add({ severity: 'success', summary: 'Deleted', detail: 'User deleted successfully!', life: 3000 });
            showDeleteDialog.value = false;
            selectedUser.value = null;
        },
    });
};
</script>

<template>
    <Head title="Users" />

    <AppLayout :breadcrumbs="[{ title: 'Users', href: '/users' }]">
        <div class="p-5">
            <div class="mb-4 flex justify-end">
                <Button label="Add User" icon="pi pi-plus" class="p-button-success" @click="openCreate" />
            </div>

            <DataTable :value="props.users.data" responsiveLayout="scroll" class="w-full text-sm md:text-base">
                <Column header="No" style="width: 70px; text-align: center">
                    <template #body="slotProps">
                        {{ props.users.from + slotProps.index }}
                    </template>
                </Column>
                <Column field="name" header="Name" style="min-width: 160px" />
                <Column field="email" header="Email" style="min-width: 200px" />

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
                    :rows="props.users.per_page"
                    :totalRecords="props.users.total"
                    :first="(props.users.current_page - 1) * props.users.per_page"
                    @page="(e) => router.get(`/users?page=${e.page + 1}`, {}, { preserveState: true })"
                    class="text-xs md:text-sm"
                />
            </div>
        </div>

        <Dialog v-model:visible="showFormDialog" :header="isEdit ? 'Edit User' : 'Add User'" modal :style="{ width: '400px' }">
            <form @submit.prevent="submit" class="space-y-3">
                <div>
                    <label class="mb-1 block">Name</label>
                    <input v-model="form.name" type="text" class="w-full rounded border p-2" />
                    <div v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</div>
                </div>

                <div>
                    <label class="mb-1 block">Email</label>
                    <input v-model="form.email" type="email" class="w-full rounded border p-2" />
                    <div v-if="form.errors.email" class="text-sm text-red-500">{{ form.errors.email }}</div>
                </div>

                <div>
                    <label class="mb-1 block">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        class="w-full rounded border p-2"
                        :placeholder="isEdit ? '(leave blank to keep current)' : ''"
                    />
                    <div v-if="form.errors.password" class="text-sm text-red-500">{{ form.errors.password }}</div>
                </div>

                <div>
                    <label class="mb-1 block">Role</label>
                    <Dropdown
                        v-model="form.role"
                        :options="roles"
                        optionLabel="label"
                        optionValue="value"
                        placeholder="Select Role"
                        class="w-full"
                        :class="{ 'p-invalid': form.errors.role }"
                    />
                    <div v-if="form.errors.role" class="text-sm text-red-500">
                        {{ form.errors.role }}
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <Button type="button" label="Cancel" class="p-button-text" @click="showFormDialog = false" />
                    <Button type="submit" :label="isEdit ? 'Update' : 'Save'" class="p-button-success" :disabled="form.processing" />
                </div>
            </form>
        </Dialog>

        <Dialog v-model:visible="showDeleteDialog" header="Confirm Delete" modal :style="{ width: '350px' }">
            <p>
                Are you sure you want to delete <b>{{ selectedUser?.name }}</b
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
