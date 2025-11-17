<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { route } from "ziggy-js"; // Add this import

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <Link
                        :href="route('home')"
                        class="flex flex-col items-center gap-2 font-medium"
                    >
                        <div
                            class="mb-1 flex h-16 w-20 items-center justify-center rounded-md"
                        >
                            <img
                                src="/images/img.jpg"
                                alt="Lemi Kura subCity kms logo"
                                @error="e => { const target = e.target as HTMLImageElement; if (target) target.src = 'https://via.placeholder.com/64x64?text=Logo'; }"
                            />
                        </div>
                        <span class="sr-only">{{ title }}</span>
                    </Link>
                    <div class="space-y-2 text-center">
                        <h1 class="text-xl font-medium">{{ title }}</h1>
                        <p class="text-center text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
