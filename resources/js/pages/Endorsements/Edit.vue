<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ArrowLeft, BadgeCheck } from "lucide-vue-next";
import { onMounted, watch } from "vue";
import { route } from "ziggy-js";
import { z } from "zod";
import { Button } from "../../components/ui/button";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "../../components/ui/card";
import { Input } from "../../components/ui/input";
import { Label } from "../../components/ui/label";
import { Textarea } from "../../components/ui/textarea";
import AppLayout from "../../layouts/AppLayout.vue";
import type { BreadcrumbItem } from "../../types";

const props = defineProps<{
    endorsement: {
        id: number;
        employee_id: number;
        skill_name: string; // Changed from skill_id/skill object
        endorsed_by: string; // Already a string, not an object
        endorsement_date: string | null;
        endorsement_message?: string | null; // Add optional message field
        employee: {
            id: number;
            first_name: string;
            last_name: string;
            position: string;
            department: string;
            profile_picture?: string | null;
            email?: string | null;
        };
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Kms", href: route("dashboard") },
    { title: "Endorsements", href: route("endorsements.index") },
    {
        title: "ያስተካክሉ",
        href: route("endorsements.edit", props.endorsement.id),
    },
];

const form = useForm({
    employee_id: 0,
    skill_name: "", // Changed from skill_id
    endorsed_by: "",
    endorsement_date: "",
    endorsement_message: "", // Add message field
});

onMounted(() => {
    if (props.endorsement) {
        form.employee_id = props.endorsement.employee_id;
        form.skill_name = props.endorsement.skill_name || ""; // Use skill_name directly
        form.endorsed_by = props.endorsement.endorsed_by || ""; // Already a string
        form.endorsement_date = props.endorsement.endorsement_date ?? "";
        form.endorsement_message = props.endorsement.endorsement_message ?? "";
    }
});

watch(
    () => props.endorsement,
    (newEndorsement) => {
        if (newEndorsement) {
            form.employee_id = newEndorsement.employee_id;
            form.skill_name = newEndorsement.skill_name || "";
            form.endorsed_by = newEndorsement.endorsed_by || "";
            form.endorsement_date = newEndorsement.endorsement_date ?? "";
            form.endorsement_message = newEndorsement.endorsement_message ?? "";
        }
    }
);

const endorsementSchema = z.object({
    employee_id: z.number().int().min(1, "ሰራተኛ አስገባ"),
    skill_name: z.string().min(1, "ክህሎት ስም ያስገቡ").max(255), // Changed validation
    endorsed_by: z.string().min(1, "የማረጋገጫ ሰጪ ስም ያስገቡ").max(255),
    endorsement_date: z.string().optional(),
    endorsement_message: z.string().max(1000).optional(),
});

const handleSubmit = () => {
    const result = endorsementSchema.safeParse({
        employee_id: Number(form.employee_id),
        skill_name: form.skill_name, // Changed from skill_id
        endorsed_by: form.endorsed_by,
        endorsement_date: form.endorsement_date,
        endorsement_message: form.endorsement_message,
    });
    form.errors = {};
    if (!result.success) {
        result.error.issues.forEach((err) => {
            if (err.path[0]) {
                form.errors[err.path[0] as keyof typeof form.errors] =
                    err.message;
            }
        });
        return;
    }
    form.post(route("endorsements.update", props.endorsement.id), {
        preserveScroll: true,
        onSuccess: () => router.visit(route("endorsements.index")),
        onError: (errors: Record<string, string>) =>
            console.log("Form errors:", errors),
    });
};

const handleCancel = () => {
    router.visit(route("endorsements.index"));
};
</script>

<template>
    <Head title="Edit Endorsement" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-3xl space-y-6 p-6">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <Button
                        variant="outline"
                        size="sm"
                        @click="handleCancel"
                        class="cursor-pointer"
                    >
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        ተመለስ
                    </Button>
                    <div>
                        <h1
                            class="text-2xl font-semibold text-gray-900 dark:text-gray-100"
                        >
                            የክህሎት ማረጋገጫ አስተካክል
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400">
                            የመረጡትን የ ክህሎት ማረጋገጫ ዝርዝር ያስተካክሉ።
                        </p>
                    </div>
                </div>
            </div>

            <!-- Employee Info Card -->
            <Card v-if="props.endorsement.employee">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        ሰራተኛ
                    </CardTitle>
                    <CardDescription> ክህሎት የተረጋገጠለት ሰራተኛ: </CardDescription>
                </CardHeader>
                <CardContent class="flex items-center gap-4">
                    <div class="relative">
                        <img
                            v-if="props.endorsement.employee.profile_picture"
                            :src="`/storage/${props.endorsement.employee.profile_picture}`"
                            :alt="`${props.endorsement.employee.first_name} ${props.endorsement.employee.last_name} Profile`"
                            class="h-16 w-16 rounded-full object-cover border-2 border-gray-200 shadow-sm"
                            @error="(e) => { (e.target as HTMLImageElement).style.display = 'none'; }"
                        />
                        <!-- Fallback avatar when no image or image fails to load -->
                        <div
                            v-else
                            class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-gray-200 shadow-sm"
                        >
                            <span
                                class="text-gray-500 dark:text-gray-400 font-semibold text-lg"
                            >
                                {{
                                    props.endorsement.employee.first_name?.charAt(
                                        0
                                    )
                                }}{{
                                    props.endorsement.employee.last_name?.charAt(
                                        0
                                    )
                                }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-lg">
                            {{ props.endorsement.employee.first_name }}
                            {{ props.endorsement.employee.last_name }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            {{ props.endorsement.employee.position }}
                        </div>
                        <div
                            class="text-xs text-gray-500 dark:text-gray-500 mt-1"
                        >
                            {{ props.endorsement.employee.email }}
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <BadgeCheck class="h-5 w-5" />
                            <span>የክህሎት ማረጋገጫ መረጃ</span>
                        </CardTitle>
                        <CardDescription>
                            በታች ያለውን ዝርዝር ያስተካክሉ እና ይቀጥሉ።
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <!-- Read-only employee display -->
                        <div class="space-y-2">
                            <Label>ሰራተኛ</Label>
                            <div
                                class="w-full rounded border border-gray-300 bg-gray-50 px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100"
                            >
                                <span v-if="props.endorsement.employee">
                                    {{ props.endorsement.employee.first_name }}
                                    {{ props.endorsement.employee.last_name }}
                                    ({{ props.endorsement.employee.position }},
                                    {{ props.endorsement.employee.department }})
                                </span>
                                <span v-else>
                                    ሰራተኛ መለያ:
                                    {{ props.endorsement.employee_id }}
                                </span>
                            </div>
                        </div>

                        <!-- Editable skill name field -->
                        <div class="space-y-2">
                            <Label for="skill_name">ክህሎት ስም *</Label>
                            <Input
                                id="skill_name"
                                v-model="form.skill_name"
                                placeholder="ክህሎት ስም ያስገቡ (ምሳሌ: Laravel, Vue.js, Project Management)"
                                :maxlength="255"
                                :class="{
                                    'border-red-500': form.errors.skill_name,
                                }"
                                class="w-full"
                            />
                            <p
                                v-if="form.errors.skill_name"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.skill_name }}
                            </p>
                        </div>

                        <!-- Editable endorser name field -->
                        <div class="space-y-2">
                            <Label for="endorsed_by">የማረጋገጫ ሰጪ ስም *</Label>
                            <Input
                                id="endorsed_by"
                                v-model="form.endorsed_by"
                                placeholder="የማረጋገጫ ሰጪ ሙሉ ስም"
                                :maxlength="255"
                                :class="{
                                    'border-red-500': form.errors.endorsed_by,
                                }"
                                class="w-full"
                            />
                            <p
                                v-if="form.errors.endorsed_by"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.endorsed_by }}
                            </p>
                        </div>

                        <!-- Endorsement date -->
                        <div class="space-y-2">
                            <Label for="endorsement_date">የክህሎት ማረጋገጫ ቀን</Label>
                            <Input
                                id="endorsement_date"
                                type="date"
                                v-model="form.endorsement_date"
                                :class="{
                                    'border-red-500':
                                        form.errors.endorsement_date,
                                }"
                            />
                            <p
                                v-if="form.errors.endorsement_date"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.endorsement_date }}
                            </p>
                        </div>

                        <!-- Optional endorsement message -->
                        <div class="space-y-2">
                            <Label for="endorsement_message"
                                >ተጨማሪ መግለጫ (አማራጭ)</Label
                            >
                            <Textarea
                                id="endorsement_message"
                                v-model="form.endorsement_message"
                                placeholder="ስለ ክህሎቱ ተጨማሪ መረጃ ወይም ግምገማ..."
                                rows="3"
                                :maxlength="1000"
                                :class="{
                                    'border-red-500':
                                        form.errors.endorsement_message,
                                }"
                                class="w-full"
                            />
                            <p
                                v-if="form.errors.endorsement_message"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.endorsement_message }}
                            </p>
                        </div>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div
                    class="flex items-center justify-end space-x-4 border-t pt-6"
                >
                    <Button
                        type="button"
                        variant="outline"
                        @click="handleCancel"
                        class="cursor-pointer"
                        >አይ</Button
                    >
                    <Button
                        type="submit"
                        :loading="form.processing"
                        class="cursor-pointer"
                        >የክህሎት ማረጋገጫ ያስተካክሉ</Button
                    >
                </div>
            </form>
        </div>
    </AppLayout>
</template>
