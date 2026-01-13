<template>
    <div class="service-card" :class="cardClass">
        <div v-if="variant === 'slider'">
            <div class="services__item__thumb-border">
                <div class="services__item__thumb">
                    <Link
                        v-if="service.slug"
                        :href="getServiceUrl(service)"
                    >
                        <img
                            :src="service.image_link"
                            :alt="getServiceTitle(service)"
                        >
                    </Link>
                    <img
                        v-else
                        :src="service.image_link"
                        :alt="getServiceTitle(service)"
                    >
                </div>
            </div>
            <div class="services__item__text text-center">
                <h2 class="services__item__title">
                    <Link
                        v-if="service.slug"
                        :href="getServiceUrl(service)"
                    >
                        {{ getServiceTitle(service) }}
                    </Link>
                    <span v-else>
                        {{ getServiceTitle(service) }}
                    </span>
                </h2>
                <span v-if="service.items_count">
                    {{ service.items_count }} {{ trans('Items') }}
                </span>
            </div>
        </div>

        <template v-else>
            <div class="latest-blog__item-media">
                <Link :href="getServiceUrl(service)">
                    <img :src="service.image_link" :alt="getServiceTitle(service)" class="img-fluid">
                </Link>
            </div>
            <div class="latest-blog__item-text ">
                <div class="latest-blog__item-text-bottom services-text">
                    <Link :href="getServiceUrl(service)">
                        <h4 class="mt-3">{{ getServiceTitle(service) }}</h4>
                    </Link>
                    <p>
                        {{ truncate(getServiceDesc(service), 60) }}
                    </p>
                    <Link :href="getServiceUrl(service)" class="readmore d-flex align-items-center">
                        {{ trans("Read More") }} <i :class="arrowIcon"></i>
                    </Link>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import {computed} from 'vue'
import {usePage, Link} from '@inertiajs/vue3'

const props = defineProps({
    service: {
        type: Object,
        required: true
    },
    variant: {
        type: String,
        default: 'grid', // 'grid' or 'slider'
        validator: (value) => ['grid', 'slider'].includes(value)
    }
})

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const locale = computed(() => page.props.locale || 'en')

const cardClass = computed(() => {
    if (props.variant === 'slider') {
        return 'services-1__item'
    }
    return ''
})
const truncate = (text, length) => {
    if (!text) return ''
    return text.length > length ? text.substring(0, length) + '...' : text
}
const arrowIcon = computed(() => {
    return locale.value === 'ar'
        ? 'fa-solid fa-arrow-left'
        : 'fa-solid fa-arrow-right'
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

const getServiceDesc = (service) => {
    if (!service || !service.description) {
        return ''
    }
    if (typeof service.description === 'string') {
        return service.description
    }
    if (typeof service.description === 'object') {
        return service.description[locale.value] || service.description['en'] || service.description[Object.keys(service.description)[0]] || ''
    }
    return ''
}

</script>

<style scoped>
.service-card {
    height: 100%;
}

/* Grid variant styles (for services index page) */
.latest-blog__item-media img {
    width: 100%;
    height: 300px;
    object-fit: cover;
}


</style>
