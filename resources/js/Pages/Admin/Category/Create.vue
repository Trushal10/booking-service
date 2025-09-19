<template>
    <Head title="Category Create" />
    <Breadcrum :breadcrum="breadcrum" />
    <div class="flex lg:flex-nowrap flex-wrap gap-5">
        <div class="w-full">
            <div class="py-5 px-1 space-y-6 bg-white dark:bg-white/[0.03] border border-gray-200 rounded-2xl dark:border-gray-800">
                <form @submit.prevent="submit()" enctype="multipart/form-data">
                    <div class="flex flex-wrap gap-y-3">
                        <div class="w-full px-2.5 xl:w-1/2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Category Name<span class="text-error-500">*</span>
                            </label>
                            <input type="text" id="name" v-model="form.name"  placeholder="category name" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                            <p v-if="form.errors?.name" class="text-theme-xs text-error-500 mt-1.5">
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div class="w-full px-2.5 xl:w-1/2">
                            <label for="summary" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Summary<span class="text-error-500">*</span>
                            </label>
                            <input type="text" id="summary" v-model="form.summary"  placeholder="summary" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                            <p v-if="form.errors?.summary" class="text-theme-xs text-error-500 mt-1.5">
                                {{ form.errors.summary }}
                            </p>
                        </div>
                        
                        <div class="w-full px-2.5 xl:w-1/1">
                            <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Description<span class="text-error-500">*</span>
                            </label>
                            <input type="text" id="description" v-model="form.description"  placeholder="description" class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                            <p v-if="form.errors?.description" class="text-theme-xs text-error-500 mt-1.5">
                                {{ form.errors.description }}
                            </p>
                        </div>
                        
                        <div class="w-full px-2.5 xl:w-1/2">
                            <label for="file_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Icon Image<span class="text-error-500">*</span>
                            </label>
                            <div @click="openIconInput" class="w-1/1 cursor-pointer dropzone hover:border-brand-500! dark:hover:border-brand-500! rounded-xl border border-dashed! border-gray-300! bg-gray-50 p-4 dark:border-gray-700! dark:bg-gray-900">
                                <input @change="handleIconChange" type="file" ref="iconInput" class="hidden">
                                <div class="dz-message m-0! text-center">
                                    <div v-if="!previewImage" class="mb-[22px] flex justify-center">
                                        <div class="flex h-[68px] w-[68px] items-center justify-center rounded-full bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-400">
                                            <svg class="fill-current" width="29" height="28" viewBox="0 0 29 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5019 3.91699C14.2852 3.91699 14.0899 4.00891 13.953 4.15589L8.57363 9.53186C8.28065 9.82466 8.2805 10.2995 8.5733 10.5925C8.8661 10.8855 9.34097 10.8857 9.63396 10.5929L13.7519 6.47752V18.667C13.7519 19.0812 14.0877 19.417 14.5019 19.417C14.9161 19.417 15.2519 19.0812 15.2519 18.667V6.48234L19.3653 10.5929C19.6583 10.8857 20.1332 10.8855 20.426 10.5925C20.7188 10.2995 20.7186 9.82463 20.4256 9.53184L15.0838 4.19378C14.9463 4.02488 14.7367 3.91699 14.5019 3.91699ZM5.91626 18.667C5.91626 18.2528 5.58047 17.917 5.16626 17.917C4.75205 17.917 4.41626 18.2528 4.41626 18.667V21.8337C4.41626 23.0763 5.42362 24.0837 6.66626 24.0837H22.3339C23.5766 24.0837 24.5839 23.0763 24.5839 21.8337V18.667C24.5839 18.2528 24.2482 17.917 23.8339 17.917C23.4197 17.917 23.0839 18.2528 23.0839 18.667V21.8337C23.0839 22.2479 22.7482 22.5837 22.3339 22.5837H6.66626C6.25205 22.5837 5.91626 22.2479 5.91626 21.8337V18.667Z" fill="" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div v-if="previewIconImage" class="mb-4 flex justify-center">
                                        <img :src="previewIconImage" class="max-h-48 rounded-md object-cover" alt="Preview">
                                    </div>
                                    <h4 v-if="!previewIconImage" class="text-theme-xl mb-3 font-semibold text-gray-800 dark:text-white/90">
                                        Add icon image
                                    </h4>
                                    <span v-if="!previewIconImage" class="mx-auto mb-2 block w-full max-w-[290px] text-sm text-gray-700 dark:text-gray-400">
                                        Click to upload your PNG, JPG, WebP, or SVG images
                                    </span>
                                    <span class="text-theme-sm text-brand-500 font-medium underline">
                                        {{ previewIconImage ? 'Change Image' : 'Browse File' }}
                                    </span>
                                    <button v-if="previewIconImage" @click.stop="removeIconImage" class="mt-3 block mx-auto text-theme-sm text-red-500 font-medium underline">
                                        Remove Image
                                    </button>
                                </div>
                            </div>
                            <p v-if="form.errors?.icon_img" class="text-theme-xs text-error-500 mt-1.5">
                                {{ form.errors.icon_img }}
                            </p>
                        </div>
                        
                        <div class="w-full px-2.5 xl:w-1/2">
                            <label for="file_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                Image<span class="text-error-500">*</span>
                            </label>
                            <div @click="openFileInput" class="w-1/1 cursor-pointer dropzone hover:border-brand-500! dark:hover:border-brand-500! rounded-xl border border-dashed! border-gray-300! bg-gray-50 p-4 dark:border-gray-700! dark:bg-gray-900">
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
                         
                        <div class="w-full px-2.5 xl:w-1/1">
                            <label for="status" class="flex cursor-pointer items-center gap-3 text-medium font-medium text-gray-800 select-none dark:text-white/90">
                               Status ?
                                <div class="relative">
                                    <input @change="form.status = !form.status" type="checkbox" id="status" class="sr-only"/>
                                    <div :class="form.status ? 'bg-brand-500 dark:bg-brand-500' : 'bg-gray-200 dark:bg-white/10'" class="block h-6 w-11 rounded-full"></div>
                                    <div :class="form.status ? 'translate-x-full rtl:-translate-x-full' : 'translate-x-0'" class="shadow-theme-sm absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white duration-300 ease-linear"></div>
                                </div>
                            </label>
                        </div>
                        <div class="flex items-center gap-3 mt-1">
                            <button type="submit" class="flex items-center justify-center px-10 m-2 w-full gap-2 p-3 text-sm font-medium text-white transition-colors rounded-lg bg-brand-500 hover:bg-brand-600">
                                Save
                                <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4.98481 2.44399C3.11333 1.57147 1.15325 3.46979 1.96543 5.36824L3.82086 9.70527C3.90146 9.89367 3.90146 10.1069 3.82086 10.2953L1.96543 14.6323C1.15326 16.5307 3.11332 18.4291 4.98481 17.5565L16.8184 12.0395C18.5508 11.2319 18.5508 8.76865 16.8184 7.961L4.98481 2.44399ZM3.34453 4.77824C3.0738 4.14543 3.72716 3.51266 4.35099 3.80349L16.1846 9.32051C16.762 9.58973 16.762 10.4108 16.1846 10.68L4.35098 16.197C3.72716 16.4879 3.0738 15.8551 3.34453 15.2223L5.19996 10.8853C5.21944 10.8397 5.23735 10.7937 5.2537 10.7473L9.11784 10.7473C9.53206 10.7473 9.86784 10.4115 9.86784 9.99726C9.86784 9.58304 9.53206 9.24726 9.11784 9.24726L5.25157 9.24726C5.2358 9.20287 5.2186 9.15885 5.19996 9.11528L3.34453 4.77824Z" fill=""></path>
                                </svg>
                            </button>

                            <Link :href="route('admin.categories')" class="flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                              Cancel
                            </Link>
                        </div>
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
        category: Object,
    },
    components: {
        Head,
        Breadcrum,
        Link
    },
    data() {
        return {
            breadcrum: {
                currentPage: 'Cotegory',
                previousPage: 'Dashboard',
                previousPageUrl: route('admin.dashboard')
            },
            form : {
                name :this.category?.name || '',
                summary : this.category?.summary || '',
                description : this.category?.description || '',
                image: this.category?.image || '',
                icon_img: this.category?.icon_img || '',
                status :  this.category?.status ?? true,
            },
            previewImage: null,
            previewIconImage:null,
        }
    },
    mounted() {
        this.previewImage = this.category?.image ? `/storage/category/${this.category.image}` : null;
        this.previewIconImage = this.category?.icon_img ? `/storage/category/${this.category.icon_img}` : null;
    },
    methods : {
        openFileInput() {
            this.$refs.fileInput.click();
        },
        openIconInput() {
            this.$refs.iconInput.click();
        },
        handleFileChange(e) {
            const file = e.target.files[0];
            if (file) {
                 this.form.image = file;
                this.previewImage = URL.createObjectURL(file);
            }
        },
        handleIconChange(e) {
            const file = e.target.files[0];
            if (file) {
                this.form.icon_img = file;
                this.previewIconImage = URL.createObjectURL(file);
            }
        },
        removeImage() {
            this.form.image = null;
            this.previewImage = null;
            this.$refs.imageInput.value = '';
        },
        removeIconImage() {
            this.form.icon_image = null;
            this.previewIconImage = null;
            this.$refs.iconInput.value = '';
        },
        submit() {
            let url = route('admin.category.save');
            if(this.category?.id) {
                url = route('admin.category.update', this.category.id);
                this.form._method = 'put';
            }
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