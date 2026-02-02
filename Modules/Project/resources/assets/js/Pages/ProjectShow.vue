<template>
    <Head>
        <title>{{ project.title }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated d-none d-md-block" data-wow-delay=".1s">
                                    {{ project.title }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li><span><Link :href="route('projects.index')">{{ trans("Our Projects") }}</Link></span></li>
                                        <li class="active"><span>{{ project.title }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="section-space portfolio-details__area">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8">
                        <div class="service-details-content">
                            <div v-if="project.slides_links && project.slides_links.length"
                                 class="service-details-content-thumb mb-25">
                                <div class="swiper project-slides-swiper">
                                    <div class="swiper-wrapper">
                                        <div v-for="(slide, index) in project.slides_links" :key="index"
                                             class="swiper-slide">
                                            <img :src="slide" :alt="project.title" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="project-slides-pagination"></div>
                                </div>
                            </div>

                            <h2 class="service-details-content-title mb-10">{{ project.title }}</h2>
                            <div class="service-details-content-description">
                                <div v-html="project.content"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="portfolio-details-righ-widget">
                            <h5 class="title">{{ trans('Portfolio Details') }}</h5>

                            <div v-if="project.service" class="bottom-bar mb-10">
                                <h6>{{ trans('Service Category') }}</h6>
                                <p>
                                    <Link :href="route('services.show', project.service.slug)">
                                        {{ project.service.title }}
                                    </Link>
                                </p>
                            </div>
                            <div v-if="project.delivery_date" class="bottom-bar mb-10">
                                <h6>{{ trans('Delivery Date') }}</h6>
                                <p>{{ project.delivery_date }}</p>
                            </div>
                            <div v-if="project.client" class="bottom-bar mb-10">
                                <h6>{{ trans('Client') }}</h6>
                                <div class="project-client">
                                    <Link v-if="project.client.link" :href="project.client.link" target="_blank" rel="noopener">
                                        <img v-if="project.client.image_link" :src="project.client.image_link"
                                             :alt="project.client.name">
                                        <span>{{ project.client.name }}</span>
                                    </Link>
                                    <div v-else>
                                        <img v-if="project.client.image_link" :src="project.client.image_link"
                                             :alt="project.client.name">
                                        <span>{{ project.client.name }}</span>
                                    </div>
                                </div>
                            </div>
                            <div v-if="project.location" class="bottom-bar mb-10">
                                <h6>{{ trans('Location') }}</h6>
                                <p>{{ project.location }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section v-if="relatedProjects.length" class="latest-blog__area pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="related-blogs mt-20 mt-xs-10">
                    <h4 class="mb-30">{{ trans('Related Projects') }}:</h4>
                    <div class="row">
                        <div v-for="item in relatedProjects" :key="item.id" class="col-md-4 mb-30">
                            <RelatedItem
                                :item="item"
                                route-name="projects.show"
                                :show-meta="true"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </app-layout>
</template>

<script setup>
import {computed, onMounted} from 'vue'
import {usePage, Link, Head} from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'
import RelatedItem from '@/Components/RelatedItem.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const project = computed(() => page.props.project)
const relatedProjects = computed(() => page.props.relatedProjects || [])
const locale = computed(() => page.props.locale || 'en')


onMounted(() => {
    if (typeof window !== 'undefined' && window.Swiper) {
        const slider = document.querySelector('.project-slides-swiper');
        if (slider && !slider.swiper) {
            // eslint-disable-next-line no-new
            new window.Swiper(slider, {
                slidesPerView: 1,
                loop: project.value?.slides_links?.length > 1,
                pagination: {
                    el: '.project-slides-pagination',
                    clickable: true,
                },
                autoplay: project.value?.slides_links?.length > 1 ? { delay: 5000 } : false,
            });
        }
    }
})
</script>

<style scoped>
.project-slides-swiper img {
    width: 100%;
    height: 360px;
    object-fit: cover;
}

.project-slides-pagination {
    text-align: center;
    margin-top: 12px;
}

.project-client {
    display: flex;
    align-items: center;
    gap: 10px;
}

.project-client img {
    width: 32px;
    height: 32px;
    object-fit: contain;
    border-radius: 50%;
    background: #f5f5f5;
}

</style>

<script>
export default {
    components: {
        AppLayout
    }
}
</script>
