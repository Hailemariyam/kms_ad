<script setup lang="ts">
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";

import DeleteUser from "@/components/DeleteUser.vue";
import HeadingSmall from "@/components/HeadingSmall.vue";
import InputError from "@/components/InputError.vue";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import AppLayout from "@/layouts/AppLayout.vue";
import SettingsLayout from "@/layouts/settings/Layout.vue";
import { type BreadcrumbItem, type User } from "@/types";

interface Props {
    mustVerifyEmail: boolean;
    status?: string;
    user: User & {
        employee?: {
            id: number;
            first_name: string;
            last_name: string;
            full_name: string;
            position: string;
            department: string;
            phone: string;
            internal_extension: string | null;
            profile_picture: string | null;
            date_joined: string;
            linkedin: string | null;
            facebook: string | null;
            twitter: string | null;
            github: string | null;
            personal_website: string | null;
            languages: string | null;
            mentoring_interest: string | null;
            availability_for_sharing: boolean;
            email: string;
        };
    };
}

const props = defineProps<Props>();

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: "ፕሮፋይል መረጃ",
        href: "/settings/profile",
    },
];

interface PageProps extends Record<string, any> {
    auth: {
        user: User;
    };
}

const page = usePage<PageProps>();
const user = page.props.auth.user;

const form = useForm({
    first_name: props.user.employee?.first_name || "",
    last_name: props.user.employee?.last_name || "",
    email: props.user.employee?.email || props.user.email,
    phone: props.user.employee?.phone || "",
    internal_extension: props.user.employee?.internal_extension || "",
    linkedin: props.user.employee?.linkedin || "",
    facebook: props.user.employee?.facebook || "",
    twitter: props.user.employee?.twitter || "",
    github: props.user.employee?.github || "",
    personal_website: props.user.employee?.personal_website || "",
    languages: props.user.employee?.languages || "",
    mentoring_interest: props.user.employee?.mentoring_interest || "",
    availability_for_sharing:
        props.user.employee?.availability_for_sharing || false,
});

const submit = () => {
    form.patch(route("profile.update"), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head title="Profile settings" />

        <SettingsLayout>
            <div class="flex flex-col space-y-6">
                <HeadingSmall
                    title="የፕሮፋይል መረጃ"
                    description="የእርስዎን የግል መረጃ ያዘምኑ"
                />

                <!-- Display Employee Profile if available -->
                <div
                    v-if="props.user.employee"
                    class="mb-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg"
                >
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <img
                                v-if="props.user.employee.profile_picture"
                                :src="`/storage/${props.user.employee.profile_picture}`"
                                :alt="`${props.user.employee.full_name} Profile`"
                                class="h-16 w-16 rounded-full object-cover border-2 border-gray-200 shadow-sm"
                                @error="(e) => { (e.target as HTMLImageElement).style.display = 'none'; }"
                            />
                            <div
                                v-else
                                class="h-16 w-16 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-gray-200 shadow-sm"
                            >
                                <span
                                    class="text-gray-500 dark:text-gray-400 font-semibold text-lg"
                                >
                                    {{
                                        props.user.employee.first_name?.charAt(
                                            0
                                        )
                                    }}{{
                                        props.user.employee.last_name?.charAt(0)
                                    }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold">
                                {{ props.user.employee.full_name }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ props.user.employee.position }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-500">
                                {{ props.user.employee.department }}
                            </p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="grid gap-2">
                            <Label for="first_name">ስም *</Label>
                            <Input
                                id="first_name"
                                v-model="form.first_name"
                                required
                                autocomplete="given-name"
                                placeholder="ስም"
                            />
                            <InputError :message="form.errors.first_name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="last_name">የአባት ስም *</Label>
                            <Input
                                id="last_name"
                                v-model="form.last_name"
                                required
                                autocomplete="family-name"
                                placeholder="የአባት ስም"
                            />
                            <InputError :message="form.errors.last_name" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">ኢሜይል አድራሻ *</Label>
                        <Input
                            id="email"
                            type="email"
                            v-model="form.email"
                            required
                            autocomplete="email"
                            placeholder="ኢሜይል አድራሻ"
                        />
                        <InputError :message="form.errors.email" />
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="grid gap-2">
                            <Label for="phone">ስልክ ቁጥር</Label>
                            <Input
                                id="phone"
                                v-model="form.phone"
                                autocomplete="tel"
                                placeholder="ስልክ ቁጥር"
                            />
                            <InputError :message="form.errors.phone" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="internal_extension"
                                >Internal Extension</Label
                            >
                            <Input
                                id="internal_extension"
                                v-model="form.internal_extension"
                                placeholder="Internal extension"
                            />
                            <InputError
                                :message="form.errors.internal_extension"
                            />
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium">Social Links</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="grid gap-2">
                                <Label for="linkedin">LinkedIn</Label>
                                <Input
                                    id="linkedin"
                                    v-model="form.linkedin"
                                    placeholder="LinkedIn URL"
                                />
                                <InputError :message="form.errors.linkedin" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="facebook">Facebook</Label>
                                <Input
                                    id="facebook"
                                    v-model="form.facebook"
                                    placeholder="Facebook URL"
                                />
                                <InputError :message="form.errors.facebook" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="twitter">Twitter</Label>
                                <Input
                                    id="twitter"
                                    v-model="form.twitter"
                                    placeholder="Twitter URL"
                                />
                                <InputError :message="form.errors.twitter" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="github">GitHub</Label>
                                <Input
                                    id="github"
                                    v-model="form.github"
                                    placeholder="GitHub URL"
                                />
                                <InputError :message="form.errors.github" />
                            </div>

                            <div class="grid gap-2 md:col-span-2">
                                <Label for="personal_website">የግል ድረ-ገጽ</Label>
                                <Input
                                    id="personal_website"
                                    v-model="form.personal_website"
                                    placeholder="Personal website URL"
                                />
                                <InputError
                                    :message="form.errors.personal_website"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-medium">ተጨማሪ መረጃ</h3>
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="languages">ቋንቋዎች</Label>
                                <Input
                                    id="languages"
                                    v-model="form.languages"
                                    placeholder="Languages you speak"
                                />
                                <InputError :message="form.errors.languages" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="mentoring_interest"
                                    >የማስተማር ፍላጎት</Label
                                >
                                <Textarea
                                    id="mentoring_interest"
                                    v-model="form.mentoring_interest"
                                    placeholder="Your mentoring interests and expertise areas"
                                    rows="3"
                                />
                                <InputError
                                    :message="form.errors.mentoring_interest"
                                />
                            </div>

                            <div class="flex items-center space-x-2">
                                <input
                                    id="availability_for_sharing"
                                    type="checkbox"
                                    v-model="form.availability_for_sharing"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                />
                                <Label for="availability_for_sharing"
                                    >እውቀትዎን ለማካፈል ፍላጎት አለዎት</Label
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Email Verification Notice -->
                    <div
                        v-if="
                            props.mustVerifyEmail &&
                            !props.user.email_verified_at
                        "
                    >
                        <p class="text-sm text-muted-foreground">
                            ኢሜይል አድራሻዎ ያልተረጋገጠ ነው።
                            <Link
                                :href="route('verification.send')"
                                method="post"
                                as="button"
                                class="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                            >
                                የማረጋገጫ ኢሜይል እንደገና ይላኩ
                            </Link>
                        </p>

                        <div
                            v-if="props.status === 'verification-link-sent'"
                            class="mt-2 text-sm font-medium text-green-600"
                        >
                            አዲስ የማረጋገጫ ሊንክ ወደ ኢሜይል አድራሻዎ ተልኳል።
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <Button :disabled="form.processing">ቀይር</Button>

                        <Transition
                            enter-active-class="transition ease-in-out"
                            enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out"
                            leave-to-class="opacity-0"
                        >
                            <p
                                v-show="form.recentlySuccessful"
                                class="text-sm text-neutral-600"
                            >
                                Saved.
                            </p>
                        </Transition>
                    </div>
                </form>
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
