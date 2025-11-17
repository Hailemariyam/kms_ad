<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ArrowLeft, Star } from "lucide-vue-next";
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

interface EmployeeOption {
    id: number;
    employee_code?: string;
    first_name?: string;
    last_name?: string;
    position?: string;
    department_id?: number;
    email?: string;
    phone?: string;
    // Add other fields that might be present
}

interface Props {
    employees?: EmployeeOption[];
    breadcrumbs?: Array<{ title: string; href: string }>;
}

const props = withDefaults(defineProps<Props>(), {
    employees: () => [],
    breadcrumbs: () => [
        { title: "Experiences", href: route("experiences.index") },
        { title: "ይመዝግቡ", href: "" },
    ],
});

const form = useForm({
    employee_id: "" as string | number,
    company_name: "",
    position: "",
    start_date: "",
    end_date: "",
    responsibilities: "",
});

const experienceSchema = z
    .object({
        employee_id: z
            .union([z.string().min(1), z.number()])
            .transform((v) => (typeof v === "string" ? v.trim() : v)),
        company_name: z.string().min(1, "ድርጅት ስም ያስገቡ").max(255),
        position: z.string().min(1, "የስራ ክፍል ያስገቡ").max(255),
        start_date: z.string().optional().or(z.literal("")),
        end_date: z.string().optional().or(z.literal("")),
        responsibilities: z.string().max(5000).optional().or(z.literal("")),
    })
    .refine(
        (data) => {
            if (data.start_date && data.end_date) {
                return new Date(data.end_date) >= new Date(data.start_date);
            }
            return true;
        },
        { message: "የመጨረሻ ቀን ከጀመሩበት ቀን በኋላ መሆን አለበት", path: ["end_date"] }
    );

const handleSubmit = () => {
    const result = experienceSchema.safeParse(form.data());
    if (!result.success) {
        form.errors = {};
        result.error.issues.forEach((err) => {
            if (err.path && err.path[0]) {
                form.errors[err.path[0] as keyof typeof form.errors] =
                    err.message;
            }
        });
        return;
    }

    form.post(route("experiences.store"), {
        onSuccess: () => router.visit(route("experiences.index")),
    });
};

const handleCancel = () => {
    router.visit(route("experiences.index"));
};

// Helper function to get selected employee name - updated to use actual employee structure
const getSelectedEmployeeName = () => {
    if (!form.employee_id) return "";
    const employee = props.employees.find((e) => e.id == form.employee_id);
    if (!employee) return "";

    const firstName = employee.first_name || "";
    const lastName = employee.last_name || "";
    const fullName = `${firstName} ${lastName}`.trim();

    return fullName || `Employee ID: ${employee.id}`;
};

// Helper function to get employee display name with position and department
const getEmployeeDisplayName = (employee: EmployeeOption) => {
    const firstName = employee.first_name || "";
    const lastName = employee.last_name || "";
    const fullName = `${firstName} ${lastName}`.trim();

    let displayName = fullName || `Employee ID: ${employee.id}`;

    // Add position if available
    if (employee.position) {
        displayName += ` (${employee.position})`;
    }

    return displayName;
};
</script>

<template>
    <Head title="Create Experience" />
    <AppLayout :breadcrumbs="props.breadcrumbs">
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
                            የስራ ልምድ ይመዝግቡ
                        </h1>
                        <p
                            class="text-sm text-gray-600 sm:text-base dark:text-gray-400"
                        >
                            አዲስ የስራ ልምድ ይመዝግቡ ለሰራተኛ ይገባል።
                        </p>
                    </div>
                </div>
            </div>

            <form @submit.prevent="handleSubmit" class="space-y-6">
                <div class="grid grid-cols-1 gap-6 lg:gap-8 xl:grid-cols-2">
                    <!-- Experience Information -->
                    <Card class="xl:col-span-2">
                        <CardHeader>
                            <CardTitle class="flex items-center space-x-2">
                                <Star class="h-5 w-5" />
                                <span>የስራ ልምድ መረጃ</span>
                            </CardTitle>
                            <CardDescription>
                                አዲስ የስራ ልምድ ዝርዝር ይመዝግቡ
                            </CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div
                                class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6"
                            >
                                <!-- employee select -->
                                <div class="space-y-2">
                                    <Label for="employee_id">ሰራተኛው *</Label>
                                    <select
                                        id="employee_id"
                                        v-model="form.employee_id"
                                        :class="[
                                            'w-full rounded-md border px-3 py-2 text-sm shadow-sm transition-colors',
                                            'focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                                            'bg-white dark:bg-gray-800',
                                            'text-gray-900 dark:text-gray-100',
                                            'border-gray-300 dark:border-gray-600',
                                            {
                                                'border-red-500 focus:ring-red-500':
                                                    form.errors.employee_id,
                                            },
                                        ]"
                                    >
                                        <option
                                            value=""
                                            disabled
                                            class="text-gray-500 dark:text-gray-400"
                                        >
                                            ሰራተኛ ይምረጡ
                                        </option>
                                        <option
                                            v-for="e in props.employees"
                                            :key="e.id"
                                            :value="e.id"
                                            class="py-2 text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-800"
                                        >
                                            {{ getEmployeeDisplayName(e) }}
                                        </option>
                                    </select>
                                    <p
                                        v-if="form.errors.employee_id"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.employee_id }}
                                    </p>
                                    <!-- Display selected employee name -->
                                    <p
                                        v-if="
                                            form.employee_id &&
                                            getSelectedEmployeeName()
                                        "
                                        class="text-xs text-green-600 dark:text-green-400 font-medium"
                                    >
                                        የተመረጠ: {{ getSelectedEmployeeName() }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="company_name">ድርጅት *</Label>
                                    <Input
                                        id="company_name"
                                        v-model="form.company_name"
                                        placeholder="ድርጅት ስም"
                                        :class="{
                                            'border-red-500':
                                                form.errors.company_name,
                                        }"
                                        class="w-full"
                                    />
                                    <p
                                        v-if="form.errors.company_name"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.company_name }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="position">የስራ ክፍል *</Label>
                                    <Input
                                        id="position"
                                        v-model="form.position"
                                        placeholder="የስራ ክፍል"
                                        :class="{
                                            'border-red-500':
                                                form.errors.position,
                                        }"
                                        class="w-full"
                                    />
                                    <p
                                        v-if="form.errors.position"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.position }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="start_date">የጀመሩበት ቀን *</Label>
                                    <Input
                                        id="start_date"
                                        type="date"
                                        v-model="form.start_date"
                                        :class="{
                                            'border-red-500':
                                                form.errors.start_date,
                                        }"
                                        class="w-full"
                                    />
                                    <p
                                        v-if="form.errors.start_date"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.start_date }}
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <Label for="end_date">የጨረሱበት ቀን *</Label>
                                    <Input
                                        id="end_date"
                                        type="date"
                                        v-model="form.end_date"
                                        :class="{
                                            'border-red-500':
                                                form.errors.end_date,
                                        }"
                                        class="w-full"
                                    />
                                    <p
                                        v-if="form.errors.end_date"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.end_date }}
                                    </p>
                                </div>

                                <div
                                    class="space-y-2 md:col-span-2 lg:col-span-1"
                                >
                                    <Label for="responsibilities"
                                        >የስራ ክፍል ኃላፊነት</Label
                                    >
                                    <textarea
                                        id="responsibilities"
                                        v-model="form.responsibilities"
                                        class="w-full rounded border px-3 py-2 text-sm"
                                        rows="4"
                                        placeholder="ሃላፊነቶቹን ግለጽ..."
                                    ></textarea>
                                    <p
                                        v-if="form.errors.responsibilities"
                                        class="text-sm text-red-600"
                                    >
                                        {{ form.errors.responsibilities }}
                                    </p>
                                    <p
                                        class="text-xs text-gray-500 dark:text-gray-400"
                                    >
                                        አማራጭ: የድርሻውን ኃላፊነቶች ይግለጹ.
                                    </p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                <!-- Form Actions -->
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
                            form.errors.employee_id ||
                            form.errors.company_name ||
                            form.errors.position
                        "
                    >
                        የስራ ልምድ ይመዝግቡ
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
