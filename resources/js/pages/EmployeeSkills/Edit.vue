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
import AppLayout from "../../layouts/AppLayout.vue";

const props = defineProps<{
    employeeSkill: {
        id: number;
        employee_id: number;
        skill_name: string; // Changed from skill_id
        proficiency_level: string | null;
        endorsements_count: number;
        employee?: {
            id: number;
            first_name: string;
            last_name: string;
            position: string;
            department: string;
            profile_picture?: string | null;
            email?: string | null;
        };
        // Remove skill object since we're using skill_name directly
    };
}>();

const breadcrumbs = [
    { title: "Employee Skills", href: route("employee-skills.index") },
    { title: "ያስተካክሉ", href: "" },
];

const form = useForm({
    skill_name: "", // Changed from skill_id
    proficiency_level: "",
    endorsements_count: 0,
});

onMounted(() => {
    if (props.employeeSkill) {
        form.skill_name = props.employeeSkill.skill_name ?? "";
        form.proficiency_level = props.employeeSkill.proficiency_level ?? "";
        form.endorsements_count = props.employeeSkill.endorsements_count ?? 0;
    }
});

watch(
    () => props.employeeSkill,
    (newSkill) => {
        if (newSkill) {
            form.skill_name = newSkill.skill_name ?? "";
            form.proficiency_level = newSkill.proficiency_level ?? "";
            form.endorsements_count = newSkill.endorsements_count ?? 0;
        }
    }
);

const skillSchema = z.object({
    skill_name: z.string().min(1, "ክህሎት ስም ያስገቡ").max(255),
    proficiency_level: z.string().min(1, "የክህሎት ደረጃ ይምረጡ").max(255),
    endorsements_count: z
        .number()
        .int()
        .min(0, "የተሰጡ ማረጋገጫዎች ቁጥር 0 ወይም ከዚያ ይሆናል"),
});

const handleSubmit = () => {
    const result = skillSchema.safeParse({
        skill_name: form.skill_name,
        proficiency_level: form.proficiency_level,
        endorsements_count: Number(form.endorsements_count),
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
    form.post(route("employee-skills.update", props.employeeSkill.id), {
        preserveScroll: true,
        onSuccess: () => router.visit(route("employee-skills.index")),
        onError: (errors: Record<string, string>) =>
            console.log("Form errors:", errors),
    });
};

const handleCancel = () => {
    router.visit(route("employee-skills.index"));
};
</script>

<template>
    <Head title="Edit Employee Skill" />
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
                            የሰራተኞች ክህሎት ይቀይሩ
                        </h1>
                        <p class="text-gray-600 dark:text-gray-400">
                            የክህሎት ደረጃ እና የተሰጡ ማረጋገጫዎች ቁጥር ይቀይሩ ወይም ይምረጡ።
                        </p>
                    </div>
                </div>
            </div>

            <!-- Employee Info Card -->
            <Card v-if="props.employeeSkill.employee">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        ሰራተኛ
                    </CardTitle>
                    <CardDescription> የተሰጠ ክህሎት: </CardDescription>
                </CardHeader>
                <CardContent class="flex items-center gap-4">
                    <div class="relative">
                        <img
                            v-if="props.employeeSkill.employee.profile_picture"
                            :src="`/storage/${props.employeeSkill.employee.profile_picture.replace(
                                'http://127.0.0.1:8000/storage/',
                                ''
                            )}`"
                            :alt="`${props.employeeSkill.employee.first_name} ${props.employeeSkill.employee.last_name} Profile`"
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
                                    props.employeeSkill.employee.first_name?.charAt(
                                        0
                                    )
                                }}{{
                                    props.employeeSkill.employee.last_name?.charAt(
                                        0
                                    )
                                }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="font-semibold text-lg">
                            {{ props.employeeSkill.employee.first_name }}
                            {{ props.employeeSkill.employee.last_name }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            {{ props.employeeSkill.employee.position }}
                        </div>
                        <div
                            class="text-xs text-gray-500 dark:text-gray-500 mt-1"
                        >
                            {{ props.employeeSkill.employee.email }}
                        </div>
                        <div
                            class="text-xs text-gray-400 dark:text-gray-500 mt-1"
                        >
                            Department:
                            {{ props.employeeSkill.employee.department }}
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Skill Info Card - Updated -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <BadgeCheck class="h-5 w-5" />
                        ክህሎት
                    </CardTitle>
                    <CardDescription> የክህሎት ዝርዝር: </CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="font-semibold">
                        {{ props.employeeSkill.skill_name }}
                    </div>
                </CardContent>
            </Card>

            <!-- Form -->
            <form @submit.prevent="handleSubmit" class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center space-x-2">
                            <span>የክህሎት መረጃ</span>
                        </CardTitle>
                        <CardDescription>
                            በታች ያለውን ዝርዝር ይቀይሩ ወይም ይምረጡ።
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="space-y-2">
                            <Label for="proficiency_level">የክህሎት ደረጃ *</Label>
                            <Input
                                id="proficiency_level"
                                v-model="form.proficiency_level"
                                placeholder="e.g. Beginner, Intermediate, Expert"
                                :class="{
                                    'border-red-500':
                                        form.errors.proficiency_level,
                                }"
                            />
                            <p
                                v-if="form.errors.proficiency_level"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.proficiency_level }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label for="endorsements_count"
                                >የተሰጡ ማረጋገጫዎች ቁጥር *</Label
                            >
                            <Input
                                id="endorsements_count"
                                type="number"
                                min="0"
                                v-model="form.endorsements_count"
                                placeholder="Number of endorsements"
                                :class="{
                                    'border-red-500':
                                        form.errors.endorsements_count,
                                }"
                            />
                            <p
                                v-if="form.errors.endorsements_count"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.endorsements_count }}
                            </p>
                        </div>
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
                        >አስተካክል
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
