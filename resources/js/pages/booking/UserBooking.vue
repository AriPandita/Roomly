<script setup lang="js">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import DatePicker from 'primevue/datepicker';
import Dialog from 'primevue/dialog';
import Paginator from 'primevue/paginator';
import Tag from 'primevue/tag';
import Toast from 'primevue/toast';
import { useToast } from 'primevue/usetoast';
import { onMounted, onUnmounted, ref } from 'vue';
import BookingCreate from './BookingCreate.vue';
import BookingEdit from './BookingEdit.vue';

const props = defineProps({
    bookings: Object,
    rooms: Object,
    filters: Object,
    flash: Object,
});

const countdowns = ref({});
const timers = {};

function startCountdown(booking) {
    if (!booking.start_time) return;

    const startTime = new Date(booking.start_time).getTime();
    const deadline = startTime - 15 * 60 * 1000;
    const now = new Date().getTime();
    let remaining = Math.floor((deadline - now) / 1000);

    if (remaining <= 0) {
        countdowns.value[booking.id] = 'Auto-cancelled';
        return;
    }

    countdowns.value[booking.id] = formatTime(remaining);

    timers[booking.id] = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
            clearInterval(timers[booking.id]);
            countdowns.value[booking.id] = 'Auto-cancelled';
        } else {
            countdowns.value[booking.id] = formatTime(remaining);
        }
    }, 1000);
}

function formatTime(seconds) {
    const d = Math.floor(seconds / (3600 * 24));
    const h = Math.floor((seconds % (3600 * 24)) / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = seconds % 60;

    if (d > 0) return `${d}d ${h}h ${m}m ${s}s left`;
    if (h > 0) return `${h}h ${m}m ${s}s left`;
    return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')} left`;
}

onMounted(() => {
    props.bookings.data.forEach((booking) => {
        if (booking.status === 'booked') {
            startCountdown(booking);
        }
    });

    if (props.flash?.error) {
        toast.add({
            severity: 'error',
            summary: 'No Booking Found',
            detail: props.flash.error,
            life: 4000,
        });
    }

    const params = new URLSearchParams(window.location.search);
    const confirmId = params.get('confirm_id');

    if (confirmId) {
        const targetBooking = props.bookings.data.find((b) => b.id == confirmId);
        if (targetBooking) {
            openConfirmDialog(targetBooking);

            const url = new URL(window.location);
            url.searchParams.delete('confirm_id');
            window.history.replaceState({}, document.title, url);
        }
    }
});

onUnmounted(() => {
    Object.values(timers).forEach(clearInterval);
});

const breadcrumbs = [{ title: 'My Bookings', href: '/user-booking' }];

const statusFormat = (status) => {
    switch (status) {
        case 'booked':
            return 'Booked';
        case 'checked_in':
            return 'Checked In';
        case 'cancelled':
            return 'Cancelled';
        default:
            return status;
    }
};

const getStatusSeverity = (status) => {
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
};

const toast = useToast();
const filterDate = ref(props.filters.date ? new Date(props.filters.date) : null);
const showConfirmDialog = ref(false);
const selectedBooking = ref(null);
const showEditDialog = ref(false);
const showCancelDialog = ref(false);
const showDialog = ref(false);

const formatDate = (date) => {
    if (!date) return null;
    const pad = (n) => n.toString().padStart(2, '0');
    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
};

function onPageChange(event) {
    const page = event.page + 1;
    router.get(`/user-booking?page=${page}`, {}, { preserveState: true });
}

const handleFilter = () => {
    const formattedDate = filterDate.value ? formatDate(new Date(filterDate.value)) : null;
    router.get('/user-booking', { date: formattedDate });
};

const clearFilter = () => {
    filterDate.value = null;
    router.get('/user-booking', { date: null });
};

const openConfirmDialog = (booking) => {
    selectedBooking.value = booking;

    if (booking.status === 'cancelled') {
        toast.add({
            severity: 'warn',
            summary: 'Cancelled',
            detail: 'This booking has been cancelled. You cannot confirm it.',
            life: 4000,
        });
        return;
    }

    if (booking.status === 'checked_in') {
        toast.add({
            severity: 'info',
            summary: 'Already Confirmed',
            detail: 'You have already confirmed this booking.',
            life: 4000,
        });
        return;
    }

    showConfirmDialog.value = true;
};

const openCancelDialog = (booking) => {
    selectedBooking.value = booking;
    showCancelDialog.value = true;
};

const updateBookingStatus = (status) => {
    if (!selectedBooking.value) return;

    router.put(
        route('booking.status', selectedBooking.value.id),
        { status },
        {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({
                    severity: 'success',
                    summary: 'Success',
                    detail: `Booking successfully ${status.replace('_', ' ')}.`,
                    life: 3000,
                });
                showConfirmDialog.value = false;
                showCancelDialog.value = false;
            },
            onError: () => {
                toast.add({
                    severity: 'error',
                    summary: 'Error',
                    detail: `Failed to update booking to ${status}.`,
                    life: 3000,
                });
            },
        },
    );
};

const handleEdit = (booking) => {
    selectedBooking.value = booking;
    showEditDialog.value = true;
};
</script>

<template>
    <Head title="My Bookings" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
                <div class="relative z-10 flex flex-row flex-wrap justify-end gap-2 p-5">
                    <div class="relative w-full sm:w-48">
                        <DatePicker v-model="filterDate" showIcon iconDisplay="input" placeholder="Choose Date" class="w-full" />
                        <button
                            v-if="filterDate"
                            type="button"
                            @click="clearFilter"
                            class="absolute top-1/2 right-9 -translate-y-1/2 text-gray-400 hover:text-red-500"
                        >
                            ✕
                        </button>
                    </div>
                    <button
                        type="button"
                        class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-100 sm:w-auto"
                        @click="handleFilter"
                    >
                        Filter
                    </button>
                    <button
                        type="button"
                        class="w-full rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800 focus:ring-4 focus:ring-green-300 focus:outline-none sm:w-auto dark:bg-green-600 dark:hover:bg-green-700"
                        @click="showDialog = true"
                    >
                        Create Schedule
                    </button>
                </div>

                <div class="card relative z-10 overflow-x-auto p-5">
                    <DataTable
                        :value="props.bookings.data"
                        responsiveLayout="scroll"
                        class="w-full text-sm md:text-base"
                        tableStyle="min-width: 50rem"
                    >
                        <Column header="No" style="width: 70px; text-align: center">
                            <template #body="slotProps">
                                {{ props.bookings.from + slotProps.index }}
                            </template>
                        </Column>

                        <Column field="room.name" header="Room" style="min-width: 120px" />
                        <Column field="meeting_date" header="Date" style="min-width: 140px" />
                        <Column header="Time" style="min-width: 160px">
                            <template #body="slotProps"> {{ slotProps.data.start_hour }} - {{ slotProps.data.end_hour }} </template>
                        </Column>

                        <Column header="Status" style="width: 120px">
                            <template #body="slotProps">
                                <Tag
                                    :value="statusFormat(slotProps.data.status)"
                                    :severity="getStatusSeverity(slotProps.data.status)"
                                    class="px-2 py-1 text-xs md:text-sm"
                                />
                            </template>
                        </Column>

                        <Column header="Auto Cancel In" style="width: 160px">
                            <template #body="slotProps">
                                <span v-if="slotProps.data.status === 'booked'">
                                    {{ countdowns[slotProps.data.id] === 'Expired' ? 'Auto-cancelled soon...' : countdowns[slotProps.data.id] }}
                                </span>
                                <span v-else>-</span>
                            </template>
                        </Column>

                        <Column header="Actions" style="width: 180px; text-align: center">
                            <template #body="slotProps">
                                <div class="flex justify-center gap-2">
                                    <Button
                                        label="Confirm"
                                        icon="pi pi-check"
                                        class="p-button-rounded p-button-success p-button-sm"
                                        :disabled="slotProps.data.status === 'checked_in' || slotProps.data.status === 'cancelled'"
                                        @click="openConfirmDialog(slotProps.data)"
                                    />
                                    <Button
                                        label="Cancel"
                                        icon="pi pi-times"
                                        class="p-button-rounded p-button-danger p-button-sm"
                                        :disabled="slotProps.data.status === 'checked_in' || slotProps.data.status === 'cancelled'"
                                        @click="openCancelDialog(slotProps.data)"
                                    />
                                    <Button
                                        icon="pi pi-pencil"
                                        class="p-button-rounded p-button-info p-button-sm"
                                        :disabled="slotProps.data.status === 'checked_in' || slotProps.data.status === 'cancelled'"
                                        @click="handleEdit(slotProps.data)"
                                    />
                                </div>
                            </template>
                        </Column>
                    </DataTable>

                    <div class="mt-4 flex justify-center">
                        <Paginator
                            :rows="props.bookings.per_page"
                            :totalRecords="props.bookings.total"
                            :first="(props.bookings.current_page - 1) * props.bookings.per_page"
                            @page="onPageChange"
                            class="text-xs md:text-sm"
                        />
                    </div>
                </div>
            </div>
        </div>
        <BookingCreate v-model:visible="showDialog" :rooms="rooms" />
        <Dialog v-model:visible="showConfirmDialog" modal header="Confirm Attendance" :style="{ width: '400px' }">
            <p v-if="selectedBooking">
                <template v-if="selectedBooking.status === 'cancelled'"> This booking has been cancelled. You cannot confirm it. </template>
                <template v-else>
                    Are you sure you want to confirm attendance for:
                    <br />
                    <b>{{ selectedBooking.room?.name }}</b
                    ><br />
                    {{ selectedBooking.meeting_date }}<br />
                    {{ selectedBooking.start_hour }} - {{ selectedBooking.end_hour }}
                </template>
            </p>

            <template #footer>
                <button type="button" class="rounded bg-gray-200 px-4 py-2 hover:bg-gray-300" @click="showConfirmDialog = false">Close</button>

                <button
                    v-if="selectedBooking?.status !== 'cancelled'"
                    type="button"
                    class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700"
                    @click="updateBookingStatus('checked_in')"
                >
                    Confirm
                </button>
            </template>
        </Dialog>
        <Dialog v-model:visible="showCancelDialog" modal header="Cancel Booking" :style="{ width: '400px' }">
            <p v-if="selectedBooking">
                Are you sure you want to cancel this booking?
                <br />
                <b>{{ selectedBooking.room?.name }}</b
                ><br />
                {{ selectedBooking.meeting_date }}<br />
                {{ selectedBooking.start_hour }} - {{ selectedBooking.end_hour }}
            </p>
            <template #footer>
                <button type="button" class="rounded bg-gray-200 px-4 py-2 hover:bg-gray-300" @click="showCancelDialog = false">Back</button>
                <button type="button" class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-700" @click="updateBookingStatus('cancelled')">
                    Cancel Booking
                </button>
            </template>
        </Dialog>
        <BookingEdit
            v-model:visible="showEditDialog"
            :booking="selectedBooking"
            :rooms="props.rooms"
            redirect-to="user.booking"
            :showStatusDropdown="false"
        />

        <Toast />
    </AppLayout>
</template>
