<script setup>
import { ref } from 'vue';
import WebsiteLayout from '@/layouts/WebsiteLayout.vue';
import Accordion from 'primevue/accordion';
import AccordionPanel from 'primevue/accordionpanel';
import AccordionHeader from 'primevue/accordionheader';
import AccordionContent from 'primevue/accordioncontent';

defineOptions({ layout: WebsiteLayout });

defineProps({
    faqs: Array,
    grouped: Object,
});
</script>

<template>
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold">FAQ</h1>
            <p class="text-text-secondary mt-2">Pertanyaan yang sering diajukan</p>
        </div>

        <div v-if="!faqs?.length" class="text-center py-20 text-text-secondary">
            <i class="pi pi-question-circle text-4xl mb-3"></i>
            <p>Belum ada FAQ.</p>
        </div>

        <div v-else>
            <template v-for="(items, kategori) in grouped" :key="kategori">
                <h2 v-if="kategori" class="font-semibold text-lg mb-3 mt-8 first:mt-0">{{ kategori }}</h2>
                <Accordion>
                    <AccordionPanel v-for="faq in items" :key="faq.id" :value="faq.id">
                        <AccordionHeader>{{ faq.pertanyaan }}</AccordionHeader>
                        <AccordionContent>
                            <p class="text-text-secondary">{{ faq.jawaban }}</p>
                        </AccordionContent>
                    </AccordionPanel>
                </Accordion>
            </template>
        </div>
    </div>
</template>
