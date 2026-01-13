<template>
    <section
        v-if="faqsToShow.length"
        class="faq-section section-space overflow-hidden"
    >
        <div class="container p-relative">

            <div class="latest-service__all-shape">
                <div class="latest-service__right-shape">
                    <img class="upDown" :src="asset_path+ 'site/imgs/service/right-shape.svg'" alt="img not found">
                </div>
                <div class="latest-service__bg-shape">
                    <img class="upDown" :src="asset_path + 'site/imgs/service/service-bg-shape.png'" alt="img not found">
                </div>
            </div>

            <div class="blog-top heading-space2 justify-content-center mb-30">
                <div class="latest-blog__title-wrapper text-center">
                    <h6 class="subtitle wow fadeInLeft animated" data-wow-delay=".2s">
                        <i class="fa fa-circle-question mx-1"></i> {{ trans('FAQs') }}
                    </h6>
                    <h2 class="title wow fadeInLeft animated" data-wow-delay=".4s">
                        {{ trans('Frequently Asked Questions') }}
                    </h2>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="accordion faq-accordion" id="faqAccordion">
                        <div
                            v-for="faq in faqsToShow"
                            :key="faq.id"
                            class="accordion-item faq-item"
                        >
                            <h3 class="accordion-header" :id="`faq-heading-${faq.id}`">
                                <button
                                    class="accordion-button d-flex justify-content-between"
                                    type="button"
                                    @click="toggleFaq(faq.id)"
                                    :class="{ collapsed: !isFaqOpen(faq.id) }"
                                    :aria-expanded="isFaqOpen(faq.id)"
                                    :aria-controls="`faq-collapse-${faq.id}`"
                                >
                                    <span class="faq-question">
                                        {{ translatedQuestion(faq) }}
                                    </span>
                                </button>
                            </h3>
                            <div
                                :id="`faq-collapse-${faq.id}`"
                                class="accordion-collapse collapse"
                                :class="{ show: isFaqOpen(faq.id) }"
                                :aria-labelledby="`faq-heading-${faq.id}`"
                                data-bs-parent="#faqAccordion"
                            >
                                <div class="accordion-body">
                                    <p class="faq-answer" v-html="translatedAnswer(faq)"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import {computed, ref} from 'vue'
import {usePage} from '@inertiajs/vue3'

const props = defineProps({
    faqs: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()
const trans = (key) => page.props.translations[key] || key
const locale = computed(() => page.props.locale || 'en')
const asset_path = computed(() => page.props.asset_path || '')

const faqsToShow = computed(() => props.faqs || [])

const openFaqId = ref(null)

const toggleFaq = (id) => {
    openFaqId.value = openFaqId.value === id ? null : id
}

const isFaqOpen = (id) => openFaqId.value === id

const translatedQuestion = (faq) => {
    if (!faq || !faq.question) return ''
    const loc = locale.value
    if (typeof faq.question === 'string') return faq.question
    return faq.question[loc] || Object.values(faq.question)[0] || ''
}

const translatedAnswer = (faq) => {
    if (!faq || !faq.answer) return ''
    const loc = locale.value
    if (typeof faq.answer === 'string') return faq.answer
    return faq.answer[loc] || Object.values(faq.answer)[0] || ''
}
</script>

<style scoped>
.faq-section {
    padding-top: 60px;
    padding-bottom: 80px;
}

.faq-accordion .faq-item {
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 10px;
    border: 1px solid rgba(0, 0, 0, 0.05);
    background-color: #ffffff;
}

.faq-accordion .accordion-button {
    font-weight: 600;
    font-size: 15px;
    padding: 14px 18px;
}

.faq-question {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.faq-answer {
    margin-bottom: 0;
    font-size: 14px;
    line-height: 1.7;
}
</style>







