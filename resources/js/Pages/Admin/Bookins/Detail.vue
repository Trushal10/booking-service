<template>

    <Head title="Bookings" />
    <Breadcrum :breadcrum="breadcrum" />
    <div class="border-gray-100 dark:border-gray-800">
        <div class="space-y-5">
           <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] xl:w-4/4">
            <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h3 class="font-medium text-gray-800 text-theme-xl dark:text-white/90">
                    Booking No
                </h3>

                <div class="flex gap-5">
                    <h4 class="text-base font-medium text-gray-700 dark:text-gray-400">
                        ID : #{{ booking?.booking_no }}
                    </h4>
    
                    <div>
                        <div v-if="!booking.editing">
                            <span
                                @click="startEditing(booking)"
                                :class="{
                                    'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/15 dark:text-yellow-400': booking.status === 'pending',
                                    'bg-green-100 text-green-700 dark:bg-green-500/15 dark:text-green-400': booking.status === 'confirmed',
                                    'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-400': booking.status === 'cancelled',
                                    'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-400': booking.status === 'completed'
                                }"
                                class="rounded-full px-3 py-1 text-theme-xs font-bold text-[15px] capitalize cursor-pointer transition hover:scale-105"
                            >
                                {{ booking.status }}
                            </span>
                        </div>
    
                        <div v-else>
                            <select
                                v-model="booking.newStatus"
                                @change="submitStatus(booking)"
                                @blur="booking.editing = false"
                                class="rounded-full px-3 py-1 text-theme-xs font-medium capitalize bg-white dark:bg-gray-800 border border-gray-300 dark:border-white/[0.1] text-gray-700 dark:text-white"
                            >
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-5 xl:p-8">
                <div class="flex flex-col gap-6 mb-9 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-400">
                        User info
                        </span>

                        <h5 class="mb-2 text-base font-semibold text-gray-800 dark:text-white/90">
                        {{ booking?.useraddress.name }}
                        </h5>

                        <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                        {{ booking?.useraddress.phone }}<br>
                        {{ booking?.useraddress.email }}
                        </p>

                        <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                        {{ booking?.useraddress.address }}
                        </p>

                        <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Issued On:
                        </span>

                        <span class="block text-sm text-gray-500 dark:text-gray-400">
                        {{ new Date(booking.date).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric'
                        }) }} | {{ booking?.slot }}
                        </span>
                    </div>

                    <div class="h-px w-full bg-gray-200 dark:bg-gray-800 sm:h-[158px] sm:w-px"></div>
                        <div class="sm:text-right">
                            <span class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-400">
                            Technichin info 
                            </span>

                            <h5 class="mb-2 text-base font-semibold text-gray-800 dark:text-white/90">
                            Albert Ward
                            </h5>

                            <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                            355, Shobe Lane <br>
                            Colorado, Fort Collins - 80543
                            </p>

                            <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Due On:
                            </span>

                            <span class="block text-sm text-gray-500 dark:text-gray-400">
                            16 March, 2027
                            </span>
                        </div>
                    </div>

                    <!-- Invoice Table Start -->
                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="max-w-full overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-t border-gray-100 dark:border-white/[0.05]">
                                        <th v-for="(column, index) in columns" :key="index"
                                            class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]"
                                            @click="handleSort(column.key)">
                                            <div class="flex items-center justify-between w-full cursor-pointer">
                                                <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">
                                                    {{ column.label }}
                                                </p>
                                                <span class="flex flex-col gap-0.5">
                                                    <svg :class="{ 'fill-blue-500 dark:fill-blue-500' : sortKey === column.key && sortDirection === 'asc', 'fill-gray-300 dark:fill-gray-700': sortKey !== column.key || sortDirection !== 'asc' }" width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M4.40962 0.585167C4.21057 0.300808 3.78943 0.300807 3.59038 0.585166L1.05071 4.21327C0.81874 4.54466 1.05582 5 1.46033 5H6.53967C6.94418 5 7.18126 4.54466 6.94929 4.21327L4.40962 0.585167Z"></path>
                                                    </svg>
                                                    <svg :class="{ 'fill-blue-500 dark:fill-blue-500': sortKey === column.key && sortDirection === 'desc', 'fill-gray-300 dark:fill-gray-700': sortKey !== column.key || sortDirection !== 'desc' }" width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M4.40962 4.41483C4.21057 4.69919 3.78943 4.69919 3.59038 4.41483L1.05071 0.786732C0.81874 0.455343 1.05582 0 1.46033 0H6.53967C6.94418 0 7.18126 0.455342 6.94929 0.786731L4.40962 4.41483Z"></path>
                                                    </svg>
                                                </span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(service, index) in booking.bookingservices" :key="index"
                                        class="border-t border-gray-100 dark:border-white/[0.05]">
                                        <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                            <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                            {{ index + 1 }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                            <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                                {{ service?.service.name }}
                                            </p>
                                        </td>
                                    
                                        <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                            <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                            {{ service?.quantity }}
                                            </p>
                                        </td>
                                        <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                            <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                            {{ service?.price }}
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Invoice Table End -->

                    <div class="pb-6 my-6 text-right border-b border-gray-100 dark:border-gray-800">
                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                            Sub Total amount: {{ booking?.sub_total }}
                        </p>

                        <p class="text-lg font-semibold text-gray-800 dark:text-white/90">
                            Total : {{ booking?.total }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                        <Link :href="route('admin.bookings')" class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                          Back
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Head, router, Link } from "@inertiajs/vue3";
import Layout from "@/Layout/MainLayout.vue";
import Breadcrum from "@/Components/Breadcrum.vue";
import Common from "@/Components/Composables/Common";

export default {
    layout: Layout,
    components: {
        Head,
        Breadcrum,
        Link
    },
    props: {
        booking: {
            type: Object,
            default: () => []
        },
        filters: {
            type: Object,
            default: () => ({})
        }
    },
    data() {
        return {
            breadcrum: {
                currentPage: 'Bookings Table',
                previousPage: 'Dashboard',
                previousPageUrl: route('admin.dashboard')
            },
            columns: [
                { key: 'id', label: 'Id' },
                { key: 'service', label: 'Service' },
                { key: 'quantity', label: 'Quantity' },
                { key: 'price', label: 'Price' },
            ],
            perPage: 10,
            search: this.filters?.search || '',
            sortKey: '',
            sortDirection: 'asc',
            searchTimeOut: null, 
        }
    },
    created() {
        const { sortTable } = Common();
        this.sortTable = sortTable;
    },
    watch: {
        search(value) {
            document.body.style.cursor = 'progress';
            clearTimeout(this.searchTimeOut);
            this.searchTimeOut =  setTimeout( () => {
                this.$inertia.get(route('admin.bookings'), { search: value }, {
                    preserveState: true,
                    replace: true,
                    onFinish: () => {
                        document.body.removeAttribute('style');
                    }
                });
            }, 1000);
        }
    },
    methods: {
        handleSort(key) {
            if (this.sortKey === key) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortKey = key;
                this.sortDirection = 'asc';
            }
            this.booking.data = this.sortTable(key, this.booking.data);
        },
        startEditing(booking) {
            booking.editing = true;
            booking.newStatus = booking.status;
        },
        submitStatus(booking) {
            const url = route('admin.booking.update', booking.id);
            const payload = {
                _method: 'put',
                status: booking.newStatus,
            };

            router.post(url, payload, {
                onSuccess: () => {
                    booking.status = booking.newStatus;
                    booking.editing = false;
                },
                onError: (errors) => {
                    console.log(errors);
                }
            });
        }
    }
}
</script>