<script setup lang="ts">
import TextLink from "../../components/TextLink.vue";
import { Button } from "../../components/ui/button";
import AuthLayout from "../../layouts/AuthLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";
import { route } from "ziggy-js";

defineProps<{
    status?: string;
}>();

const form = useForm({});

const submit = () => {
    form.post(route("verification.send"));
};
</script>

<template>
    <AuthLayout
        title="ኢሜይል ያረጋግጡ"
        description="እባክዎ ኢሜይል አድራሻዎን ለማረጋገጥ አሁን የተላከውን ሊንክ ይጫኑ።"
    >
        <Head title="የኢሜይል ማረጋገጫ" />

        <div
            v-if="status === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            አዲስ የማረጋገጫ ሊንክ ወደ የተመዘገበው ኢሜይል አድራሻዎ ተልኳል።
        </div>

        <form @submit.prevent="submit" class="space-y-6 text-center">
            <Button :disabled="form.processing" variant="secondary">
                <LoaderCircle
                    v-if="form.processing"
                    class="h-4 w-4 animate-spin"
                />
                የማረጋገጫ ኢሜይል ደግሞ ይላኩ
            </Button>

            <TextLink
                :href="route('logout')"
                method="post"
                as="button"
                class="mx-auto block text-sm"
            >
                ውጣ
            </TextLink>
        </form>
    </AuthLayout>
</template>
