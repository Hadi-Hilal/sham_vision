<template>
    <Head>
        <title>{{ service.title }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">

                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">{{
                                        service.title
                                    }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li><span><Link :href="route('services.index')">{{
                                                trans("Our Services")
                                            }}</Link></span>
                                        </li>
                                        <li class="active"><span>{{ service.title }}</span></li>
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
                        <div class="blog__details-content">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="blog__details-thumb mb-30">
                                        <img :src="service.image_link" :alt="service.title || service.title"
                                             class="img-fluid">
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <ul class="blog__details-meta mb-25">
                                        <li>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17"
                                                 viewBox="0 0 16 17"
                                                 fill="none">
                                                <path
                                                    d="M13 2.50012H2.5C1.67157 2.50012 1 3.17169 1 4.00012V14.5001C1 15.3285 1.67157 16.0001 2.5 16.0001H13C13.8284 16.0001 14.5 15.3285 14.5 14.5001V4.00012C14.5 3.17169 13.8284 2.50012 13 2.50012Z"
                                                    stroke="#4A5764" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round"/>
                                                <path d="M10.752 1V4" stroke="#4A5764" stroke-width="1.5"
                                                      stroke-linecap="round"
                                                      stroke-linejoin="round"/>
                                                <path d="M4.75 1V4" stroke="#4A5764" stroke-width="1.5"
                                                      stroke-linecap="round"
                                                      stroke-linejoin="round"/>
                                                <path d="M1 6.99988H14.5" stroke="#4A5764" stroke-width="1.5"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            {{ service.created_at_formatted }}
                                        </li>
                                        <li v-if="service.category">
                                            <a href="#">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                     viewBox="0 0 24 24"
                                                     fill="none">
                                                    <path
                                                        d="M20.59 13.41L12.17 5c-.37-.37-.88-.59-1.41-.59H4c-1.1 0-2 .9-2 2v6.76c0 .53.21 1.04.59 1.41l8.42 8.42c.78.78 2.05.78 2.83 0l6.75-6.75c.78-.78.78-2.05 0-2.83zM6.5 9.5c-.83 0-1.5-.67-1.5-1.5S5.67 6.5 6.5 6.5 8 7.17 8 8s-.67 1.5-1.5 1.5z"
                                                        stroke="#4A5764" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                </svg>
                                                {{ service.category.name }}
                                            </a>
                                        </li>
                                    </ul>
                                           <div class="blog__details-content-text">
                                <div v-html="service.content || service.content"></div>
                            </div>
                                </div>
                            </div>

                            <div class="blog__details-bottom d-flex flex-column flex-md-row justify-content-md-between">
                                <div
                                    class="blog__details-bottom-tags_wapper d-flex align-items-center mb-sm-30 mb-xs-30">
                                    <span>{{ trans("Keywords") }}:</span>
                                    <div class="blog__details-bottom-tags">
                                        <template v-if="service.keywords">
                                            <template v-for="(keyword, index) in getKeywords(service.keywords)"
                                                      :key="index">
                                                <Link :href="route('services.index', { search: keyword.trim() })">
                                                    {{ keyword.trim() }}
                                                </Link>
                                            </template>
                                        </template>
                                    </div>
                                </div>

                                <div class="share-social-media_wrapper">
                                    <span>{{ trans("Share") }}:</span>
                                    <div class="share-social-media">
                                        <a :href="getShareUrl('twitter')" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="13"
                                                 viewBox="0 0 17 13" fill="none">
                                                <path
                                                    d="M16.8235 0.00728525C16.0912 0.496661 15.2804 0.870955 14.4224 1.11575C13.9618 0.614052 13.3497 0.25846 12.6689 0.0970684C11.9881 -0.064323 11.2714 -0.023726 10.6157 0.213369C9.96004 0.450463 9.39704 0.872616 9.00287 1.42273C8.60869 1.97285 8.40236 2.62438 8.41177 3.28922V4.01371C7.0679 4.04672 5.73627 3.76435 4.53548 3.19174C3.33469 2.61913 2.30201 1.77405 1.52941 0.731774C1.52941 0.731774 -1.52941 7.25217 5.35294 10.1501C3.77805 11.1629 1.90194 11.6708 0 11.5991C6.88235 15.2216 15.2941 11.5991 15.2941 3.26749C15.2934 3.06568 15.2729 2.86438 15.2329 2.66616C16.0134 1.93696 16.5642 1.01629 16.8235 0.00728525Z"
                                                    fill="white"/>
                                            </svg>
                                        </a>
                                        <a :href="getShareUrl('facebook')" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="17"
                                                 viewBox="0 0 10 17" fill="none">
                                                <path
                                                    d="M9.35 0H6.8C5.67283 0 4.59183 0.447767 3.7948 1.2448C2.99777 2.04183 2.55 3.12283 2.55 4.25V6.8H0V10.2H2.55V17H5.95V10.2H8.5L9.35 6.8H5.95V4.25C5.95 4.02457 6.03955 3.80837 6.19896 3.64896C6.35837 3.48955 6.57457 3.4 6.8 3.4H9.35V0Z"
                                                    fill="white"/>
                                            </svg>
                                        </a>
                                        <a :href="getShareUrl('linkedin')" target="_blank">
                                            <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M11.0513 4.73682C12.3075 4.73682 13.5124 5.23587 14.4007 6.1242C15.289 7.01252 15.7881 8.21735 15.7881 9.47363V14.9999H12.6302V9.47363C12.6302 9.05487 12.4638 8.65326 12.1677 8.35715C11.8716 8.06104 11.47 7.89469 11.0513 7.89469C10.6325 7.89469 10.2309 8.06104 9.93479 8.35715C9.63868 8.65326 9.47233 9.05487 9.47233 9.47363V14.9999H6.31445V9.47363C6.31445 8.21735 6.81351 7.01252 7.70183 6.1242C8.59016 5.23587 9.79498 4.73682 11.0513 4.73682Z"
                                                    fill="white"/>
                                                <path d="M3.15787 5.52612H0V14.9997H3.15787V5.52612Z" fill="white"/>
                                                <path
                                                    d="M1.57894 3.15787C2.45096 3.15787 3.15787 2.45096 3.15787 1.57894C3.15787 0.706914 2.45096 0 1.57894 0C0.706914 0 0 0.706914 0 1.57894C0 2.45096 0.706914 3.15787 1.57894 3.15787Z"
                                                    fill="white"/>
                                            </svg>
                                        </a>
                                        <a :href="getShareUrl('pinterest')" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                 viewBox="0 0 18 18" fill="none">
                                                <path
                                                    d="M9.00757 0C4.03279 0 0 4.02609 0 8.99262C0 12.8043 2.37242 16.0608 5.7231 17.3707C5.64105 16.6605 5.57519 15.5647 5.75232 14.7878C5.91537 14.0843 6.80489 10.317 6.80489 10.317C6.80489 10.317 6.53832 9.77695 6.53832 8.98488C6.53832 7.73402 7.2648 6.80168 8.16911 6.80168C8.93996 6.80168 9.31112 7.3793 9.31112 8.06766C9.31112 8.83723 8.82199 9.99211 8.56211 11.0654C8.3473 11.9609 9.01426 12.6935 9.89639 12.6935C11.498 12.6935 12.7287 11.006 12.7287 8.57812C12.7287 6.4241 11.1796 4.92188 8.96285 4.92188C6.39816 4.92188 4.89273 6.83895 4.89273 8.82246C4.89273 9.59203 5.18959 10.4214 5.5597 10.8731C5.63471 10.961 5.64245 11.0426 5.61992 11.1312C5.55301 11.4124 5.39771 12.0266 5.36743 12.1528C5.33045 12.3156 5.23361 12.3521 5.06317 12.2713C3.9363 11.7457 3.23165 10.1099 3.23165 8.7852C3.23165 5.9502 5.29242 3.34547 9.1847 3.34547C12.3061 3.34547 14.737 5.56629 14.737 8.54156C14.737 11.5168 12.7801 14.1374 10.0665 14.1374C9.15442 14.1374 8.29412 13.6635 8.00571 13.101C8.00571 13.101 7.55356 14.8177 7.44228 15.2399C7.24261 16.0242 6.69326 17.0016 6.3228 17.601C7.16866 17.859 8.05889 18 8.99278 18C13.9676 18 18.0004 13.9739 18.0004 9.00738C18.0148 4.02609 13.9824 0 9.00757 0Z"
                                                    fill="white"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div v-if="previousService || nextService"
                                 class="next-prev-post position-relative d-flex justify-content-between mt-60 mb-80">
                                <div class="line-border"></div>
                                <div v-if="previousService" class="prev-post post-wrap">
                                    <Link :href="getServiceUrl(previousService)" class="btn">
                                        {{ trans("PREV SERVICE") }}
                                    </Link>
                                    <Link :href="getServiceUrl(previousService)" class="post-title d-block">
                                        {{ previousService.title || previousService.title }}
                                    </Link>
                                </div>
                                <div v-if="nextService" class="next-post post-wrap">
                                    <Link :href="getServiceUrl(nextService)" class="btn">{{
                                            trans("NEXT SERVICE")
                                        }}
                                    </Link>
                                    <Link :href="getServiceUrl(nextService)" class="post-title d-block">
                                        {{ nextService.title || nextService.title }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="sidebar">
                            <div class="sidebar__widget">
                                <h5 class="sidebar__widget-title">{{ trans("Search Here") }}</h5>
                                <div class="sidebar__widget-search">
                                    <form @submit.prevent="handleSearch">
                                        <div class="search__bar">
                                            <button type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                     viewBox="0 0 16 16" fill="none">
                                                    <path
                                                        d="M7.22221 13.4444C10.6586 13.4444 13.4444 10.6586 13.4444 7.22221C13.4444 3.78578 10.6586 1 7.22221 1C3.78578 1 1 3.78578 1 7.22221C1 10.6586 3.78578 13.4444 7.22221 13.4444Z"
                                                        stroke="#525257" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"/>
                                                    <path d="M15.0005 15L11.6172 11.6167" stroke="#525257"
                                                          stroke-width="1.5" stroke-linecap="round"
                                                          stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                            <input type="text" v-model="searchQuery" :placeholder="trans('Search')">
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="sidebar__widget">
                                <h5 class="sidebar__widget-title sidebar__widget-title__have-bar">{{
                                        trans("Categories")
                                    }}</h5>
                                <div class="sidebar__widget-category">
                                    <Link v-for="category in categories" :key="category.id"
                                          :href="route('services.index', { category: category.slug })">
                                        <span><svg xmlns="http://www.w3.org/2000/svg" width="5" height="5"
                                                   viewBox="0 0 5 5"
                                                   fill="none"></svg> {{ category.name || category.name }}</span>
                                        <span>({{ category.services_count }})</span>
                                    </Link>
                                </div>
                            </div>


<!--                            <div v-if="service.keywords" class="sidebar__widget">-->
<!--                                <h5 class="sidebar__widget-title">{{ trans("Keywords") }}</h5>-->
<!--                                <div class="sidebar__widget-tags">-->
<!--                                    <div class="tags">-->
<!--                                        <Link v-for="(keyword, index) in getKeywords(service.keywords)" :key="index"-->
<!--                                              :href="route('services.index', { search: keyword.trim() })">{{-->
<!--                                                keyword.trim()-->
<!--                                            }}-->
<!--                                        </Link>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                        </div>
                    </div>

                    <div class="col-12">
                        <div v-if="relatedServices && relatedServices.length > 0" class="related-blogs mt-20 mt-xs-10">
                            <h4 class="mb-30">{{ trans("Related Services") }}:</h4>
                            <div class="row">
                                <div v-for="relatedService in relatedServices" :key="relatedService.id"
                                     class="col-md-4 mb-30">
                                    <div class="latest-blog__item-slide">
                                        <div class="latest-blog__item-media">
                                            <Link :href="getServiceUrl(relatedService)">
                                                <img :src="relatedService.image_link"
                                                     :alt="relatedService.title || relatedService.title"
                                                     class="img-fluid">
                                            </Link>
                                        </div>
                                        <div class="latest-blog__item-text">
                                            <div class="latest-blog__item-text-bottom">
                                                <Link :href="getServiceUrl(relatedService)">
                                                    <h4>{{ relatedService.title || relatedService.title }}</h4>
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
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

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const service = computed(() => page.props.service)
const relatedServices = computed(() => page.props.relatedServices || [])
const categories = computed(() => page.props.categories || [])
const previousService = computed(() => page.props.previousService)
const nextService = computed(() => page.props.nextService)

const searchQuery = ref('')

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

const getKeywords = (keywords) => {
    if (!keywords) return []

    // Handle JSON string (could be array format like [{"value":"keyword1"},{"value":"keyword2"}] or translatable object)
    if (typeof keywords === 'string') {
        try {
            // Try to parse as JSON first
            const parsed = JSON.parse(keywords)

            // If it's an array of objects with value property
            if (Array.isArray(parsed)) {
                return parsed.map(item => {
                    if (typeof item === 'object' && item.value) {
                        return item.value
                    }
                    return String(item)
                }).filter(k => k && k.trim()).slice(0, 10)
            }

            // If it's a translatable object with locale keys
            if (typeof parsed === 'object' && !Array.isArray(parsed)) {
                const keywordStr = parsed[locale.value] || parsed['en'] || ''
                if (keywordStr) {
                    // Try parsing the value as JSON array first
                    try {
                        const valueParsed = JSON.parse(keywordStr)
                        if (Array.isArray(valueParsed)) {
                            return valueParsed.map(item => {
                                if (typeof item === 'object' && item.value) {
                                    return item.value
                                }
                                return String(item)
                            }).filter(k => k && k.trim()).slice(0, 10)
                        }
                    } catch (e) {
                        // Not JSON, treat as comma-separated string
                        return keywordStr.split(',').map(k => k.trim()).filter(k => k).slice(0, 10)
                    }
                }
            }
        } catch (e) {
            // Not JSON, treat as comma-separated string
            return keywords.split(',').map(k => k.trim()).filter(k => k).slice(0, 10)
        }
    }

    // Handle object with locale keys (translatable format from Laravel)
    if (typeof keywords === 'object' && !Array.isArray(keywords)) {
        // Get the keyword string for current locale
        const keywordStr = keywords[locale.value] || keywords['en'] || ''

        if (keywordStr) {
            // If it's a string, try to parse as JSON array first
            if (typeof keywordStr === 'string') {
                try {
                    const parsed = JSON.parse(keywordStr)
                    if (Array.isArray(parsed)) {
                        return parsed.map(item => {
                            if (typeof item === 'object' && item.value) {
                                return item.value
                            }
                            return String(item)
                        }).filter(k => k && k.trim()).slice(0, 10)
                    }
                } catch (e) {
                    // Not JSON, treat as comma-separated string
                    return keywordStr.split(',').map(k => k.trim()).filter(k => k).slice(0, 10)
                }
            }
            // If it's already an array
            if (Array.isArray(keywordStr)) {
                return keywordStr.map(item => {
                    if (typeof item === 'object' && item.value) {
                        return item.value
                    }
                    return String(item)
                }).filter(k => k && k.trim()).slice(0, 10)
            }
        }
    }

    // Handle array directly
    if (Array.isArray(keywords)) {
        return keywords.map(item => {
            if (typeof item === 'object' && item.value) {
                return item.value
            }
            return String(item)
        }).filter(k => k && k.trim()).slice(0, 10)
    }

    return []
}

const getShareUrl = (platform) => {
    const url = encodeURIComponent(window.location.href)
    const title = encodeURIComponent(service.value.title || '')
    const text = encodeURIComponent(service.value.description || service.value.title || '')

    switch (platform) {
        case 'twitter':
            return `https://twitter.com/intent/tweet?url=${url}&text=${title}`
        case 'facebook':
            return `https://www.facebook.com/sharer/sharer.php?u=${url}`
        case 'linkedin':
            return `https://www.linkedin.com/shareArticle?mini=true&url=${url}&title=${title}`
        case 'pinterest':
            return `https://pinterest.com/pin/create/button/?url=${url}&description=${title}`
        default:
            return '#'
    }
}

const handleSearch = () => {
    if (searchQuery.value) {
        router.get(route('services.index'), {search: searchQuery.value})
    }
}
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
</style>
