<template>
    <div class="card overflow-x-auto">
        <DataTable :value="bookings.data" responsiveLayout="scroll" class="w-full text-sm md:text-base" tableStyle="min-width: 50rem">
            <Column header="No" style="width: 70px; text-align: center">
                <template #body="slotProps">
                    {{ props.bookings.from + slotProps.index }}
                </template>
            </Column>

            <Column field="user.name" header="User" style="min-width: 120px"></Column>
            <Column field="room.name" header="Room" style="min-width: 120px"></Column>
            <Column field="meeting_name" header="Meeting Name" style="min-width: 150px"></Column>
            <Column field="participants_count" header="Headcount" style="width: 100px"></Column>
            <Column field="participants" header="Participants" style="min-width: 150px"></Column>
            <Column field="meeting_date" header="Meeting Date" style="min-width: 140px"></Column>
            <Column field="start_hour" header="Start Time" style="min-width: 140px"></Column>
            <Column field="end_hour" header="End Time" style="min-width: 140px"></Column>

            <Column header="Status" style="width: 120px">
                <template #body="slotProps">
                    <Tag
                        :value="statusFormat(slotProps.data.status)"
                        :severity="getStatusSeverity(slotProps.data.status)"
                        class="px-2 py-1 text-xs md:text-sm"
                    />
                </template>
            </Column>

            <Column header="Actions" v-if="user?.role === 'admin'" style="width: 150px; text-align: center">
                <template #body="slotProps">
                    <div class="flex justify-center gap-2">
                        <Button
                            icon="pi pi-pencil"
                            class="p-button-rounded p-button-warn p-button-sm center"
                            @click="$emit('editBooking', slotProps.data)"
                        />
                    </div>
                </template>
            </Column>
        </DataTable>

        <div class="mt-4 flex justify-center">
            <Paginator
                :rows="bookings.per_page"
                :totalRecords="bookings.total"
                :first="(bookings.current_page - 1) * bookings.per_page"
                @page="onPageChange"
                class="text-xs md:text-sm"
            />
        </div>
    </div>
</template>

<script setup>
import { router, usePage } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Paginator from 'primevue/paginator';
import Tag from 'primevue/tag';
import { defineEmits, defineProps } from 'vue';

const props = defineProps({
    bookings: Object,
});

const page = usePage();
const user = page.props.auth.user;

const emit = defineEmits(['editBooking', 'deleteBooking']);

function getStatusSeverity(status) {
    switch (status) {
        case 'booked':
            return 'warn';
        case 'checked_in':
            return 'success';
        case 'cancelled':
            return 'danger';
        default:
            return null;
    }
}

function onPageChange(event) {
    const page = event.page + 1;
    router.get(`/dashboard?page=${page}`, {}, { preserveState: true });
}

function statusFormat(status) {
    if (!status) return '';
    return status.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}
</script>
