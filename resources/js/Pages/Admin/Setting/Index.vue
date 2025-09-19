<template>
    <Head title="Service" />
    <Breadcrum :breadcrum="breadcrum" />
    <div class="flex lg:flex-nowrap flex-wrap gap-5">
        <div class="w-full">
            <div class="py-5 px-1 space-y-6 bg-white dark:bg-white/[0.03] border border-gray-200 rounded-2xl dark:border-gray-800">
                <form @submit.prevent="submit()" enctype="multipart/form-data">
                    <div class="flex flex-col px-4 gap-6 md:flex-row">
                        <!-- Left Column -->
                        <div class="flex-1 space-y-4">
                            <!-- Personal Information Section -->
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Personal Information</h3>
                                
                                <div class="space-y-4">
                                <!-- Name Field -->
                                <div>
                                    <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Name <span class="text-error-500">*</span>
                                    </label>
                                    <input type="text" id="name" v-model="form.name" placeholder="name*"  class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.name" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.name }}
                                    </p>
                                </div>
                                
                                <!-- Email Field -->
                                <div>
                                    <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Email <span class="text-error-500">*</span>
                                    </label>
                                    <input type="email" id="email" v-model="form.email" placeholder="email*" 
                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.email" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.email }}
                                    </p>
                                </div>
                                
                                <!-- Phone Field -->
                                <div>
                                    <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Phone Number <span class="text-error-500">*</span>
                                    </label>
                                    <input type="tel" id="contact_no" v-model="form.contact_no" placeholder="contact no*" 
                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.contact_no" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.contact_no }}
                                    </p>
                                </div>
                                
                                <!-- City Field -->
                                <div>
                                    <label for="city" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    City <span class="text-error-500">*</span>
                                    </label>
                                    <input type="text" id="city" v-model="form.city" placeholder="city*" 
                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.city" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.city }}
                                    </p>
                                </div>
                                <!-- City Field -->
                                <div>
                                    <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        Address<span class="text-error-500">*</span>
                                    </label>
                                    <input type="text" id="address" v-model="form.address" placeholder="address*" 
                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.address" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.address }}
                                    </p>
                                </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Right Column -->
                        <div class="flex-1 space-y-4">
                            <!-- Service Information Section -->
                            <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Social Information</h3>
                                
                                <div class="space-y-4">
                                <!-- Facebook -->
                                <div>
                                    <label for="facebook" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        Fackbook <span class="text-error-500">*</span>
                                    </label>
                                    <input type="text" id="facebook" v-model="form.facebook" placeholder="facebook*" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.facebook" class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.service_name }}
                                    </p>
                                </div>
                                
                                <!-- Instagram -->
                                <div>
                                    <label for="instagram" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        Instagram<span class="text-error-500">*</span>
                                    </label>
                                    <input type="text" id="instagram " v-model="form.instagram " placeholder="instagram*" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                                    <p v-if="form.errors?.instagram " class="text-theme-xs text-error-500 mt-1.5">
                                    {{ form.errors.instagram  }}
                                    </p>
                                </div>
                                </div>
                                <!-- Image Upload Section -->
                                <div class="mt-4">
                                    <label for="file_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        Image <span class="text-error-500">*</span>
                                    </label>
                                    <div @click="openFileInput" class="cursor-pointer dropzone hover:border-brand-500! dark:hover:border-brand-500! rounded-xl border border-dashed! border-gray-300! bg-gray-50 p-4 dark:border-gray-700! dark:bg-gray-900">
                                        <input @change="handleFileChange" type="file" ref="fileInput" class="hidden">
                                        <div class="dz-message m-0! text-center">
                                        <div v-if="!previewImage" class="mb-[22px] flex justify-center">
                                            <div class="flex h-[68px] w-[68px] items-center justify-center rounded-full bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-400">
                                            <svg class="fill-current" width="29" height="28" viewBox="0 0 29 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5019 3.91699C14.2852 3.91699 14.0899 4.00891 13.953 4.15589L8.57363 9.53186C8.28065 9.82466 8.2805 10.2995 8.5733 10.5925C8.8661 10.8855 9.34097 10.8857 9.63396 10.5929L13.7519 6.47752V18.667C13.7519 19.0812 14.0877 19.417 14.5019 19.417C14.9161 19.417 15.2519 19.0812 15.2519 18.667V6.48234L19.3653 10.5929C19.6583 10.8857 20.1332 10.8855 20.426 10.5925C20.7188 10.2995 20.7186 9.82463 20.4256 9.53184L15.0838 4.19378C14.9463 4.02488 14.7367 3.91699 14.5019 3.91699ZM5.91626 18.667C5.91626 18.2528 5.58047 17.917 5.16626 17.917C4.75205 17.917 4.41626 18.2528 4.41626 18.667V21.8337C4.41626 23.0763 5.42362 24.0837 6.66626 24.0837H22.3339C23.5766 24.0837 24.5839 23.0763 24.5839 21.8337V18.667C24.5839 18.2528 24.2482 17.917 23.8339 17.917C23.4197 17.917 23.0839 18.2528 23.0839 18.667V21.8337C23.0839 22.2479 22.7482 22.5837 22.3339 22.5837H6.66626C6.25205 22.5837 5.91626 22.2479 5.91626 21.8337V18.667Z" fill="" />
                                            </svg>
                                            </div>
                                        </div>
                                        <div v-if="previewImage" class="mb-4 flex justify-center">
                                            <img :src="previewImage" class="max-h-48 rounded-md object-cover" alt="Preview">
                                        </div>
                                        <h4 v-if="!previewImage" class="text-theme-xl mb-3 font-semibold text-gray-800 dark:text-white/90">
                                            Add image
                                        </h4>
                                        <span v-if="!previewImage" class="mx-auto mb-2 block w-full max-w-[290px] text-sm text-gray-700 dark:text-gray-400">
                                            Click to upload your PNG, JPG, WebP, or SVG images
                                        </span>
                                        <span class="text-theme-sm text-brand-500 font-medium underline">
                                            {{ previewImage ? 'Change Image' : 'Browse File' }}
                                        </span>
                                        <button v-if="previewImage" @click.stop="removeImage" class="mt-3 block mx-auto text-theme-sm text-red-500 font-medium underline">
                                            Remove Image
                                        </button>
                                        </div>
                                    </div>
                                    <p v-if="form.errors?.image" class="text-theme-xs text-error-500 mt-1.5">
                                        {{ form.errors.image }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Form Actions -->
                    <div class="mt-6 mx-4 flex justify-start gap-3">
                        <Link :href="route('admin.dashboard')" 
                            class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                        Cancel
                        </Link>
                        
                        <button type="submit" class="flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-10 py-3 text-sm font-medium text-white transition-colors hover:bg-brand-600">
                        Save
                        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.98481 2.44399C3.11333 1.57147 1.15325 3.46979 1.96543 5.36824L3.82086 9.70527C3.90146 9.89367 3.90146 10.1069 3.82086 10.2953L1.96543 14.6323C1.15326 16.5307 3.11332 18.4291 4.98481 17.5565L16.8184 12.0395C18.5508 11.2319 18.5508 8.76865 16.8184 7.961L4.98481 2.44399ZM3.34453 4.77824C3.0738 4.14543 3.72716 3.51266 4.35099 3.80349L16.1846 9.32051C16.762 9.58973 16.762 10.4108 16.1846 10.68L4.35098 16.197C3.72716 16.4879 3.0738 15.8551 3.34453 15.2223L5.19996 10.8853C5.21944 10.8397 5.23735 10.7937 5.2537 10.7473L9.11784 10.7473C9.53206 10.7473 9.86784 10.4115 9.86784 9.99726C9.86784 9.58304 9.53206 9.24726 9.11784 9.24726L5.25157 9.24726C5.2358 9.20287 5.2186 9.15885 5.19996 9.11528L3.34453 4.77824Z" fill=""></path>
                        </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { Head, router, Link } from "@inertiajs/vue3";
import Layout from "@/Layout/MainLayout.vue";
import Breadcrum from "@/Components/Breadcrum.vue";

export default {
    layout: Layout,
    props: {
        setting: Object,
        categories: Object
    },
    components: {
        Head,
        Breadcrum,
        Link
    },
    data() {
        return {
            breadcrum: {
                currentPage: 'Setting',
                previousPage: 'Dashboard',
                previousPageUrl: route('admin.dashboard')
            },
            form: {
                id: this.setting?.id || '',
                name: this.setting?.name || '',
                email: this.setting?.email || '',
                contact_no: this.setting?.contact_no || '',
                address: this.setting?.address || '',
                city: this.setting?.city || '',
                facebook: this.setting?.facebook || '',
                instagram: this.setting?.instagram || '',
                image: this.setting?.image || '',
            },
            previewImage: null,
        }
    },
    mounted() {
        this.previewImage = this.setting?.image ? `/storage/setting/${this.setting.image}` : null;
        console.log(this.previewImage);
    },
    methods : {
        openFileInput() {
            this.$refs.fileInput.click();
        },
        handleFileChange(e) {
            const file = e.target.files[0];
            if (file) {
                this.form.image = file;
                this.previewImage = URL.createObjectURL(file);
            }
        },
        removeImage() {
            this.previewImage = null;
            this.form.image = null;
            this.$refs.fileInput.value = '';
        },
        submit() {
            const url = route('admin.setting.update', this.setting.id);
            this.form._method = 'put';
            
            this.form.errors = {},
            router.post(url, this.form, {
                onSuccess: () => {
                },
                onError: (errors) => {
                    this.form.errors = errors;
                },
            });
        }
    }
}
</script>