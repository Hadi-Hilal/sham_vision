<template>
    <Head>
        <title>{{ trans("Blogs") }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="banner-home__middel-shape inner-top-shape"></div>
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">{{ trans("Blogs") }}</h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')" >{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans("Blogs") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- blog-news area start -->
        <section class="latest-blog__area mt-25 pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="row mb-minus-30">
                    <template v-if="blogs.data && blogs.data.length > 0">
                        <div v-for="blog in blogs.data" :key="blog.id" class="col-lg-4 col-md-6 mb-30">
                            <div class="swiper-slide latest-blog__item-slide">
                                <div class="latest-blog__item-slide-inner">
                                    <BlogCard :blog="blog" />
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h3 class="text-muted"> {{ trans("No blogs found") }} <i class="fa fa-xmark text-danger"></i></h3>
                            </div>
                        </div>
                    </template>
                </div>

                <div v-if="blogs.last_page > 1" class="bottom-button d-flex justify-content-center flex-wrap gap-2 mt-30">
                    <!-- First/Previous Page Button -->
                    <Link
                        v-if="blogs.links && blogs.links[0] && blogs.links[0].url"
                        :href="blogs.links[0].url"
                        class="page-link"
                        :aria-label="trans('First Page')"
                    >
                        <i :class="locale === 'ar' ? 'fa-solid fa-angles-right' : 'fa-solid fa-angles-left'"></i>
                    </Link>
                    <!-- Page Number Buttons -->
                    <template v-for="(link, index) in blogs.links" :key="index">
                        <Link
                            v-if="link.url && index > 0 && index < blogs.links.length - 1 && parseInt(link.label) <= 3"
                            :href="link.url"
                            :class="['page-link', link.active ? 'active' : '']"
                            :aria-label="trans('Page') + ' ' + link.label"
                        >
                            {{ link.label }}
                        </Link>
                    </template>
                    <!-- Last/Next Page Button -->
                    <Link
                        v-if="blogs.links && blogs.links[blogs.links.length - 1] && blogs.links[blogs.links.length - 1].url"
                        :href="blogs.links[blogs.links.length - 1].url"
                        class="page-link"
                        :aria-label="trans('Last Page')"
                    >
                        <i :class="locale === 'ar' ? 'fa-solid fa-angles-left' : 'fa-solid fa-angles-right'"></i>
                    </Link>
                </div>
            </div>
        </section>
        <!-- blog-news area end -->

        <PartnersBrand />
    </app-layout>
</template>

<script setup>
import {computed} from 'vue'
import { usePage, Link, Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'
import PartnersBrand from '@/Components/PartnersBrand.vue'
import BlogCard from '@/Components/BlogCard.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key;
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale || 'en')
const blogs = computed(() => page.props.blogs)
const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right';
});
</script>

<script>
export default {
    components: {
        AppLayout,
        BlogCard
    }
};
</script>

<style scoped>
.breadcrumb__title.color-white,
.breadcrumb__menu a.color-white,
.breadcrumb__menu span.color-white {
    color: #ffffff !important;
}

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

.page-link.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
}

/* Responsive styles */
@media (max-width: 576px) {
    .page-link {
        padding: 6px 10px;
        min-width: 36px;
        font-size: 0.875rem;
    }
    
    .bottom-button {
        gap: 0.25rem;
    }
}
</style>

