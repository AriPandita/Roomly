<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Chart from 'primevue/chart';
import ConfirmDialog from 'primevue/confirmdialog';
import DatePicker from 'primevue/datepicker';
import Toast from 'primevue/toast';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from 'primevue/usetoast';
import { defineProps, onMounted, ref } from 'vue';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import BookingCreate from './booking/BookingCreate.vue';
import BookingData from './booking/BookingData.vue';
import BookingEdit from './booking/BookingEdit.vue';

const prop = defineProps({
    bookings: Object,
    rooms: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    stats: { type: Object, default: () => ({}) },
});

const breadcrumbs = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const toast = useToast();
const confirm = useConfirm();

const showDialog = ref(false);
const showEditDialog = ref(false);
const selectedBooking = ref(null);
const filterDate = ref(prop.filters.date ? new Date(prop.filters.date) : null);

const handleEdit = (booking) => {
    selectedBooking.value = booking;
    showEditDialog.value = true;
};

const formatDate = (date) => {
    if (!date) return null;
    const pad = (n) => n.toString().padStart(2, '0');

    const year = date.getFullYear();
    const month = pad(date.getMonth() + 1);
    const day = pad(date.getDate());

    return `${year}-${month}-${day}`;
};

const handleFilter = () => {
    const formattedDate = filterDate.value ? formatDate(new Date(filterDate.value)) : null;

    console.log('Sending date:', formattedDate);

    router.get('/dashboard', { date: formattedDate });
};

const clearFilter = () => {
    filterDate.value = null;
    router.get('/dashboard', { date: null });
};

const roomChartData = ref();
const roomChartOptions = ref();

const statusChartData = ref();
const statusChartOptions = ref();

onMounted(() => {
    roomChartData.value = setRoomChartData();
    roomChartOptions.value = setRoomChartOptions();

    statusChartData.value = setStatusChartData();
    statusChartOptions.value = setStatusChartOptions();
});

const setRoomChartData = () => {
    return {
        labels: ['Total Rooms', 'Used Rooms'],
        datasets: [
            {
                label: 'Rooms',
                data: [prop.stats.totalRooms, prop.stats.usedRooms],
                backgroundColor: ['rgba(249, 115, 22, 0.2)', 'rgba(16, 185, 129, 0.6)'],
                borderColor: ['rgb(249, 115, 22)', 'rgb(16, 185, 129)'],
                borderWidth: 1,
            },
        ],
    };
};

const setRoomChartOptions = () => {
    const documentStyle = getComputedStyle(document.documentElement);
    const textColor = documentStyle.getPropertyValue('--p-text-color');
    const textColorSecondary = documentStyle.getPropertyValue('--p-text-muted-color');
    const surfaceBorder = documentStyle.getPropertyValue('--p-content-border-color');

    return {
        plugins: {
            legend: {
                labels: {
                    color: textColor,
                },
            },
            tooltip: {
                callbacks: {
                    label: (context) => `${context.label}: ${context.raw}`,
                },
            },
        },
        scales: {
            x: {
                ticks: {
                    color: textColorSecondary,
                },
                grid: {
                    color: surfaceBorder,
                },
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: textColorSecondary,
                },
                grid: {
                    color: surfaceBorder,
                },
            },
        },
    };
};

const setStatusChartData = () => {
    const documentStyle = getComputedStyle(document.body);
    return {
        labels: ['Checked In', 'Cancelled'],
        datasets: [
            {
                data: [prop.stats.checkedIn, prop.stats.cancelled],
                backgroundColor: [documentStyle.getPropertyValue('--p-green-500'), documentStyle.getPropertyValue('--p-red-500')],
                hoverBackgroundColor: [documentStyle.getPropertyValue('--p-green-400'), documentStyle.getPropertyValue('--p-red-400')],
            },
        ],
    };
};

const setStatusChartOptions = () => {
    const documentStyle = getComputedStyle(document.documentElement);
    const textColor = documentStyle.getPropertyValue('--p-text-color');

    return {
        plugins: {
            legend: {
                labels: {
                    usePointStyle: true,
                    color: textColor,
                },
            },
            tooltip: {
                callbacks: {
                    label: (context) => `${context.label}: ${context.raw}`,
                },
            },
        },
    };
};
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
                <PlaceholderPattern />

                <div class="grid grid-cols-1 gap-6 p-5 md:grid-cols-2">
                    <div class="card rounded-2xl p-4 shadow-sm">
                        <h3 class="mb-4 text-base font-semibold md:text-lg">Rooms Usage Today</h3>
                        <Chart type="bar" :data="roomChartData" :options="roomChartOptions" class="h-52 w-full sm:h-60 md:h-72" />
                    </div>

                    <div class="card flex flex-col items-center rounded-2xl p-4 shadow-sm">
                        <h3 class="mb-4 text-base font-semibold md:text-lg">Booking Status Today</h3>
                        <Chart
                            type="pie"
                            :data="statusChartData"
                            :options="statusChartOptions"
                            class="h-52 w-full max-w-[16rem] sm:h-60 sm:max-w-[20rem] md:h-72 md:max-w-[24rem]"
                        />
                    </div>
                </div>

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
                        class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-800 hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 focus:outline-none sm:w-auto"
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

                <BookingData :bookings="prop.bookings" @editBooking="handleEdit" @deleteBooking="handleDelete" />
                <BookingCreate v-model:visible="showDialog" :rooms="prop.rooms" />
                <BookingEdit v-model:visible="showEditDialog" :booking="selectedBooking" :rooms="prop.rooms" redirect-to="dashboard" />
            </div>
        </div>
        <Toast />
        <ConfirmDialog />
    </AppLayout>
</template>
