<template>
    <Head>
        <title>{{trans('About Us')}} | {{seo.website_name}}</title>
    </Head>
    <app-layout>


        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="container">
                <div class="row align-items-center justify-content-center m-auto">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans('About Us') }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans('About Us') }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--latest about start-->
        <section class="latest-about2__area section-space overflow-hidden">
            <div class="container p-relative z-index-1">
                <div class="latest-about2__all-shape">
                    <div class="latest-about2__all-shape-bg-shape">
                        <img class="upDown-bottom" :src="asset_path + 'images/about-us/about2-bg-shape.svg'"
                             alt="img not found">
                    </div>
                    <div class="latest-about2__all-shape-circle-shape">
                        <img class="zooming" :src="asset_path + 'images/about-us/logo-thump.svg'"
                             alt="img not found">
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="latest-about2__content">
                            <h6 class="latest-about2__content-subtitle wow fadeInLeft animated" data-wow-delay=".2s">{{ trans('About Us') }}</h6>
                            <h2 class="latest-about2__content-titlewow fadeInRight animated" data-wow-delay=".4s">
                                {{ trans('More than 12 years of experience in the field') }}</h2>
                            <div class="latest-about2__content-description">
                                <p>
                                    {{
                                        trans('Sham Vision is one of the leading companies in Syria, with more than 10 years of experience in providing comprehensive and innovative solutions that meet the needs of the advertising and publicity sector. The company has branches in Damascus, Aleppo, and the Idlib region, providing all printing and advertising supplies, including raw materials, inks, and the latest specialized machinery. Thanks to its exclusive agencies from leading Chinese companies, the company guarantees high-quality products at competitive prices. The organization continuously strives to enhance its leadership by expanding its network and focusing on innovation and quality in its services')
                                    }}</p>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-6 mt-3">
                        <div class="latest-about2__media">
                            <div class="latest-about2__media-img1 mt-10">
                                <img :src="storage_path  + settings.about_us_img1" class="img-fluid wow fadeInLeft animated" data-wow-delay=".2s"
                                     alt="img not found">
                            </div>
                        </div>
                    </div>
                    <div class=" col-lg-6 mt-3">
                        <div v-if="settings.about_us_video">
                            <div class="container w-100 text-center">
                                <div v-html="settings.about_us_video"></div>
                            </div>
                        </div>
                        <div v-else>
                              <div class="latest-about2__media">
                            <div class="latest-about2__media-img1 mt-10">
                                <img :src="storage_path  + settings.about_us_img2" class="img-fluid"
                                     alt="img not found">
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class=" col-lg-6">
                        <div class="latest-about2__content-text">
                            <div class="latest-about2__content-description mb-5">
                            </div>
                            <span>{{ trans("How do we work?") }}</span>
                            <ul>
                                <li><i class="fa-solid fa-check"></i>{{ trans('Support and follow-up') }}</li>
                                <li><i class="fa-solid fa-check"></i>{{ trans('Comprehensive and fast service') }}</li>
                                <li><i class="fa-solid fa-check"></i>{{ trans('Providing integrated products') }}</li>
                                <li><i class="fa-solid fa-check"></i>{{ trans('Analyzing customer needs') }}</li>
                            </ul>

                        </div>
                        <div class="latest-about2__content-btn">
                            <a
                                :href="asset_path + 'files/catalog.pdf'"
                                class="rr-btn"
                                download
                            >
                                <i class="fa fa-file-pdf"></i>
                                {{ trans('Our Catalog') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--latest about end-->

        <!-- values section start -->
        <section class="overflow-hidden">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-10 col-lg-11">
                        <div class="text-center mb-40">
                            <h2 class="latest-about2__content-title wow fadeIn animated" data-wow-delay=".2s">
                                {{ trans('Our Values') }}
                            </h2>
                        </div>
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="fs-2 text-danger flex-shrink-0">
                                        <i class="fa-solid fa-award"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1">{{ trans('Quality') }}</h4>
                                        <p class="mb-0">
                                            {{
                                                trans('Commitment to providing the best products and services with high standards that meet our clients expectations')
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="fs-2 text-danger flex-shrink-0">
                                        <i class="fa-solid fa-lightbulb"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1">{{ trans('Innovation') }}</h4>
                                        <p class="mb-0">
                                            {{
                                                trans('Developing creative solutions and keeping pace with the latest technologies in the advertising and printing field')
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="fs-2 text-danger flex-shrink-0">
                                        <i class="fa-solid fa-handshake-angle"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1">{{ trans('Transparency') }}</h4>
                                        <p class="mb-0">
                                            {{
                                                trans('Building strong relationships with our clients based on trust and credibility')
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="fs-2 text-danger flex-shrink-0">
                                        <i class="fa-solid fa-list-check"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1">{{ trans('Commitment') }}</h4>
                                        <p class="mb-0">
                                            {{
                                                trans('Constantly striving to achieve customer satisfaction and support their success through our integrated services')
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!--                            <div class="col-md-6">-->
                            <!--                                <div class="d-flex align-items-start gap-3">-->
                            <!--                                    <div class="fs-2 text-danger flex-shrink-0">-->
                            <!--                                        <i class="fa-solid fa-people-group"></i>-->
                            <!--                                    </div>-->
                            <!--                                    <div>-->
                            <!--                                        <h4 class="mb-1">{{ trans('Sustainable Partnership') }}</h4>-->
                            <!--                                        <p class="mb-0">-->
                            <!--                                            {{ trans('Sustainable Partnership description') }}-->
                            <!--                                        </p>-->
                            <!--                                    </div>-->
                            <!--                                </div>-->
                            <!--                            </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- values section end -->

        <!-- vision & mission section start -->
        <section class="section-space overflow-hidden">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="p-4 h-100 bg-white shadow-sm rounded-3">
                            <h2 class="latest-about2__content-title mb-3 text-danger">
                                {{ trans('Our Vision') }}
                            </h2>
                            <p class="fs-5 mb-0">
                                {{
                                    trans('To be the leading company in the advertising and printing sector in Syria and the Middle East')
                                }}
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="p-4 h-100 text-white rounded-3" style="background-color:#cc3333;">
                            <h2 class="latest-about2__content-title mb-3 text-white">
                                {{ trans('Our Mission') }}
                            </h2>
                            <p class="fs-5 mb-0 text-white">
                                {{
                                    trans('We aim to provide creative and comprehensive advertising and printing solutions, working to enhance our clients\' success by meeting their needs with a focus on continuous innovation and fruitful partnerships')
                                }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- vision & mission section end -->


        <!--        &lt;!&ndash; goals section start &ndash;&gt;-->
        <!--        <section class="section-space overflow-hidden">-->
        <!--            <div class="container">-->
        <!--                <div class="row justify-content-center">-->
        <!--                    <div class="col-xl-8 col-lg-9">-->
        <!--                        <div class="text-center mb-40">-->
        <!--                            <h2 class="latest-about2__content-title">-->
        <!--                                {{ trans('Our Goals') }}-->
        <!--                            </h2>-->
        <!--                        </div>-->
        <!--                        <ul class="list-unstyled fs-5">-->
        <!--                            <li class="d-flex mb-3">-->
        <!--                                <span class="text-danger ms-2">•</span>-->
        <!--                                <span>{{ trans('To become the first choice for clients in the advertising and printing sector across Syria') }}</span>-->
        <!--                            </li>-->
        <!--                            <li class="d-flex mb-3">-->
        <!--                                <span class="text-danger ms-2">•</span>-->
        <!--                                <span>{{ trans('Expanding the scope of our services to cover all Syrian governorates comprehensively') }}</span>-->
        <!--                            </li>-->
        <!--                            <li class="d-flex mb-3">-->
        <!--                                <span class="text-danger ms-2">•</span>-->
        <!--                                <span>{{ trans('Providing the latest advertising machines and supplies with international quality and competitive prices') }}</span>-->
        <!--                            </li>-->
        <!--                            <li class="d-flex mb-3">-->
        <!--                                <span class="text-danger ms-2">•</span>-->
        <!--                                <span>{{ trans('Building long-term relationships with clients by offering distinguished services and continuous support') }}</span>-->
        <!--                            </li>-->
        <!--                            <li class="d-flex mb-3">-->
        <!--                                <span class="text-danger ms-2">•</span>-->
        <!--                                <span>{{ trans('Contributing to the development of the advertising sector in Syria by providing integrated and innovative solutions') }}</span>-->
        <!--                            </li>-->
        <!--                        </ul>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </section>-->
        <!--        &lt;!&ndash; goals section end &ndash;&gt;-->

        <PartnersBrand/>
    </app-layout>
</template>

<script setup>
import {computed} from 'vue'
import {Link, usePage, Head} from '@inertiajs/vue3'
import PartnersBrand from '@/Components/PartnersBrand.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const settings = computed(() => page.props.settings)
const storage_path = computed(() => page.props.storage_path)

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

.page-banner {
    position: relative;
    height: 400px !important;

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
    height: 400px !important;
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
</style>
