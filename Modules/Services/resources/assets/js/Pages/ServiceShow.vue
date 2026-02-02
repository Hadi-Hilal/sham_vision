<script setup>
</script>
<template>
    <Head>
        <title>{{ getServiceTitle(service) }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg"
>
            <div class="container">

                <div class="row align-items-center justify-content-center m-auto">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ getServiceTitle(service) }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li>
                                            <span>
                                                <Link :href="route('services.index')">
                                                    {{ trans("Our Services") }}
                                                </Link>
                                            </span>
                                        </li>
                                        <li class="active">
                                            <span>{{ getServiceTitle(service) }}</span>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- service details area start -->
        <section class="mt-25">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8">
                        <div class="service-details">
                            <div class="service-details__card">
                                <img :src="service.image_link" style="height: 300px"/>
                                <div class="service-details__body">
                                    <div class="service-details__content">
                                        <div v-html="service.content "></div>
                                    </div>
                                </div>
                            </div>


                            <div
                                v-if="previousService || nextService"
                                class="next-prev-post mt-60 mb-80 d-none "
                                :class="{ 'rtl': locale === 'ar' }"
                            >
                                <!-- LTR: NEXT on left, PREV on right -->
                                <!-- RTL: PREV on left, NEXT on right -->
                                <div v-if="nextService" class="next-post post-wrap">
                                    <Link :href="getServiceUrl(nextService)" class="btn btn-next">
                                        <span v-if="locale !== 'ar'" class="btn-text">{{ trans("NEXT") }}</span>
                                        <span class="btn-icon-circle btn-icon-circle-next">
                                            <svg v-if="locale === 'ar'" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.5 5L7.5 10L12.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M7.5 5L2.5 10L7.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <svg v-else width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12.5 5L17.5 10L12.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span v-if="locale === 'ar'" class="btn-text">{{ trans("NEXT") }}</span>
                                    </Link>
                                </div>
                                <div v-if="previousService" class="prev-post post-wrap">
                                    <Link :href="getServiceUrl(previousService)" class="btn btn-prev">
                                        <span v-if="locale !== 'ar'" class="btn-icon-circle btn-icon-circle-prev">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.5 5L7.5 10L12.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M7.5 5L2.5 10L7.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                        <span class="btn-text">{{ trans("PREV") }}</span>
                                        <span v-if="locale === 'ar'" class="btn-icon-circle btn-icon-circle-prev">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.5 5L12.5 10L7.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12.5 5L17.5 10L12.5 15" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </span>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div v-if="relatedProjects.length" class="portfolio-details-righ-widget mb-30">
                            <h5 class="title mb-5">{{ trans('Related Projects') }}:</h5>
                            <div class="service-clients-list">
                                <div v-for="item in relatedProjects" :key="item.id" class="service-client-item mb-15">
                                    <RelatedItem
                                        :item="item"
                                        route-name="projects.show"
                                        :show-meta="true"
                                    />
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="col-12">
                        <div v-if="relatedServices.length" class="related-blogs mt-20 mt-xs-10">
                            <h4 class="mb-30">{{ trans('Related Services') }}:</h4>
                            <div class="row">
                                <div v-for="item in relatedServices" :key="item.id" class="col-md-4 mb-30">
                                    <ServiceCard
                                       :service="item"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- service details area end -->
    </app-layout>
</template>

<script setup>
import {computed, ref} from 'vue'
import {usePage, Link, router, Head} from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'
import RelatedItem from '@/Components/RelatedItem.vue'
import ServiceCard from '@/Components/ServiceCard.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)

const locale = computed(() => page.props.locale || 'en')
const service = computed(() => page.props.service)
const relatedServices = computed(() => page.props.relatedServices || [])
const relatedProjects = computed(() => page.props.relatedProjects || [])
const clients = computed(() => page.props.clients || [])

const previousService = computed(() => page.props.previousService)
const nextService = computed(() => page.props.nextService)

const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right';
})



// Helper function to safely get service URL
const getServiceUrl = (serviceItem) => {
    if (!serviceItem || !serviceItem.slug) {
        return '#'
    }
    try {
        return route('services.show', serviceItem.slug)
    } catch (e) {
        return '#'
    }
}


// Helpers to safely handle translatable title/description/category fields
const getServiceTitle = (serviceItem) => {
    if (!serviceItem || !serviceItem.title) {
        return ''
    }
    if (typeof serviceItem.title === 'string') {
        return serviceItem.title
    }
    if (typeof serviceItem.title === 'object') {
        return serviceItem.title[locale.value] ||
            serviceItem.title['en'] ||
            serviceItem.title[Object.keys(serviceItem.title)[0]] ||
            ''
    }
    return ''
}

const getServiceDescription = (serviceItem) => {
    if (!serviceItem || !serviceItem.description) {
        return ''
    }
    if (typeof serviceItem.description === 'string') {
        return serviceItem.description
    }
    if (typeof serviceItem.description === 'object') {
        return serviceItem.description[locale.value] ||
            serviceItem.description['en'] ||
            serviceItem.description[Object.keys(serviceItem.description)[0]] ||
            ''
    }
    return ''
}



</script>

<script>
export default {
    components: {
        AppLayout,ServiceCard
    }
};
</script>

<style scoped>


/* Page banner styling */

.breadcrumb__area {
    position: relative;
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.1);
    z-index: 1;
    pointer-events: none;
}

.breadcrumb__area .container {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
}

.breadcrumb__area .banner-home__middel-shape {
    position: relative;
    z-index: 2;
}


/* Fix white spots - ensure overlay covers everything with ::before as backup */
.breadcrumb__area::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.3);
    z-index: 1;
    pointer-events: none;
}
.service-details {
    margin-bottom: 40px;
}

.service-details__card {
    background: #ffffff;
    border-radius: 32px;
    overflow: hidden;
    box-shadow: 0 18px 45px rgba(15, 25, 40, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.4);
}

.service-details__media {
    position: relative;
    overflow: hidden;
}

.service-details__media img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    transform: scale(1.03);
    transition: transform 0.8s ease;
}

.service-details__card:hover .service-details__media img {
    transform: scale(1.08);
}

.service-details__badge-group {
    position: absolute;
    inset-inline: 24px;
    bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    z-index: 2;
}

.service-details__badge {
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    color: #0f172a;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(10px);
}

.service-details__date {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 500;
    color: #e5f4ff;
    background: linear-gradient(135deg, var(--rr-theme-primary), #6366f1);
}

.service-details__body {
    padding: 28px 26px 30px;
}


.service-details__title {
    font-size: 30px;
    line-height: 1.2;
    margin-bottom: 14px;
}

.service-details__excerpt {
    font-size: 15px;
    color: #4a5764;
    margin-bottom: 18px;
}

.service-details__content :deep(p) {
    margin-bottom: 12px;
    color: #1e293b;
}

.service-details__content :deep(ul),
.service-details__content :deep(ol) {
    padding-left: 20px;
    margin-bottom: 16px;
}

.service-details__meta {
    margin-top: 25px;
    padding-top: 22px;
    border-top: 1px dashed rgba(148, 163, 184, 0.7);
}

.related-blogs .latest-blog__item-slide.service-card--compact {
    border-radius: 24px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.related-blogs .latest-blog__item-slide.service-card--compact:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
}

.latest-blog__item-media {
    border-top-left-radius: 0;
    border-top-right-radius: 0;
    overflow: hidden;
}

.latest-blog__item-media a img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.related-blogs .latest-blog__item-slide.service-card--compact:hover
.latest-blog__item-media a img {
    transform: scale(1.06);
}

.latest-blog__item-text.service-card {
    padding: 18px 18px 20px;
}

.service-card__date {
    font-size: 12px;
    color: #6b7280;
}

.service-card__readmore {
    margin-top: 8px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.service-card__readmore i {
    font-size: 12px;
    margin-inline-start: 8px;
}

@media (max-width: 991.98px) {
    .service-details__media img {
        height: 280px;
    }

    .service-details__title {
        font-size: 24px;
    }
}

.service-clients-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.service-client-item .client-link,
.service-client-item .client-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 12px;
    background: #f8fafc;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
}

.service-client-item .client-link:hover {
    background: #f1f5f9;
    transform: translateX(5px);
}

.client-logo {
    width: 40px;
    height: 40px;
    object-fit: contain;
    border-radius: 8px;
    background: white;
    padding: 4px;
    border: 1px solid #e2e8f0;
}

.client-name {
    font-size: 15px;
    font-weight: 500;
    color: #1e293b;
}

[dir="rtl"] .service-client-item .client-link:hover {
    transform: translateX(-5px);
}
</style>
