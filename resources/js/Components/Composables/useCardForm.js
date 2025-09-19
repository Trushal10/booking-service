import { reactive } from "vue";

export default function useCardForm(card = {}, serviceImages = []) {
    let form = reactive({
        _method: 'put',
        banner: card?.banner ?? '',
        logo: card?.logo ?? '',
        title: card?.title ?? '',
        slug: card?.slug ?? '',
        sub_title: card?.sub_title ?? '',
        designation: card?.designation ?? '',
        description: card?.description ?? '',
        is_contacts_enabled: card?.is_contacts_enabled ?? true,
        contacts: card?.contacts && Object.keys(card?.contacts).length > 0 ? card?.contacts : {
            contact_no: '',
            whatsapp: '',
            email: '',
            linkedin: '',
        },
        is_business_hours_enabled: card?.is_business_hours_enabled ?? true,
        business_hours: card?.business_hours?.length > 0 ? card?.business_hours : [
            {
                day: 'Monday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Tuesday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Wednesday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Thursday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Friday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Saturday',
                active: true,
                start_time: '09:00',
                end_time: '18:00',
            },
            {
                day: 'Sunday',
                active: false,
                start_time: '',
                end_time: '',
            },
        ],
        is_appointment_enabled: card?.is_appointment_enabled ?? true,
        appointments: card?.appointments?.length > 0 ? card?.appointments : [],
        is_services_enabled: card?.is_services_enabled ?? true,
        services: card?.services?.length > 0 ? card.services : [],
        is_products_enabled: card?.is_products_enabled ?? true,
        products: card?.products?.length > 0 ? card.products : [],
        is_testimonials_enabled: card?.is_testimonials_enabled ?? true,
        testimonials: card?.testimonials?.length > 0 ? card.testimonials : [],
        is_google_map_enabled: card?.is_google_map_enabled ?? true,
        google_map: card?.google_map ?? {
            value: '',
        },
        is_app_info_enabled: card?.is_app_info_enabled ?? true,
        appdetails: [
            {
                key: 'playstore',
                value: card?.appdetails?.[0]?.value || '',
            },
            {
                key: 'appstore',
                value: card?.appdetails?.[1]?.value || '',
            }
        ],
        is_gallery_enabled: card?.is_gallery_enabled ?? true,
        galleries : card?.galleries ?? [],
        is_social_links_enabled: card?.is_social_links_enabled ?? true,
        social_links: card?.social_links ?? [],
        is_inquiry_enabled: card?.is_inquiry_enabled ?? true,
    });

    function makeSlug(e) {
        let separator = '-';
        form.slug = e.target.value
            .toString()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim()
            .replace(/\+/g, '')
            .replace(/([a-z0-9])-([a-z0-9])/g, `$1${separator}$2`)
            .replace(/[^a-z0-9 -]/g, '')
            .replace(/-+/g, separator)
            .replace(/\s+/g, separator)
            .replace(new RegExp(`^${separator}|${separator}$`, 'g'), '');
    }

    function handleFileChange(event, key) {
        this.form[key] = '';
        this.form[key] = event.target.files[0];
        this[`${key}Preview`] = URL.createObjectURL(event.target.files[0]);
    }

    function handleNestedImageUpload(event, array, index, key, targetImagesArray) {
        let file = event.target.files[0];
        this.form[array][index][key] = file;
        targetImagesArray[index] = URL.createObjectURL(file);
    }

    return {
        form,
        makeSlug,
        handleFileChange,
        handleNestedImageUpload,
    };
}