<template>
    <Head>
        <title>{{ trans("Projects") }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans("Our Projects") }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans("Our Projects") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="gallery section-space overflow-hidden">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="our-gallery__title-wrapper text-center mb-40 mb-sm-35 mb-xs-30">
                            <h6 class="our-gallery__title-wrapper-subtitle">{{ trans('Case studies') }}</h6>
                            <h2 class="our-gallery__title-wrapper-title wow fadeIn animated">
                                {{ trans('Explore our Recent Projects') }}
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="sticky-text-row">
                    <div class="row mb-minus-30 last-none resources-hub__masonry">
                        <template v-if="projects.data && projects.data.length">
                            <div v-for="project in projects.data" :key="project.id"
                                 class="col-lg-4 col-md-6 col-sm-6 col-item">
                                <div class="project-item-wrapper">
                                    <Link :href="route('projects.show', project.slug)" class="gallery__item popup-image">
                                        <figure class="media">
                                            <img :src="project.image_link" :alt="translateField(project.title)">
                                        </figure>
                                        <div class="text">
                                            <h3 class="title">{{ translateField(project.title) }}</h3>
                                            <h6 class="sub-title">{{ getProjectSubtitle(project) }}</h6>
                                        </div>
                                        <div class="icon-wrapper">
                                            <i class="fa-regular fa-plus"></i>
                                        </div>
                                    </Link>
                                </div>
                            </div>
                        </template>
                        <template v-else>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <h3 class="text-muted">{{ trans("No projects found") }}</h3>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div v-if="projects.last_page > 1" class="bottom-button d-flex justify-content-center flex-wrap gap-2 mt-30">
                    <Link
                        v-if="projects.links && projects.links[0] && projects.links[0].url"
                        :href="projects.links[0].url"
                        class="page-link"
                        :aria-label="trans('First Page')"
                    >
                        <i :class="locale === 'ar' ? 'fa-solid fa-angles-right' : 'fa-solid fa-angles-left'"></i>
                    </Link>
                    <template v-for="(link, index) in projects.links" :key="index">
                        <Link
                            v-if="link.url && index > 0 && index < projects.links.length - 1 && parseInt(link.label) <= 3"
                            :href="link.url"
                            :class="['page-link', link.active ? 'active' : '']"
                            :aria-label="trans('Page') + ' ' + link.label"
                        >
                            {{ link.label }}
                        </Link>
                    </template>
                    <Link
                        v-if="projects.links && projects.links[projects.links.length - 1] && projects.links[projects.links.length - 1].url"
                        :href="projects.links[projects.links.length - 1].url"
                        class="page-link"
                        :aria-label="trans('Last Page')"
                    >
                        <i :class="locale === 'ar' ? 'fa-solid fa-angles-left' : 'fa-solid fa-angles-right'"></i>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Partners area start -->
           <PartnersBrand />
        <!-- Partners area end -->
    </app-layout>
</template>

<script setup>
import {computed, onMounted, nextTick} from 'vue'
import {usePage, Link, Head} from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'
import PartnersBrand from '@/Components/PartnersBrand.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const locale = computed(() => page.props.locale || 'en')
const projects = computed(() => page.props.projects)
const clients = computed(() => page.props.clients || [])

const translateField = (value) => {
    if (!value) {
        return ''
    }
    if (typeof value === 'string') {
        return value
    }
    const loc = locale.value
    if (typeof value === 'object' && value !== null) {
        if (value[loc]) {
            return value[loc]
        }
    }
    return ''
}

const getProjectSubtitle = (project) => {
    if (project?.service?.title) {
        return translateField(project.service.title)
    }
    return ''
}

onMounted(() => {
    nextTick(() => {
        // Initialize Brand Swiper (Partners)
        if (window.Swiper) {
            const brandEl = document.querySelector('.brand__active')
            if (brandEl && !brandEl.swiper) {
                new window.Swiper('.brand__active', {
                    slidesPerView: 5,
                    spaceBetween: 30,
                    loop: clients.value.length > 5,
                    autoplay: {
                        delay: 2000,
                        disableOnInteraction: false,
                    },
                    breakpoints: {
                        1200: {
                            slidesPerView: 5,
                        },
                        992: {
                            slidesPerView: 4,
                        },
                        768: {
                            slidesPerView: 3,
                        },
                        576: {
                            slidesPerView: 2,
                        },
                        0: {
                            slidesPerView: 1,
                        },
                    },
                })
            }
        }
    })
})
</script>

<script>
export default {
    components: {
        AppLayout , PartnersBrand
    }
}
</script>

<style scoped>
.bottom-button {
    gap: 0.5rem;
}

.page-link {
    padding: 8px 12px;
    min-width: 40px;
    text-align: center;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.page-link:hover {
    background-color: #f5f5f5;
    border-color: var(--rr-theme-primary);
    color: var(--rr-theme-primary);
}

.page-link.active {
    background-color: var(--rr-theme-primary);
    color: white;
    border-color: var(--rr-theme-primary);
    font-weight: 600;
}

.client-logo-img {
    max-height: 100px;
    width: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.brand__item:hover .client-logo-img {
    transform: scale(1.1);
}
</style>
