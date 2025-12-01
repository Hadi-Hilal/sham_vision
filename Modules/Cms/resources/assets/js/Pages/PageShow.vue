<template>
    <Head>
        <title>{{custom_page.title[locale]}} | {{seo.website_name}}</title>
    </Head>
    <app-layout>


    <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg page-banner"
                 :style="{ backgroundImage: `url('${banner}')` }">
        <div class="banner-overlay"></div>
        <div class="container">
            <div class="row align-items-center justify-content-center m-auto">
                <div class="col-12">
                    <div class="breadcrumb__content text-center">
                        <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                            <h1 class="breadcrumb__title color-white wow fadeIn animated" data-wow-delay=".1s">{{ custom_page.title[locale] }}</h1>
                        </div>
                        <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                            <nav>
                                <ul>
                                    <li><span><a href="/" class="color-white">{{ trans("Home") }}</a></span></li>
                                    <li class="active"><span class="color-white">{{ custom_page.title[locale] }}</span></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <div class="latest-about2__area mt-25 overflow-hidden">
            <div class="container">
                <div class="content">
                  <div v-html="custom_page.content[locale]"></div>
                </div>
            </div>
        </div>
     </app-layout>
</template>

<script setup>
import {computed, onMounted, nextTick, ref} from 'vue'
import {usePage, useForm, router, Head} from '@inertiajs/vue3'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const custom_page = computed(() => page.props.custom_page)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const banner = computed(() => page.props.banner)
</script>
<script>


import AppLayout from '@/Layouts/App.vue';

export default {
    components: {
        AppLayout
    }

};
</script>

<style scoped>

.main-menu ul li > a{
    color: #ffffff !important;
}
/* Page banner styling */
.page-banner {
    position: relative;
    height: 600px !important;
    min-height: 600px !important;
    padding: 0 !important;
    display: flex;
    align-items: center;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    background-position: center !important;
    background-attachment: fixed;
}

.breadcrumb__area {
    position: relative;
    min-height: 600px !important;
    height: 600px !important;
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
</style>
