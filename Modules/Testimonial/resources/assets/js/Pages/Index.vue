<template>
    <Head>
        <title>{{ trans("Testimonials") }} | {{ seo.website_name }}</title>
    </Head>
    <app-layout>
        <div class="breadcrumb__area breadcrumb-space overflow-hidden banner-home-bg">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-12">
                        <div class="breadcrumb__content text-center">
                            <div class="breadcrumb__title-wrapper mb-15 mb-sm-10 mb-xs-5">
                                <h1 class="breadcrumb__title wow fadeIn animated" data-wow-delay=".1s">
                                    {{ trans("Testimonials") }}
                                </h1>
                            </div>
                            <div class="breadcrumb__menu wow fadeIn animated d-none d-md-block" data-wow-delay=".5s">
                                <nav>
                                    <ul>
                                        <li><span><Link :href="route('home')">{{ trans("Home") }}</Link></span></li>
                                        <li class="active"><span>{{ trans("Testimonials") }}</span></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="latest-blog__area mt-25 pb-90 overflow-hidden latest-blog-bg">
            <div class="container">
                <div class="row mb-minus-30">
                    <template v-if="testimonials.data && testimonials.data.length">
                        <div
                            v-for="testimonial in testimonials.data"
                            :key="testimonial.id"
                            class="col-lg-4 col-md-6 mb-30"
                        >
                            <div class="testimonial-card">
                                <div class="testimonial-card__quote">
                                    “{{ translateField(testimonial.quote) }}”
                                </div>
                                <div class="testimonial-card__rating">
                                    <i
                                        v-for="star in 5"
                                        :key="star"
                                        :class="[
                                        'fa-star',
                                        star <= getRating(testimonial.rating) ? 'fa-solid' : 'fa-regular',
                                        'testimonial-card__star',
                                    ]"
                                    ></i>
                                </div>
                                <div class="testimonial-card__author">

                                    <div>
                                        <h4 class="testimonial-card__name">
                                            {{ translateField(testimonial.name) }}
                                        </h4>
                                        <span>{{ translateField(testimonial.position) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <h3 class="text-muted">
                                    {{ trans("No testimonials found") }} <i class="fa fa-xmark text-danger"></i>
                                </h3>
                            </div>
                        </div>
                    </template>
                </div>

                <div v-if="testimonials.last_page > 1" class="bottom-button d-flex justify-content-center mt-30">
                    <Link
                        v-if="testimonials.links && testimonials.links[0] && testimonials.links[0].url"
                        :href="testimonials.links[0].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-left"></i>
                    </Link>
                    <template v-for="(link, index) in testimonials.links" :key="index">
                        <Link
                            v-if="link.url && index > 0 && index < testimonials.links.length - 1 && parseInt(link.label) <= 3"
                            :href="link.url"
                            :class="['page-link', link.active ? 'active' : '']"
                        >
                            {{ link.label }}
                        </Link>
                    </template>
                    <Link
                        v-if="testimonials.links && testimonials.links[testimonials.links.length - 1] && testimonials.links[testimonials.links.length - 1].url"
                        :href="testimonials.links[testimonials.links.length - 1].url"
                        class="page-link"
                    >
                        <i class="fa-solid fa-angles-right"></i>
                    </Link>
                </div>
            </div>
        </section>
    </app-layout>
</template>

<script setup>
import {computed} from 'vue'
import {usePage, Link, Head} from '@inertiajs/vue3'
import AppLayout from '@/Layouts/App.vue'

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const seo = computed(() => page.props.seo)
const asset_path = computed(() => page.props.asset_path || '')
const locale = computed(() => page.props.locale)

const testimonials = computed(() => {
    const source = page.props.testimonials || {data: [], links: [], last_page: 1}
    const data = Array.isArray(source.data)
        ? source.data.filter((testimonial) => testimonial && testimonial.id)
        : []
    return {
        ...source,
        data,
    }
})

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

const getRating = (rating) => {
    const value = Number(rating || 0)
    if (Number.isNaN(value)) {
        return 0
    }
    return Math.max(0, Math.min(5, value))
}
</script>

<script>
export default {
    components: {
        AppLayout,
    },
}
</script>

<style scoped>
.testimonial-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    height: 100%;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.testimonial-card__quote {
    font-size: 16px;
    line-height: 1.7;
    color: #555555;
    font-style: italic;
}

.testimonial-card__author {
    display: flex;
    align-items: center;
    gap: 12px;
}

.testimonial-card__author img {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(204, 68, 68, 0.25);
}

.testimonial-card__author h4 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1b1b1b;
}

.testimonial-card__author span {
    display: block;
    font-size: 14px;
    color: #777777;
}

.testimonial-card__rating {
    color: #f5a623;
    display: flex;
    gap: 4px;
}

.testimonial-card__star {
    font-size: 14px;
}

.testimonial-card__name-link {
    color: inherit;
    text-decoration: none;
}

.testimonial-card__name-link:hover {
    text-decoration: underline;
}

.testimonial-card__link:hover {
    text-decoration: underline;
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
</style>
