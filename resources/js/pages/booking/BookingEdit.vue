<script setup>
import { router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Calendar from 'primevue/calendar';
import Dialog from 'primevue/dialog';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import { useToast } from 'primevue/usetoast';
import { ref, watch } from 'vue';

const toast = useToast();

const props = defineProps({
    visible: Boolean,
    booking: { type: Object, default: () => ({}) },
    rooms: { type: Array, default: () => [] },
    showStatusDropdown: {
        type: Boolean,
        default: true,
    },
    redirectTo: {
        type: String,
        default: null,
    },
});

const emit = defineEmits(['update:visible']);
const showInfoDialog = ref(false);
const internalVisible = ref(props.visible);
const showCapacityDialog = ref(false);
const selectedRoomTemp = ref(null);
const bypassCapacityCheck = ref(false);
const isPrefilling = ref(false);

watch(
    () => props.visible,
    (val) => {
        internalVisible.value = val;
    },
);

const close = () => {
    internalVisible.value = false;
    emit('update:visible', false);
};

const form = useForm({
    room_id: '',
    participants_count: '',
    participants: '',
    meeting_name: '',
    start_time: null,
    end_time: null,
    status: '',
});

const statusOptions = ['booked', 'cancelled', 'checked_in'].map((s) => ({
    label: s.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()),
    value: s,
}));

watch(
    () => props.booking,
    (val) => {
        if (val) {
            isPrefilling.value = true;
            form.room_id = val.room_id ? Number(val.room_id) : null;
            form.participants_count = val.participants_count;
            form.participants = val.participants;
            form.meeting_name = val.meeting_name;
            form.start_time = val.start_time ? new Date(val.start_time) : null;
            form.end_time = val.end_time ? new Date(val.end_time) : null;
            form.status = val.status || 'booked';
            setTimeout(() => {
                isPrefilling.value = false;
            }, 0);
        }
    },
    { immediate: true },
);

watch(
    () => form.room_id,
    (val) => {
        if (isPrefilling.value) return;

        if (bypassCapacityCheck.value) {
            bypassCapacityCheck.value = false;
            return;
        }

        if (!val || !form.participants_count) return;

        const room = props.rooms.find((r) => r.id === val);
        if (room && form.participants_count > room.capacity) {
            selectedRoomTemp.value = room;
            form.room_id = '';
            showCapacityDialog.value = true;
        }
    },
);

const formatDateTime = (date) => {
    if (!date) return null;
    const pad = (n) => n.toString().padStart(2, '0');

    const year = date.getFullYear();
    const month = pad(date.getMonth() + 1);
    const day = pad(date.getDate());
    const hours = pad(date.getHours());
    const minutes = pad(date.getMinutes());
    const seconds = pad(date.getSeconds());

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
};

const validateForm = () => {
    form.clearErrors();
    const errors = {};

    if (!form.participants_count) {
        errors.participants_count = 'Participants count is required';
    }
    if (!form.room_id) {
        errors.room_id = 'Room selection is required';
    }
    if (!form.start_time) {
        errors.start_time = 'Start time is required';
    }
    if (!form.participants) {
        errors.participants = 'Participants is required';
    }
    if (!form.meeting_name) {
        errors.meeting_name = 'Meeting name is required';
    }
    if (!form.end_time) {
        errors.end_time = 'End time is required';
    }

    if (form.start_time && form.end_time && form.end_time <= form.start_time) {
        errors.end_time = 'End time must be after start time';
    }

    if (Object.keys(errors).length) {
        form.setError(errors);
        return false;
    }
    return true;
};

const confirmSelectRoom = () => {
    if (selectedRoomTemp.value) {
        bypassCapacityCheck.value = true;
        form.room_id = selectedRoomTemp.value.id;
    }
    selectedRoomTemp.value = null;
    showCapacityDialog.value = false;
};

const cancelSelectRoom = () => {
    selectedRoomTemp.value = null;
    showCapacityDialog.value = false;
};

const submit = () => {
    if (!validateForm()) return;

    const payload = {
        room_id: form.room_id,
        participants_count: form.participants_count,
        participants: form.participants,
        meeting_name: form.meeting_name,
        start_time: formatDateTime(form.start_time),
        end_time: formatDateTime(form.end_time),
        status: form.status,
    };

    form.put(route('booking.update', props.booking.id), {
        data: payload,
        preserveScroll: true,
        onSuccess: () => {
            toast.add({
                severity: 'success',
                summary: 'Updated',
                detail: 'Booking updated successfully!',
                life: 3000,
            });
            close();

            if (form.status === 'booked') {
                showInfoDialog.value = true;
            }

            if (props.redirectTo) {
                router.visit(route(props.redirectTo));
            }
        },
        onError: (errors) => {
            console.error('Update failed:', errors);
            toast.add({
                severity: 'error',
                summary: 'Error',
                detail: 'Failed to update booking',
                life: 3000,
            });
        },
    });
};
</script>

<template>
    <Dialog v-model:visible="internalVisible" modal header="Edit Booking" :style="{ width: '90vw', maxWidth: '500px' }" @hide="close">
        <form @submit.prevent="submit" class="flex flex-col gap-4">
            <div>
                <label class="mb-1 block font-semibold">Headcount</label>
                <InputText
                    v-model="form.participants_count"
                    type="number"
                    class="w-full"
                    :class="{ 'border-red-500': form.errors.participants_count }"
                />
                <span v-if="form.errors.participants_count" class="text-sm text-red-500">
                    {{ form.errors.participants_count }}
                </span>
            </div>

            <div>
                <label class="mb-1 block font-semibold">Select Room</label>
                <Dropdown
                    v-model="form.room_id"
                    :options="props.rooms"
                    optionLabel="name"
                    optionValue="id"
                    class="w-full"
                    :showClear="true"
                    placeholder="Select a room"
                    :class="{ 'border-red-500': form.errors.room_id }"
                >
                    <template #option="slotProps">
                        <div class="flex w-full justify-between">
                            <span>{{ slotProps.option.name }}</span>
                            <span class="text-sm text-gray-500"> Cap: {{ slotProps.option.capacity }} </span>
                        </div>
                    </template>

                    <template #value="slotProps">
                        <div v-if="slotProps.value">
                            {{ props.rooms.find((r) => r.id === slotProps.value)?.name }}
                            <span class="ml-2 text-xs text-gray-500"> (Cap: {{ props.rooms.find((r) => r.id === slotProps.value)?.capacity }}) </span>
                        </div>
                        <span v-else class="text-gray-400">Select a room</span>
                    </template>
                </Dropdown>

                <span v-if="form.errors.room_id" class="text-sm text-red-500">
                    {{ form.errors.room_id }}
                </span>
            </div>

            <div>
                <label class="mb-1 block font-semibold">Meeting Name</label>
                <InputText v-model="form.meeting_name" class="w-full" />
                <span v-if="form.errors.meeting_name" class="text-sm text-red-500">
                    {{ form.errors.meeting_name }}
                </span>
            </div>

            <div>
                <label class="mb-1 block font-semibold">Participants</label>
                <Textarea v-model="form.participants" rows="3" class="w-full" />
                <span v-if="form.errors.participants" class="text-sm text-red-500">
                    {{ form.errors.participants }}
                </span>
            </div>

            <div>
                <label class="mb-1 block font-semibold">Start Time</label>
                <Calendar
                    v-model="form.start_time"
                    :minDate="new Date()"
                    showTime
                    hourFormat="24"
                    class="w-full"
                    :class="{ 'border-red-500': form.errors.start_time }"
                />
                <span v-if="form.errors.start_time" class="text-sm text-red-500">
                    {{ form.errors.start_time }}
                </span>
            </div>

            <div>
                <label class="mb-1 block font-semibold">End Time</label>
                <Calendar
                    v-model="form.end_time"
                    :minDate="new Date()"
                    showTime
                    hourFormat="24"
                    class="w-full"
                    :class="{ 'border-red-500': form.errors.end_time }"
                />
                <span v-if="form.errors.end_time" class="text-sm text-red-500">
                    {{ form.errors.end_time }}
                </span>
            </div>

            <div v-if="props.showStatusDropdown">
                <label class="mb-1 block font-semibold">Status</label>
                <Dropdown v-model="form.status" :options="statusOptions" optionLabel="label" optionValue="value" class="w-full" />
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <Button label="Cancel" class="p-button-text" @click="close" />
                <Button label="Update" type="submit" class="p-button-warning" :loading="form.processing" />
            </div>
        </form>
    </Dialog>

    <Dialog v-model:visible="showCapacityDialog" modal header="Room Capacity Warning" :style="{ width: '400px' }">
        <p v-if="selectedRoomTemp">
            The selected room <b>{{ selectedRoomTemp.name }}</b> has a maximum capacity of <b>{{ selectedRoomTemp.capacity }}</b
            >, but you entered <b>{{ form.participants_count }}</b> participants.<br /><br />
            Are you sure you want to continue with this room?
        </p>
        <template #footer>
            <button type="button" class="rounded bg-gray-200 px-4 py-2 hover:bg-gray-300" @click="cancelSelectRoom">Cancel</button>
            <button type="button" class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700" @click="confirmSelectRoom">
                Yes, Use This Room
            </button>
        </template>
    </Dialog>

    <Dialog v-model:visible="showInfoDialog" modal header="Booking Updated" :style="{ width: '450px' }">
        <p>
            Your booking has been updated.<br /><br />
            Please <b>confirm your attendance</b> no later than <b>15 minutes before the meeting starts</b>.<br /><br />
            Otherwise, the booking will be <b>automatically cancelled</b>.
        </p>
        <template #footer>
            <button type="button" class="rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700" @click="showInfoDialog = false">OK</button>
        </template>
    </Dialog>
</template>
