<template>

    <Head title="Users" />
    <Breadcrum :breadcrum="breadcrum" />
    <div class="border-gray-100 dark:border-gray-800">
        <div class="space-y-5">
            <div class="overflow-hidden rounded-xl bg-white dark:border-gray-800 dark:bg-white/[0.01]">
                <div class="flex flex-col gap-2 px-4 py-4 border border-b-0 border-gray-100 dark:border-white/[0.05] rounded-t-xl sm:flex-row sm:items-center sm:justify-between">
                    <div class="relative">
                        <input type="text" v-model="search" placeholder="Search..." class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-11 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800 xl:w-[300px]">
                        <button class="absolute text-gray-500 -translate-y-1/2 left-4 top-1/2 dark:text-gray-400">
                            <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.04199 9.37381C3.04199 5.87712 5.87735 3.04218 9.37533 3.04218C12.8733 3.04218 15.7087 5.87712 15.7087 9.37381C15.7087 12.8705 12.8733 15.7055 9.37533 15.7055C5.87735 15.7055 3.04199 12.8705 3.04199 9.37381ZM9.37533 1.54218C5.04926 1.54218 1.54199 5.04835 1.54199 9.37381C1.54199 13.6993 5.04926 17.2055 9.37533 17.2055C11.2676 17.2055 13.0032 16.5346 14.3572 15.4178L17.1773 18.2381C17.4702 18.531 17.945 18.5311 18.2379 18.2382C18.5308 17.9453 18.5309 17.4704 18.238 17.1775L15.4182 14.3575C16.5367 13.0035 17.2087 11.2671 17.2087 9.37381C17.2087 5.04835 13.7014 1.54218 9.37533 1.54218Z" fill=""></path>
                            </svg>
                        </button>
                    </div>
                </div>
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
                            <tr v-for="(user, index) in users.data" :key="index"
                                class="border-t border-gray-100 dark:border-white/[0.05]">
                                <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                    <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                      {{ index + 1 }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                    <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                      {{ user.name }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                    <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                      {{ user.email }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                    <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                      {{ user.phone }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 border border-gray-100 dark:border-white/[0.05]">
                                    <p class="text-gray-700 text-theme-sm dark:text-gray-400">
                                      {{ user.city }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
                                    <div v-if="!user.editing">
                                        <span
                                            @click="startEditing(user)"
                                            :class="{
                                                'bg-green-100 text-green-700 dark:bg-green-500/15 dark:text-green-400': user.is_active === 1,
                                                'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-400': user.is_active === 0,
                                            }"
                                            class="rounded-full px-3 py-1 text-theme-xs font-bold text-[13px] capitalize cursor-pointer transition hover:scale-105"
                                        >
                                            {{ user.is_active === 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>

                                    <div v-else>
                                        <select
                                            v-model="user.newStatus"
                                            @change="submitStatus(user)"
                                            @blur="user.editing = false"
                                            class="rounded-full px-3 py-1 text-theme-xs font-medium capitalize bg-white dark:bg-gray-800 border border-gray-300 dark:border-white/[0.1] text-gray-700 dark:text-white"
                                        >
                                            <option :value="1">Active</option>
                                            <option :value="0">Inactive</option>
                                        </select>
                                    </div>                               
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <Pagination :links="users.links" />
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Head, router } from "@inertiajs/vue3";
import Layout from "@/Layout/MainLayout.vue";
import Pagination from '@/components/Pagination.vue';
import Breadcrum from "@/Components/Breadcrum.vue";
import Common from "@/Components/Composables/Common";

export default {
    layout: Layout,
    components: {
        Pagination,
        Head,
        Breadcrum,
    },
    props: {
        users: {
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
                currentPage: 'Users Table',
                previousPage: 'Dashboard',
                previousPageUrl: route('admin.dashboard')
            },
            columns: [
                { key: 'id', label: 'Id' },
                { key: 'name', label: 'Name' },
                { key: 'email', label: 'Email' },
                { key: 'phone', label: 'Phone' },
                { key: 'city', label: 'City' },
                { key: 'status', label: 'Status' },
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
                this.$inertia.get(route('admin.users'), { search: value }, {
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
        startEditing(user) {
            user.newStatus = user.is_active;
            user.editing = true;
        },
        submitStatus(user) {
            console.log(user)
            const url = route('admin.user.update', user.id);
            const payload = {
                _method: 'put',
                is_active: user.newStatus,
            };

            router.post(url, payload, {
                onSuccess: () => {
                    user.status = user.newStatus;
                    user.editing = false;
                },
                onError: (errors) => {
                    console.log(errors);
                }
            });
        },
        handleSort(key) {
            if (this.sortKey === key) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                this.sortKey = key;
                this.sortDirection = 'asc';
            }
            this.users.data = this.sortTable(key, this.users.data);
        }
    }
}
</script>