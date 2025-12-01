<template>
    <Head>
        <title>{{ trans("Our Services") }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">{{ trans("Our Services") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans("Our Services") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- services area start -->
        <section class="latest-blog__area mt-25 pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="row mb-minus-30">
                    <template v-if="services.data && services.data.length > 0">
                        <div v-for="service in services.data" :key="service.id" class="col-lg-4 col-md-6 mb-30">
                            <div class="swiper-slide latest-blog__item-slide">
                                <div class="latest-blog__item-slide-inner">
                                    <div class="latest-blog__item-media">
                                        <Link :href="getServiceUrl(service)">
                                            <img :src="service.image_link" :alt="getServiceTitle(service)" class="img-fluid">
                                        </Link>
                                    </div>
                                    <div class="latest-blog__item-text">
                                        <div class="latest-blog__item-text-meta d-flex">
                                            <span v-if="service && service.category">
                                                <Link :href="route('services.index', { category: service.category.slug })">
                                                    <i class="fa-regular fa-tag"></i> {{ getCategoryName(service.category) }}
                                                </Link>
                                            </span>
                                        </div>

                                        <div class="latest-blog__item-text-bottom">
                                            <Link :href="getServiceUrl(service)">
                                                <h4>{{ getServiceTitle(service) }}</h4>
                                            </Link>
                                            <Link :href="getServiceUrl(service)" class="readmore d-flex align-items-center">
                                                {{ trans("Read More") }} <i :class="arrowIcon"></i>
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h3 class="text-muted">{{ trans("No services found") }} <i class="fa fa-xmark text-danger"></i></h3>
                            </div>
                        </div>
                    </template>
                </div>

                <div v-if="services.last_page > 1" class="bottom-button d-flex justify-content-center mt-30">
                    <Link
                        v-if="services.links && services.links[0] && services.links[0].url"
                        :href="services.links[0].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-left"></i>
                    </Link>
                    <template v-for="(link, index) in services.links" :key="index">
                        <Link
                            v-if="link.url && index > 0 && index < services.links.length - 1 && parseInt(link.label) <= 3"
                            :href="link.url"
                            :class="['page-link', link.active ? 'active' : '']"
                        >
                            {{ link.label }}
                        </Link>
                    </template>
                    <Link
                        v-if="services.links && services.links[services.links.length - 1] && services.links[services.links.length - 1].url"
                        :href="services.links[services.links.length - 1].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-right"></i>
                    </Link>
                </div>
            </div>
        </section>
        <!-- services area end -->

        <PartnersBrand />
    </app-layout>
</template>

<script setup>
import {computed} from 'vue'
import { usePage, Link, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'
import PartnersBrand from '@/Components/PartnersBrand.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
// Do NOT mutate page.props.services; return a derived, immutable copy instead
const services = computed(() => {
    const source = page.props.services || { data: [], links: [], last_page: 1 }
    const data = Array.isArray(source.data)
        ? source.data.filter(service => service && service.id)
        : []
    // Return a shallow copy with filtered data to avoid reactive feedback loops
    return {
        ...source,
        data,
    }
})

// Helper function to safely get service URL
const getServiceUrl = (service) => {
    if (!service || !service.slug) {
        return '#'
    }
    try {
        return route('services.show', service.slug)
    } catch (e) {
        return '#'
    }
}

// Helper function to get service title (handles translatable)
const getServiceTitle = (service) => {
    if (!service || !service.title) {
        return ''
    }
    if (typeof service.title === 'string') {
        return service.title
    }
    if (typeof service.title === 'object') {
        return service.title[locale.value] || service.title['en'] || service.title[Object.keys(service.title)[0]] || ''
    }
    return ''
}

// Helper function to get category name (handles translatable)
const getCategoryName = (category) => {
    if (!category || !category.name) {
        return ''
    }
    if (typeof category.name === 'string') {
        return category.name
    }
    if (typeof category.name === 'object') {
        return category.name[locale.value] || category.name['en'] || category.name[Object.keys(category.name)[0]] || ''
    }
    return ''
}
const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right';
});
</script>

<script>
export default {
    components: {
        AppLayout
    }
};
</script>

<style scoped>
.latest-blog__item-media {
    border-top-left-radius: 75px;

}
.latest-blog__item-media a img {
    width: 100%;
    height: 325px;

}
.page-link {
    padding: 8px 12px;
    margin: 0 4px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
}

.page-link.active {
    background-color: var(--rr-theme-primary);
    color: white;
    border-color: var(--rr-theme-primary);
}

.page-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}
</style>

