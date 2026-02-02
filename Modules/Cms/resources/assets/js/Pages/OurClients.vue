<template>
    <Head>
        <title>{{ trans('Our Clients') }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <!-- Banner / breadcrumb -->
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="container">
                <div class="row align-items-center justify-content-center m-auto">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans('Our Clients') }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li>
                                            <span>
                                                <Link :href="route('home')">
                                                    {{ trans('Home') }}
                                                </Link>
                                            </span>
                                        </li>
                                        <li class="active">
                                            <span>{{ trans('Our Clients') }}</span>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Intro section -->
<!--        <section class="clients-intro section-space overflow-hidden">-->
<!--            <div class="container">-->
<!--                <div class="row justify-content-center text-center">-->
<!--                    <div class="col-xl-8 col-lg-9">-->
<!--                        <h2 class="clients-intro__title wow fadeInUp animated" data-wow-delay=".1s">-->
<!--                            {{ trans('We grow by growing our clients') }}-->
<!--                        </h2>-->
<!--                        <p class="clients-intro__text wow fadeInUp animated" data-wow-delay=".2s">-->
<!--                            {{-->
<!--                                trans(-->
<!--                                    'Our clients are at the heart of everything we do. From retail brands and factories to advertising agencies and printing houses, we proudly support partners who trust Sham Vision to bring their ideas to life with precise execution, high-quality materials, and long‑term support.'-->
<!--                                )-->
<!--                            }}-->
<!--                        </p>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </section>-->


        <!-- Clients grid -->
        <section
            v-if="clients && clients.length"
            class="clients-grid overflow-hidden section-space"
        >
            <div class="container">
                <div class="row mb-30">
                    <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <h3 class="clients-grid__headline mb-0">
                            {{ trans('A glimpse of the partners who trust us') }}
                        </h3>
                        <span class="clients-grid__tag">
                            {{ trans('More than 1500+ active clients across Syria') }}
                        </span>
                    </div>
                </div>

                <div v-if="clientCategories.length" class="row mb-40">
                    <div class="col-12">
                        <ul class="nav nav-pills clients-tabs flex-wrap gap-2">
                            <li class="nav-item">
                                <button
                                    type="button"
                                    class="nav-link"
                                    :class="{ active: !activeCategoryId }"
                                    @click="setActiveCategory(null)"
                                >
                                    {{ trans('All') }}
                                </button>
                            </li>
                            <li
                                v-for="category in clientCategories"
                                :key="category.id"
                                class="nav-item"
                            >
                                <button
                                    type="button"
                                    class="nav-link"
                                    :class="{ active: isActiveCategory(category.id) }"
                                    @click="setActiveCategory(category.id)"
                                >
                                    {{ translatedCategoryName(category) }}
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="row g-4">
                    <div
                        v-for="(client, index) in filteredClients"
                        :key="client.id || index"
                        class="col-6 col-sm-4 col-md-3 "
                    >
                        <div
                            class="client-card service-card-data wow fadeInUp animated"
                            :data-wow-delay="0.1 + index * 0.05 + 's'"
                        >
                            <div class="service-card-inner">
                                <div class="service-card-front">
                                    <div
                                        v-if="client.image"
                                        class="client-card__logo-wrapper"
                                    >
                                        <img
                                            :src="storagePath + client.image"
                                            :alt="translatedClientName(client)"
                                            class="client-card__logo"
                                            loading="lazy"
                                        >
                                    </div>
                                </div>
                                <div class="service-card-back">
                                    <div class="client-card__back-content text-center">
                                        <h4 class="client-card__name text-white mb-2">
                                            {{ translatedClientName(client) }}
                                               <span
                                            v-if="client.link"
                                            class="client-card__meta single mt-1"
                                        >
                                            <a
                                                :href="client.link"
                                                target="_blank"
                                                rel="noopener"
                                            >
                                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>

                                            </a>
                                        </span>
                                        </h4>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="latest-cta2__area section-space bg-cover p-relative overflow-hidden banner-home-bg page-banner"
             :data-background="asset_path + 'images/about-us/about_banner.jpg'"
             style="background-image: url('/images/about-us/about_banner.jpg'); height: 250px" >
             <div class="banner-overlay"></div>
        <div class="container overflow-hidden position-relative z-index-1">
            <div class="row">
                <div class="col-xl-12">
                    <div class="latest-cta2__content text-center">
                        <h2 class="latest-cta2__content-title">{{trans('Become our next success story')}}💪🏻</h2>
                        <Link  :href="route('contact-us')" class="rr-btn">{{trans('Contact Us')}}</Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </app-layout>
</template>

<script setup>
import {computed, ref} from 'vue'
import {Head, Link, usePage} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const seo = computed(() => page.props.seo || {})
const locale = computed(() => page.props.locale)
const clients = computed(() => page.props.clients || [])
const clientCategories = computed(() => page.props.client_categories || [])
const storagePath = computed(() => page.props.storage_path || '')

const asset_path = computed(() => page.props.asset_path || [])

const activeCategoryId = ref(null)

const setActiveCategory = (categoryId) => {
    activeCategoryId.value = categoryId
}

const isActiveCategory = (categoryId) => String(activeCategoryId.value) === String(categoryId)

const filteredClients = computed(() => {
    if (!activeCategoryId.value) {
        return clients.value
    }

    return clients.value.filter((client) => String(client.client_category_id) === String(activeCategoryId.value))
})

const translatedClientName = (client) => {
    const value = client?.name

    if (!value) {
        return ''
    }

    if (typeof value === 'string') {
        return value
    }

    // Spatie translatable: JSON stored as object
    const loc = locale.value
    if (typeof value === 'object' && value !== null) {
        if (value[loc]) {
            return value[loc]
        }
    }

    return ''
}

const translatedCategoryName = (category) => {
    const value = category?.name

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
</script>

<script>
import AppLayout from '@/Layouts/App.vue'

export default {
    components: {
        AppLayout,
    },
}
</script>

<style scoped>

/* Reduce breadcrumb height */
.breadcrumb__area.breadcrumb-space {
    padding: 80px 0 60px !important;
}

@media (max-width: 575px), only screen and (min-width: 576px) and (max-width: 767px) {
    .breadcrumb__area.breadcrumb-space {
        padding: 100px 0 50px !important;
    }
}

@media (max-width: 575px) {
    .breadcrumb__area.breadcrumb-space {
        padding: 100px 0 50px !important;
    }
}

.banner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: 1;
    pointer-events: none;
}
.clients-intro__title {

    font-weight: 700;
    margin-bottom: 16px;
}

.clients-intro__text {
    line-height: 1.7;
    max-width: 850px;
    margin: 0 auto;
}

.clients-grid {
    position: relative;
}

.clients-grid__headline {
    font-weight: 600;
}

.clients-grid__tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(204, 51, 51, 0.08);
    color: #cc3333;
    font-weight: 600;
    font-size: 1.3rem;
}

.clients-tabs .nav-link {
    border-radius: 999px;
    padding: 8px 18px;
    color: #0f0f0f;
    background-color: rgba(15, 15, 15, 0.06);
}

.clients-tabs .nav-link.active {
    color: #ffffff;
    background-color: #0f0f0f;
}

.client-card {
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.client-card::before {
    content: '';
    position: absolute;
    inset: -40%;
    background: radial-gradient(circle at top, rgba(255, 255, 255, 0.12), transparent 55%);
    opacity: 0;
    transition: opacity 0.35s ease;
    pointer-events: none;
}

.client-card:hover::before {
    opacity: 1;
}

.client-card__badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.08);

    color: #ffd199;
    margin-bottom: 12px;
}

.client-card__badge i {
    color: #ffb347;
}

.client-card__logo-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    background: #ffffff;
    padding: 8px;
}

.client-card__logo-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    max-width: 140px;
    max-height: 80px;
}

.client-card__logo {

    max-width: 100%;
    object-fit: contain;
    transition: transform 0.2s ease, filter 0.2s ease, opacity 0.2s ease;
    opacity: 0.95;
}

.client-card:hover .client-card__logo {
    transform: translateY(-2px);
    filter: grayscale(0%);
    opacity: 1;
}

.client-card__name {

    font-weight: 700;
    margin-bottom: 4px;
}


.client-card__meta {
    font-size: 1.5rem;

}

.client-card__meta.single a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
}

.client-card__meta.single a:hover {
    text-decoration: underline;
}

.client-card__meta i {
    margin-right: 5px;
    color: #ffb347;
}
.service-card-inner{
    width: 100%;
    height: 200px;
}

</style>


