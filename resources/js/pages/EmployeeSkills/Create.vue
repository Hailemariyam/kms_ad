<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ArrowLeft, BadgePlus } from "lucide-vue-next";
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
import { route } from "ziggy-js";

const props = defineProps<{
    employees: Array<{
        id: number;
        first_name: string;
        last_name: string;
        position: string;
        department: string;
    }>;
}>();

const breadcrumbs = [
    { title: "Employee Skills", href: route("employee-skills.index") },
    { title: "ይመዝግቡ", href: "" },
];

const form = useForm({
    employee_id: "",
    skill_name: "",
    proficiency_level: "",
    endorsements_count: 0,
});

const proficiencyLevels = [
    "Beginner",
    "Intermediate",
    "Advanced",
    "Expert",
] as [string, ...string[]];

const skillSchema = z.object({
    employee_id: z
        .union([z.string(), z.number()])
        .refine((val) => String(val).length > 0, {
            message: "ሰራተኛ ያስገቡ",
        }),
    skill_name: z.string().min(1, "ክህሎት ስም ያስገቡ").max(255),
    proficiency_level: z.enum(proficiencyLevels, {
        errorMap: () => ({
            message:
                "የክህሎት ደረጃ መሆን አለበት: Beginner, Intermediate, Advanced, Expert.",
        }),
    }),
    endorsements_count: z.number().min(0).optional(),
});

const handleSubmit = () => {
    const result = skillSchema.safeParse(form.data());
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
    const payload = {
        ...form.data(),
        employee_id: Number(form.employee_id),
        endorsements_count: Number(form.endorsements_count) || 0,
    };
    form.post(route("employee-skills.store"), {
        ...payload,
        onSuccess: () => {
            router.visit(route("employee-skills.index"));
        },
    });
};

const handleCancel = () => {
    router.visit(route("employee-skills.index"));
};
</script>

<template>
    <Head title="Create Employee Skill" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-6 lg:p-8">
            <!-- Header -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div
                    class="flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-y-0 sm:space-x-4"
                >
                    <Button
                        variant="outline"
                        size="sm"
                        @click="handleCancel"
                        class="w-fit cursor-pointer"
                    >
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        ተመለስ
                    </Button>
                    <div>
                        <h1
                            class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100"
                        >
                            የሰራተኞች ክህሎት ይመዝግቡ
                        </h1>
                        <p
                            class="text-sm text-gray-600 sm:text-base dark:text-gray-400"
                        >
                            ሰራተኛ ወይም ክህሎት ይመዝግቡ
                        </p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-2">
                    <Card class="xl:col-span-2">
                        <CardHeader>
                            <CardTitle class="flex items-center space-x-2">
                                <BadgePlus class="h-5 w-5" />
                                <span>የሰራተኞች ክህሎት መረጃ</span>
                            </CardTitle>
                            <CardDescription>
                                አዲስ የሰራተኞች ክህሎት ዝርዝር ያስገቡ።
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div
                                class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6"
                            >
                                <div class="space-y-2">
                                    <Label for="employee_id">ሰራተኛ *</Label>
                                    <select
                                        id="employee_id"
                                        v-model="form.employee_id"
                                        :class="[
                                            'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            {
                                                'border-red-500':
                                                    form.errors.employee_id,
                                            },
                                        ]"
                                    >
                                        <option value="" disabled>
                                            ሰራተኛ ይምረጡ
                                        </option>
                                        <option
                                            v-for="emp in props.employees"
                                            :key="emp.id"
                                            :value="emp.id"
                                        >
                                            {{ emp.first_name }}
                                            {{ emp.last_name }} ({{
                                                emp.position
                                            }}, {{ emp.department }})
                                        </option>
                                    </select>
                                    <p
                                        v-if="form.errors.employee_id"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.employee_id }}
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
                                            'border-red-500':
                                                form.errors.skill_name,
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

                                <div class="space-y-2">
                                    <Label for="proficiency_level"
                                        >የክህሎት ደረጃ *</Label
                                    >
                                    <select
                                        id="proficiency_level"
                                        v-model="form.proficiency_level"
                                        :class="[
                                            'w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100',
                                            {
                                                'border-red-500':
                                                    form.errors
                                                        .proficiency_level,
                                            },
                                        ]"
                                    >
                                        <option value="" disabled>
                                            የክህሎት ደረጃ ይምረጡ
                                        </option>
                                        <option
                                            v-for="level in proficiencyLevels"
                                            :key="level"
                                            :value="level"
                                        >
                                            {{ level }}
                                        </option>
                                    </select>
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
                                        v-model.number="form.endorsements_count"
                                        placeholder="0"
                                        :class="{
                                            'border-red-500':
                                                form.errors.endorsements_count,
                                        }"
                                        class="w-full"
                                    />
                                    <p
                                        v-if="form.errors.endorsements_count"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.endorsements_count }}
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <div
                    class="flex flex-col items-center justify-end space-y-3 border-t pt-6 sm:flex-row sm:space-y-0 sm:space-x-4"
                >
                    <Button
                        type="button"
                        variant="outline"
                        @click="handleCancel"
                        class="order-2 w-full cursor-pointer sm:order-1 sm:w-auto"
                    >
                        አይ
                    </Button>
                    <Button
                        type="submit"
                        :loading="form.processing"
                        class="order-1 w-full cursor-pointer sm:order-2 sm:w-auto"
                        :disabled="
                            form.errors.employee_id || form.errors.skill_name
                        "
                    >
                        የሰራተኞች ክህሎት ይመዝግቡ
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
