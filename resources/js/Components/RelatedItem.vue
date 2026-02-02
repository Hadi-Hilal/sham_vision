<template>
    <div class="latest-blog__item-slide-inner">
        <div class="latest-blog__item-media">
            <Link :href="route(routeName, item.slug)">
                <img :src="item.image_link" :alt="getItemTitle(item)" class="img-fluid">
            </Link>
        </div>
        <div class="latest-blog__item-text">
            <div class="latest-blog__item-text-bottom services-text">
                <Link :href="route(routeName, item.slug)">
                    <h4 class="mt-2">{{ getItemTitle(item) }}</h4>
                </Link>
                <div v-if="showMeta && (item.delivery_date || item.location || item.client)" class="related-item__meta">
                    <div v-if="item.client" class="project-client-meta">
                        <img v-if="item.client.image_link" :src="item.client.image_link"
                             :alt="item.client.name">
                        <span>{{ item.client.name }}</span>
                    </div>

                    <div v-if="item.delivery_date">
                        <span class="label me-1">{{ trans('Delivery Date') }}:</span>
                        <span>{{ item.delivery_date }}</span>
                    </div>
                    <div v-if="item.location">
                        <span class="label me-1">{{ trans('Location') }}:</span>
                        <span>{{ item.location }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {computed} from 'vue'
import {usePage, Link} from '@inertiajs/vue3'

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
    routeName: {
        type: String,
        required: true,
    },
    showMeta: {
        type: Boolean,
        default: false,
    },
})

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const locale = computed(() => page.props.locale || 'en')

const getItemTitle = (item) => {
    if (!item || !item.title) {
        return ''
    }
    if (typeof item.title === 'string') {
        return item.title
    }
    if (typeof item.title === 'object') {
        return item.title[locale.value] ||
            item.title['en'] ||
            item.title[Object.keys(item.title)[0]] ||
            ''
    }
    return ''
}
</script>

<style scoped>
.related-item__meta {
    margin-top: 6px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    color: #6c757d;
    font-size: 14px;
}

.project-client-meta {
    display: flex;
    align-items: center;
    gap: 6px;
}

.project-client-meta img {
    width: 20px;
    height: 20px;
    object-fit: contain;
    border-radius: 50%;
    background: #f5f5f5;
}

.related-item__meta .label {
    font-weight: 600;
    color: #2b2b2b;
    margin-right: 6px;
}
</style>
