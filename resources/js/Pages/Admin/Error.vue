<template>
  <Head title="404 - Page Not Found" />

  <CommonGridShape />
    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-[242px] text-center sm:max-w-[472px]">
          <h1 class="mb-8 text-title-md font-bold text-gray-800 dark:text-white/90 xl:text-title-2xl">
          404 ERROR
          </h1>
    
          <p class="mb-6 mt-10 text-base text-gray-700 dark:text-gray-400 sm:text-lg">
          We can’t seem to find the page you’re looking for!
          </p>
    
          <Link :href="route('admin.dashboard')" class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-3.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
          Back to Home Page
          </Link>
        </div>
    </div>
</template>

<script>
import { Head, Link } from "@inertiajs/vue3";
import CommonGridShape from "@/Components/CommonGridShape.vue";

export default {
  components: {
    Head,
    CommonGridShape,
    Link
  }
}
</script>
