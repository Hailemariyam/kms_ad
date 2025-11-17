<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { ArrowLeft, Star, Upload } from "lucide-vue-next";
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
import { ref } from "vue";
import {
    Tabs,
    TabsContent,
    TabsList,
    TabsTrigger,
} from "../../components/ui/tabs";
import { Textarea } from "../../components/ui/textarea";
import { Trash2, Plus } from "lucide-vue-next";

interface Department {
    id: number;
    name: string;
    description: string;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
}

const props = defineProps<{
    departments: Department[];
}>();

const breadcrumbs = [
    { title: "Employees", href: route("employees.index") },
    { title: "ይመዝግቡ", href: "" },
];

const imagePreview = ref<string | null>(null);
const imageInputRef = ref<HTMLInputElement | null>(null);
const imageError = ref<string | null>(null);

const proficiencyLevels = ["Beginner", "Intermediate", "Advanced", "Expert"];
const documentTypes = [
    "Article",
    "Blog",
    "Tutorial",
    "Guide",
    "Documentation",
    "Presentation",
    "Video",
    "Template",
    "Research",
    "Best Practices",
    "Case Study",
    "White Paper",
    "Other",
];

const form = useForm<{
    first_name: string;
    last_name: string;
    position: string;
    department_id: string | number;
    email: string;
    phone: string;
    internal_extension: string;
    profile_picture: string;
    date_joined: string;
    linkedin: string;
    facebook: string;
    twitter: string;
    github: string;
    personal_website: string;
    languages: string;
    mentoring_interest: string;
    availability_for_sharing: boolean;
    profile_picture_file: File | null;

    // Updated fields for simplified structure
    employee_skills: Array<{
        skill_name: string; // Changed from skill_id to skill_name
        proficiency_level: string;
        endorsements_count: number;
    }>;
    experiences: Array<{
        job_title: string;
        company: string;
        start_date: string;
        end_date: string;
        responsibilities: string;
    }>;
    achievements: Array<{
        title: string;
        description: string;
        date_achieved: string;
    }>;
    education: Array<{
        field_of_study: string;
        institution: string;
        graduation_year: string;
    }>;
    certifications: Array<{
        certification_name: string;
        issuing_organization: string;
        issue_date: string;
        image: File | null;
    }>;
    endorsements: Array<{
        skill_name: string; // Changed from skill_id to skill_name
        endorsed_by: string;
        endorsement_date: string;
        endorsement_message: string; // Add message field
    }>;
    knowledge_sharing: Array<{
        document_title: string;
        document_type: string;
        link: string;
        date_shared: string;
    }>;
    projects: Array<{
        project_name: string;
        description: string;
        role: string;
        start_date: string;
        end_date: string;
        outcome: string;
    }>;
}>({
    first_name: "",
    last_name: "",
    position: "",
    department_id: "",
    email: "",
    phone: "",
    internal_extension: "",
    profile_picture: "",
    date_joined: "",
    linkedin: "",
    facebook: "",
    twitter: "",
    github: "",
    personal_website: "",
    languages: "",
    mentoring_interest: "",
    availability_for_sharing: false,
    profile_picture_file: null,

    // Updated array initialization
    employee_skills: [],
    experiences: [],
    achievements: [],
    education: [],
    certifications: [],
    endorsements: [],
    knowledge_sharing: [],
    projects: [],
});

const employeeSchema = z.object({
    first_name: z.string().min(1, "ስም ያስገቡ").max(255),
    last_name: z.string().min(1, "የአባት ስም ያስገቡ").max(255),
    position: z.string().min(1, "የሥራ ሃላፊነት ያስገቡ").max(255),
    department_id: z.union([z.string(), z.number()]).optional(),
    email: z.string().email("የተሳሳተ ኢሜል").max(255),
    phone: z.string().max(255).optional(),
    internal_extension: z.string().max(255).optional(),
    profile_picture: z.string().max(500).optional(),
    profile_picture_file: z.any().optional(),
    date_joined: z.string().optional(),
    linkedin: z.string().max(255).optional(),
    facebook: z.string().max(255).optional(),
    twitter: z.string().max(255).optional(),
    github: z.string().max(255).optional(),
    personal_website: z.string().max(255).optional(),
    languages: z.string().max(255).optional(),
    mentoring_interest: z.string().max(5000).optional(),
    availability_for_sharing: z.boolean(),

    // Enhanced validation for array fields - make them stricter when items exist
    employee_skills: z
        .array(
            z.object({
                skill_name: z.string().min(1, "ክህሎት ስም ያስገቡ").max(255),
                proficiency_level: z
                    .enum(["Beginner", "Intermediate", "Advanced", "Expert"], {
                        errorMap: () => ({ message: "ደረጃ ይምረጡ" }),
                    })
                    .optional(),
                endorsements_count: z
                    .number()
                    .min(0, "ማረጋገጫዎች 0 ወይም ከዚያ በላይ መሆን አለበት")
                    .optional(),
            })
        )
        .optional()
        .refine((skills) => {
            // If skills array exists and has items, validate each item properly
            if (skills && skills.length > 0) {
                return skills.every(
                    (skill) =>
                        skill.skill_name && skill.skill_name.trim().length > 0
                );
            }
            return true;
        }, "ክህሎት ስም ያስገቡ"),

    experiences: z
        .array(
            z.object({
                job_title: z.string().min(1, "የስራ ሃላፊነት ያስገቡ").max(255),
                company: z.string().min(1, "ድርጅት ስም ያስገቡ").max(255),
                start_date: z.string().min(1, "የጀመረበት ቀን ያስገቡ"),
                end_date: z.string().optional(),
                responsibilities: z.string().max(5000).optional(),
            })
        )
        .optional()
        .refine((experiences) => {
            if (experiences && experiences.length > 0) {
                return experiences.every(
                    (exp) =>
                        exp.job_title &&
                        exp.job_title.trim().length > 0 &&
                        exp.company &&
                        exp.company.trim().length > 0 &&
                        exp.start_date &&
                        exp.start_date.trim().length > 0
                );
            }
            return true;
        }, "የስራ ልምድ መረጃ ሙሉ ያስገቡ"),

    achievements: z
        .array(
            z.object({
                title: z.string().min(1, "ስኬት ርዕስ ያስገቡ").max(255),
                description: z.string().max(5000).optional(),
                date_achieved: z.string().min(1, "ያገኘበት ቀን ያስገቡ"),
            })
        )
        .optional()
        .refine((achievements) => {
            if (achievements && achievements.length > 0) {
                return achievements.every(
                    (ach) =>
                        ach.title &&
                        ach.title.trim().length > 0 &&
                        ach.date_achieved &&
                        ach.date_achieved.trim().length > 0
                );
            }
            return true;
        }, "የስኬት መረጃ ሙሉ ያስገቡ"),

    education: z
        .array(
            z.object({
                field_of_study: z.string().min(1, "የትምህርት ዘርፍ ያስገቡ").max(255),
                institution: z.string().min(1, "ተቋም ያስገቡ").max(255),
                graduation_year: z.string().min(4, "የጨረሱበት ዓመት ያስገቡ").max(4),
            })
        )
        .optional()
        .refine((education) => {
            if (education && education.length > 0) {
                return education.every(
                    (edu) =>
                        edu.field_of_study &&
                        edu.field_of_study.trim().length > 0 &&
                        edu.institution &&
                        edu.institution.trim().length > 0 &&
                        edu.graduation_year &&
                        edu.graduation_year.trim().length === 4
                );
            }
            return true;
        }, "የትምህርት መረጃ ሙሉ ያስገቡ"),

    certifications: z
        .array(
            z.object({
                certification_name: z
                    .string()
                    .min(1, "ምስክር ወረቀት ስም ያስገቡ")
                    .max(255),
                issuing_organization: z
                    .string()
                    .min(1, "የሰጠው ድርጅት ያስገቡ")
                    .max(255),
                issue_date: z.string().min(1, "የተሰጠበት ቀን ያስገቡ"),
                image: z.any().optional(),
            })
        )
        .optional()
        .refine((certifications) => {
            if (certifications && certifications.length > 0) {
                return certifications.every(
                    (cert) =>
                        cert.certification_name &&
                        cert.certification_name.trim().length > 0 &&
                        cert.issuing_organization &&
                        cert.issuing_organization.trim().length > 0 &&
                        cert.issue_date &&
                        cert.issue_date.trim().length > 0
                );
            }
            return true;
        }, "የምስክር ወረቀት መረጃ ሙሉ ያስገቡ"),

    endorsements: z
        .array(
            z.object({
                skill_name: z.string().min(1, "ክህሎት ስም ያስገቡ").max(255),
                endorsed_by: z.string().min(1, "የማረጋገጫ ሰጪ ስም ያስገቡ").max(255),
                endorsement_date: z.string().optional(),
                endorsement_message: z.string().max(1000).optional(),
            })
        )
        .optional(),

    knowledge_sharing: z
        .array(
            z.object({
                document_title: z.string().min(1, "ሰነድ ርዕስ ያስገቡ").max(255),
                document_type: z.string().min(1, "ዓይነት ይምረጡ").max(255),
                link: z
                    .string()
                    .url("ትክክለኛ ድረ-ገጽ ያስገቡ")
                    .optional()
                    .or(z.literal("")),
                date_shared: z.string().min(1, "የተገኘበት ቀን ያስገቡ"),
            })
        )
        .optional()
        .refine((knowledge) => {
            if (knowledge && knowledge.length > 0) {
                return knowledge.every(
                    (know) =>
                        know.document_title &&
                        know.document_title.trim().length > 0 &&
                        know.document_type &&
                        know.document_type.trim().length > 0 &&
                        know.date_shared &&
                        know.date_shared.trim().length > 0
                );
            }
            return true;
        }, "የእውቀት መረጃ ሙሉ ያስገቡ"),

    projects: z
        .array(
            z.object({
                project_name: z.string().min(1, "ፕሮጀክት ርዕስ ያስገቡ").max(255),
                description: z.string().optional(),
                role: z.string().min(1, "ሚና ያስገቡ").max(255),
                start_date: z.string().min(1, "የጀመረበት ቀን ያስገቡ"),
                end_date: z.string().optional(),
                outcome: z.string().optional(),
            })
        )
        .optional()
        .refine((projects) => {
            if (projects && projects.length > 0) {
                return projects.every(
                    (proj) =>
                        proj.project_name &&
                        proj.project_name.trim().length > 0 &&
                        proj.role &&
                        proj.role.trim().length > 0 &&
                        proj.start_date &&
                        proj.start_date.trim().length > 0
                );
            }
            return true;
        }, "የፕሮጀክት መረጃ ሙሉ ያስገቡ"),
});

// Functions to add/remove dynamic entries
const addEmployeeSkill = () => {
    form.employee_skills.push({
        skill_name: "", // Changed from skill_id
        proficiency_level: "",
        endorsements_count: 0,
    });
};

const removeEmployeeSkill = (index: number) => {
    form.employee_skills.splice(index, 1);
};

const addExperience = () => {
    form.experiences.push({
        job_title: "",
        company: "",
        start_date: "",
        end_date: "",
        responsibilities: "", // Add responsibilities field
    });
};

const removeExperience = (index: number) => {
    form.experiences.splice(index, 1);
};

const addAchievement = () => {
    form.achievements.push({
        title: "",
        description: "",
        date_achieved: "",
    });
};

const removeAchievement = (index: number) => {
    form.achievements.splice(index, 1);
};

const addEducation = () => {
    form.education.push({
        field_of_study: "",
        institution: "",
        graduation_year: "",
    });
};

const removeEducation = (index: number) => {
    form.education.splice(index, 1);
};

const addCertification = () => {
    form.certifications.push({
        certification_name: "",
        issuing_organization: "",
        issue_date: "",
        image: null,
    });
};

const removeCertification = (index: number) => {
    form.certifications.splice(index, 1);
};

const addEndorsement = () => {
    form.endorsements.push({
        skill_name: "", // Changed from skill_id
        endorsed_by: "",
        endorsement_date: "",
        endorsement_message: "", // Add message field
    });
};

const removeEndorsement = (index: number) => {
    form.endorsements.splice(index, 1);
};

const addKnowledgeSharing = () => {
    form.knowledge_sharing.push({
        document_title: "",
        document_type: "",
        link: "",
        date_shared: "",
    });
};

const removeKnowledgeSharing = (index: number) => {
    form.knowledge_sharing.splice(index, 1);
};

const addProject = () => {
    form.projects.push({
        project_name: "",
        description: "",
        role: "",
        start_date: "",
        end_date: "",
        outcome: "",
    });
};

const removeProject = (index: number) => {
    form.projects.splice(index, 1);
};

function handleImageChange(e: Event) {
    const target = e.target as HTMLInputElement;
    imageError.value = null;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        if (!file.type.startsWith("image/")) {
            imageError.value = "የምስል ፋይሎች ብቻ ይቀበላሉ";
            form.profile_picture_file = null;
            imagePreview.value = null;
            return;
        }
        form.profile_picture_file = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        form.profile_picture_file = null;
        imagePreview.value = null;
    }
}

const handleSubmit = () => {
    // Clear previous errors
    form.errors = {};

    // Validate the form data
    const result = employeeSchema.safeParse(form.data());

    if (!result.success) {
        console.log("Validation errors:", result.error.issues);

        // Process validation errors and set them properly
        result.error.issues.forEach((err) => {
            const path = err.path.join(".");
            console.log(
                "Setting error for path:",
                path,
                "message:",
                err.message
            );
            form.errors[path as keyof typeof form.errors] = err.message;
        });

        // Log all errors to debug
        console.log("All form errors:", form.errors);
        return;
    }

    // Create FormData for comprehensive employee data
    const data = new FormData();
    Object.entries(form.data()).forEach(([key, value]) => {
        if (key === "profile_picture_file" && value instanceof File) {
            data.append("profile_picture", value);
        } else if (key.startsWith("certifications") && key.includes("image")) {
            // Handle certification images separately
            return;
        } else if (Array.isArray(value)) {
            data.append(key, JSON.stringify(value));
        } else if (
            key !== "profile_picture_file" &&
            key !== "profile_picture" &&
            value !== undefined &&
            value !== null
        ) {
            data.append(key, value as any);
        }
    });

    // Handle certification images
    form.certifications.forEach((cert, index) => {
        if (cert.image) {
            data.append(`certification_images[${index}]`, cert.image);
        }
    });

    form.post(route("employees.store"), {
        preserveScroll: true,
        onStart: () => {
            console.log("Create request started");
        },
        onSuccess: (page) => {
            console.log("Create successful:", page);
            // Show employee code in success message if available
            const props = page.props as any;
            if (props.flash?.success && props.employee_code) {
                // You can show a modal or alert with the employee code
                alert(
                    `Employee created successfully!\nEmployee Code: ${props.employee_code}\nCode has been sent to ${form.email}`
                );
            }
        },
        onError: (errors) => {
            console.error("Create failed:", errors);
        },
        onFinish: () => {
            console.log("Create request finished");
        },
    });
};

const handleCancel = () => {
    router.visit(route("employees.index"));
};
</script>

<template>
    <Head title="Create Employee" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-6xl space-y-6 p-4 sm:p-6 lg:p-8">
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
                            የሰራተኛ መረጃ ይጨምሩ
                        </h1>
                        <p
                            class="text-sm text-gray-600 sm:text-base dark:text-gray-400"
                        >
                            አዲስ ሰራተኛ ወደ ድርጅትዎ ይጨምሩ።
                        </p>
                    </div>
                </div>
            </div>

            <form
                @submit.prevent="handleSubmit"
                class="space-y-6"
                enctype="multipart/form-data"
            >
                <Tabs default-value="basic" class="w-full">
                    <TabsList class="grid w-full grid-cols-4 lg:grid-cols-9">
                        <TabsTrigger value="basic">መረጃ</TabsTrigger>
                        <TabsTrigger value="skills">ክህሎቶች</TabsTrigger>
                        <TabsTrigger value="experience">ልምድ</TabsTrigger>
                        <TabsTrigger value="achievements">ስኬቶች</TabsTrigger>
                        <TabsTrigger value="education">ትምህርት</TabsTrigger>
                        <TabsTrigger value="certifications"
                            >ምስክር ወረቀቶች</TabsTrigger
                        >
                        <TabsTrigger value="endorsements">ማረጋገጫዎች</TabsTrigger>
                        <TabsTrigger value="knowledge">እውቀት</TabsTrigger>
                        <TabsTrigger value="projects">ፕሮጀክቶች</TabsTrigger>
                    </TabsList>

                    <!-- Basic Information Tab -->
                    <TabsContent value="basic">
                        <Card>
                            <CardHeader>
                                <CardTitle class="flex items-center space-x-2">
                                    <Star class="h-5 w-5" />
                                    <span>የሰራተኛ መረጃ</span>
                                </CardTitle>
                                <CardDescription>
                                    አዲስ ሰራተኛ ዝርዝር ይጨምሩ።
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div
                                    class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6"
                                >
                                    <div class="space-y-2">
                                        <Label for="first_name">ስም *</Label>
                                        <Input
                                            id="first_name"
                                            v-model="form.first_name"
                                            placeholder="ስም"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.first_name,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.first_name"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.first_name }}
                                        </p>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="last_name">የአባት ስም *</Label>
                                        <Input
                                            id="last_name"
                                            v-model="form.last_name"
                                            placeholder="የአባት ስም"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.last_name,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.last_name"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.last_name }}
                                        </p>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="position"
                                            >የሥራ ሃላፊነት *</Label
                                        >
                                        <Input
                                            id="position"
                                            v-model="form.position"
                                            placeholder="የሥራ ሃላፊነት"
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
                                        <Label for="department_id"
                                            >የስራ ክፍል ስም</Label
                                        >
                                        <select
                                            id="department_id"
                                            v-model="form.department_id"
                                            :class="[
                                                'w-full rounded border px-3 py-2',
                                                form.errors.department_id
                                                    ? 'border-red-500'
                                                    : 'border-gray-300',
                                            ]"
                                        >
                                            <option value="">
                                                የስራ ክፍል ይምረጡ
                                            </option>
                                            <option
                                                v-for="department in props.departments"
                                                :key="department.id"
                                                :value="department.id"
                                            >
                                                {{ department.name }}
                                            </option>
                                        </select>
                                        <p
                                            v-if="form.errors.department_id"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.department_id }}
                                        </p>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="email">ኢሜይል *</Label>
                                        <Input
                                            id="email"
                                            v-model="form.email"
                                            placeholder="ኢሜይል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.email,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.email"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.email }}
                                        </p>
                                    </div>

                                    <div class="space-y-2">
                                        <Label for="phone">ስልክ *</Label>
                                        <Input
                                            id="phone"
                                            v-model="form.phone"
                                            placeholder="ስልክ"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.phone,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.phone"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.phone }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="internal_extension"
                                            >Internal Extension</Label
                                        >
                                        <Input
                                            id="internal_extension"
                                            v-model="form.internal_extension"
                                            placeholder="Internal extension"
                                            :class="{
                                                'border-red-500':
                                                    form.errors
                                                        .internal_extension,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="
                                                form.errors.internal_extension
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.internal_extension }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="date_joined"
                                            >የተመዘገበበት ቀን</Label
                                        >
                                        <Input
                                            id="date_joined"
                                            type="date"
                                            v-model="form.date_joined"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.date_joined,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.date_joined"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.date_joined }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="linkedin">ሊንክዲን</Label>
                                        <Input
                                            id="linkedin"
                                            v-model="form.linkedin"
                                            placeholder="ሊንክዲን ዩአርኤል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.linkedin,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.linkedin"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.linkedin }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="facebook">ፌስቡክ</Label>
                                        <Input
                                            id="facebook"
                                            v-model="form.facebook"
                                            placeholder="ፌስቡክ ዩአርኤል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.facebook,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.facebook"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.facebook }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="twitter">ትዊተር</Label>
                                        <Input
                                            id="twitter"
                                            v-model="form.twitter"
                                            placeholder="ትዊተር ዩአርኤል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.twitter,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.twitter"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.twitter }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="github">ጊትሁብ</Label>
                                        <Input
                                            id="github"
                                            v-model="form.github"
                                            placeholder="ጊትሁብ ዩአርኤል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.github,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.github"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.github }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="personal_website"
                                            >የግል ድረ-ገጽ</Label
                                        >
                                        <Input
                                            id="personal_website"
                                            v-model="form.personal_website"
                                            placeholder="የግል ድረ-ገጽ ዩአርኤል"
                                            :class="{
                                                'border-red-500':
                                                    form.errors
                                                        .personal_website,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.personal_website"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.personal_website }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="languages">ቋንቋዎች</Label>
                                        <Input
                                            id="languages"
                                            v-model="form.languages"
                                            placeholder="ቋንቋዎች"
                                            :class="{
                                                'border-red-500':
                                                    form.errors.languages,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="form.errors.languages"
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.languages }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="mentoring_interest"
                                            >የማስተማር ፍላጎት</Label
                                        >
                                        <Input
                                            id="mentoring_interest"
                                            v-model="form.mentoring_interest"
                                            placeholder="የማስተማር ፍላጎት"
                                            :class="{
                                                'border-red-500':
                                                    form.errors
                                                        .mentoring_interest,
                                            }"
                                            class="w-full"
                                        />
                                        <p
                                            v-if="
                                                form.errors.mentoring_interest
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{ form.errors.mentoring_interest }}
                                        </p>
                                    </div>
                                    <div class="space-y-2">
                                        <Label for="availability_for_sharing"
                                            >ማካፈል የሚችሉት</Label
                                        >
                                        <select
                                            id="availability_for_sharing"
                                            v-model="
                                                form.availability_for_sharing
                                            "
                                            :class="[
                                                'w-full rounded border px-3 py-2',
                                                form.errors
                                                    .availability_for_sharing
                                                    ? 'border-red-500'
                                                    : 'border-gray-300',
                                            ]"
                                        >
                                            <option :value="true">አዎ</option>
                                            <option :value="false">አይ</option>
                                        </select>
                                        <p
                                            v-if="
                                                form.errors
                                                    .availability_for_sharing
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{
                                                form.errors
                                                    .availability_for_sharing
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Profile Picture Upload Section - Moved to end with improved UI -->
                                <div
                                    class="mt-8 border-t pt-6 dark:border-gray-700"
                                >
                                    <div class="space-y-4">
                                        <Label
                                            for="profile_picture"
                                            class="text-lg font-medium"
                                            >የፕሮፋይል ምስል</Label
                                        >

                                        <!-- Drag and Drop Area -->
                                        <div
                                            @click="imageInputRef?.click()"
                                            @dragover.prevent
                                            @drop.prevent="handleImageChange"
                                            class="relative border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400 dark:hover:border-blue-500 transition-colors duration-200 bg-gray-50 dark:bg-gray-900 hover:bg-blue-50 dark:hover:bg-blue-950 min-h-[200px] flex flex-col items-center justify-center"
                                            :class="{
                                                'border-red-300 bg-red-50 dark:border-red-500 dark:bg-red-950':
                                                    imageError ||
                                                    form.errors
                                                        .profile_picture_file,
                                            }"
                                        >
                                            <input
                                                ref="imageInputRef"
                                                id="profile_picture"
                                                type="file"
                                                accept="image/*"
                                                @change="handleImageChange"
                                                class="hidden"
                                            />

                                            <!-- Current Image Preview -->
                                            <div
                                                v-if="imagePreview"
                                                class="mb-4"
                                            >
                                                <img
                                                    :src="imagePreview"
                                                    alt="Profile Preview"
                                                    class="w-32 h-32 rounded-full object-cover border-4 border-white dark:border-gray-800 shadow-lg"
                                                />
                                            </div>

                                            <!-- Upload Icon and Text -->
                                            <div class="space-y-2">
                                                <Upload
                                                    class="w-12 h-12 text-gray-400 dark:text-gray-500 mx-auto"
                                                />
                                                <div class="text-center">
                                                    <p
                                                        class="text-lg font-medium text-gray-700 dark:text-gray-100"
                                                    >
                                                        {{
                                                            imagePreview
                                                                ? " የፕሮፋይል ምስል ቀይር"
                                                                : " የፕሮፋይል ምስል አስገባ"
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-sm text-gray-500 dark:text-gray-400 mt-1"
                                                    >
                                                        ምስልን እዚህ ይጎትቱ እና ይጣሉ፣
                                                        ወይም ለመምረጥ ጠቅ ያድርጉ።
                                                    </p>
                                                    <p
                                                        class="text-xs text-gray-400 dark:text-gray-500 mt-1"
                                                    >
                                                        ማስገባት የሚቻለው: JPG, PNG,
                                                        GIF, SVG (ከ 2MB ያልበለጠ)
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Error Messages -->
                                        <p
                                            v-if="
                                                imageError ||
                                                form.errors.profile_picture_file
                                            "
                                            class="text-sm text-red-600 dark:text-red-400"
                                        >
                                            {{
                                                imageError ||
                                                form.errors.profile_picture_file
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Skills Tab - Updated -->
                    <TabsContent value="skills">
                        <Card>
                            <CardHeader>
                                <CardTitle>ክህሎቶች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ክህሎቶች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEmployeeSkill"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ክህሎት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            skill, index
                                        ) in form.employee_skills"
                                        :key="index"
                                        class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border rounded-lg"
                                    >
                                        <div class="space-y-2">
                                            <Label>ክህሎት ስም *</Label>
                                            <Input
                                                v-model="skill.skill_name"
                                                placeholder="ክህሎት ስም ያስገቡ (ምሳሌ: Laravel, Vue.js, Project Management)"
                                                :maxlength="255"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `employee_skills.${index}.skill_name`
                                                        ],
                                                }"
                                                class="w-full"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `employee_skills.${index}.skill_name`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `employee_skills.${index}.skill_name`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ደረጃ</Label>
                                            <select
                                                v-model="
                                                    skill.proficiency_level
                                                "
                                                :class="[
                                                    'w-full rounded border px-3 py-2',
                                                    form.errors[
                                                        `employee_skills.${index}.proficiency_level`
                                                    ]
                                                        ? 'border-red-500'
                                                        : 'border-gray-300',
                                                ]"
                                            >
                                                <option value="">
                                                    ደረጃ ይምረጡ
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
                                                v-if="
                                                    form.errors[
                                                        `employee_skills.${index}.proficiency_level`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `employee_skills.${index}.proficiency_level`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ማረጋገጫዎች</Label>
                                            <Input
                                                type="number"
                                                v-model.number="
                                                    skill.endorsements_count
                                                "
                                                min="0"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `employee_skills.${index}.endorsements_count`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `employee_skills.${index}.endorsements_count`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `employee_skills.${index}.endorsements_count`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="flex items-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="
                                                    removeEmployeeSkill(index)
                                                "
                                            >
                                                <Trash2 class="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Experience Tab -->
                    <TabsContent value="experience">
                        <Card>
                            <CardHeader>
                                <CardTitle>የስራ ልምድ</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ቀደምት የስራ ልምዶች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addExperience"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ልምድ ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(exp, index) in form.experiences"
                                        :key="index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>የስራ ክፍል</Label>
                                                <Input
                                                    v-model="exp.job_title"
                                                    placeholder="የስራ ሃላፊነት"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `experiences.${index}.job_title`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `experiences.${index}.job_title`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `experiences.${index}.job_title`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>ድርጅት ስም</Label>
                                                <Input
                                                    v-model="exp.company"
                                                    placeholder="ድርጅት ስም"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `experiences.${index}.company`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `experiences.${index}.company`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `experiences.${index}.company`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>የጀመረበት ቀን</Label>
                                                <Input
                                                    type="date"
                                                    v-model="exp.start_date"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `experiences.${index}.start_date`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `experiences.${index}.start_date`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `experiences.${index}.start_date`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>ያበቃበት ቀን</Label>
                                                <Input
                                                    type="date"
                                                    v-model="exp.end_date"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `experiences.${index}.end_date`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `experiences.${index}.end_date`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `experiences.${index}.end_date`
                                                        ]
                                                    }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>የስራ ክፍል ኃላፊነት</Label>
                                            <Textarea
                                                v-model="exp.responsibilities"
                                                rows="3"
                                                placeholder="ሃላፊነቶቹን ግለጽ..."
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `experiences.${index}.responsibilities`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `experiences.${index}.responsibilities`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `experiences.${index}.responsibilities`
                                                    ]
                                                }}
                                            </p>
                                        </div>
                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="removeExperience(index)"
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Achievements Tab -->
                    <TabsContent value="achievements">
                        <Card>
                            <CardHeader>
                                <CardTitle>ስኬቶች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ስኬቶች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addAchievement"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ስኬት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            achievement, index
                                        ) in form.achievements"
                                        :key="index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>ስኬት ርዕስ</Label>
                                                <Input
                                                    v-model="achievement.title"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `achievements.${index}.title`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `achievements.${index}.title`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `achievements.${index}.title`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>ያገኘበት ቀን</Label>
                                                <Input
                                                    type="date"
                                                    v-model="
                                                        achievement.date_achieved
                                                    "
                                                    :max="
                                                        new Date()
                                                            .toISOString()
                                                            .split('T')[0]
                                                    "
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `achievements.${index}.date_achieved`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `achievements.${index}.date_achieved`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `achievements.${index}.date_achieved`
                                                        ]
                                                    }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>መግለጫ</Label>
                                            <Textarea
                                                v-model="
                                                    achievement.description
                                                "
                                                rows="3"
                                            />
                                        </div>
                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="
                                                    removeAchievement(index)
                                                "
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Education Tab -->
                    <TabsContent value="education">
                        <Card>
                            <CardHeader>
                                <CardTitle>ትምህርት</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን የትምህርት ዳራ ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEducation"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ትምህርት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(edu, index) in form.education"
                                        :key="index"
                                        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border rounded-lg"
                                    >
                                        <div class="space-y-2">
                                            <Label>የትምህርት ዘርፍ</Label>
                                            <Input
                                                v-model="edu.field_of_study"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `education.${index}.field_of_study`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `education.${index}.field_of_study`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `education.${index}.field_of_study`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ተቋም</Label>
                                            <Input
                                                v-model="edu.institution"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `education.${index}.institution`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `education.${index}.institution`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `education.${index}.institution`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>የጨረሱበት ዓመት</Label>
                                            <Input
                                                v-model="edu.graduation_year"
                                                placeholder="YYYY"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `education.${index}.graduation_year`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `education.${index}.graduation_year`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `education.${index}.graduation_year`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div
                                            class="md:col-span-3 flex justify-end"
                                        >
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="removeEducation(index)"
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Certifications Tab -->
                    <TabsContent value="certifications">
                        <Card>
                            <CardHeader>
                                <CardTitle>ምስክር ወረቀቶች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ምስክር ወረቀቶች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addCertification"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ምስክር ወረቀት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            cert, index
                                        ) in form.certifications"
                                        :key="index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-3 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>ምስክር ወረቀት ስም</Label>
                                                <Input
                                                    v-model="
                                                        cert.certification_name
                                                    "
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `certifications.${index}.certification_name`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `certifications.${index}.certification_name`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `certifications.${index}.certification_name`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>የሰጠው ድርጅት</Label>
                                                <Input
                                                    v-model="
                                                        cert.issuing_organization
                                                    "
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `certifications.${index}.issuing_organization`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `certifications.${index}.issuing_organization`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `certifications.${index}.issuing_organization`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>የተሰጠበት ቀን</Label>
                                                <Input
                                                    type="date"
                                                    v-model="cert.issue_date"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `certifications.${index}.issue_date`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `certifications.${index}.issue_date`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `certifications.${index}.issue_date`
                                                        ]
                                                    }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ምስል</Label>
                                            <input
                                                type="file"
                                                accept="image/*"
                                                @change="(e) => {
                                                const target = e.target as HTMLInputElement;
                                                if (target.files && target.files[0]) {
                                                    cert.image = target.files[0];
                                                }
                                            }"
                                                class="w-full"
                                            />
                                        </div>
                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="
                                                    removeCertification(index)
                                                "
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Endorsements Tab - Updated -->
                    <TabsContent value="endorsements">
                        <Card>
                            <CardHeader>
                                <CardTitle>ማረጋገጫዎች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ማረጋገጫዎች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEndorsement"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ማረጋገጫ ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            endorsement, index
                                        ) in form.endorsements"
                                        :key="index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-3 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>ክህሎት ስም *</Label>
                                                <Input
                                                    v-model="
                                                        endorsement.skill_name
                                                    "
                                                    placeholder="ክህሎት ስም ያስገቡ (ምሳሌ: Laravel, Vue.js, Project Management)"
                                                    :maxlength="255"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `endorsements.${index}.skill_name`
                                                            ],
                                                    }"
                                                    class="w-full"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `endorsements.${index}.skill_name`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `endorsements.${index}.skill_name`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>የማረጋገጫ ሰጪ ስም *</Label>
                                                <Input
                                                    v-model="
                                                        endorsement.endorsed_by
                                                    "
                                                    placeholder="የማረጋገጫ ሰጪ ሙሉ ስም"
                                                    :maxlength="255"
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `endorsements.${index}.endorsed_by`
                                                            ],
                                                    }"
                                                    class="w-full"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `endorsements.${index}.endorsed_by`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `endorsements.${index}.endorsed_by`
                                                        ]
                                                    }}
                                                </p>
                                            </div>

                                            <div class="space-y-2">
                                                <Label>የተሰጠበት ቀን</Label>
                                                <Input
                                                    type="date"
                                                    v-model="
                                                        endorsement.endorsement_date
                                                    "
                                                    :max="
                                                        new Date()
                                                            .toISOString()
                                                            .split('T')[0]
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div class="space-y-2">
                                            <Label>ተጨማሪ መግለጫ (አማራጭ)</Label>
                                            <Textarea
                                                v-model="
                                                    endorsement.endorsement_message
                                                "
                                                placeholder="ስለ ክህሎቱ ተጨማሪ መረጃ ወይም ግምገማ..."
                                                rows="3"
                                                :maxlength="1000"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `endorsements.${index}.endorsement_message`
                                                        ],
                                                }"
                                                class="w-full"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `endorsements.${index}.endorsement_message`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `endorsements.${index}.endorsement_message`
                                                    ]
                                                }}
                                            </p>
                                        </div>
                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="
                                                    removeEndorsement(index)
                                                "
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Knowledge Sharing Tab -->
                    <TabsContent value="knowledge">
                        <Card>
                            <CardHeader>
                                <CardTitle>እውቀት</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን እውቀት ዝርዝር ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addKnowledgeSharing"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    እውቀት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            knowledge, index
                                        ) in form.knowledge_sharing"
                                        :key="index"
                                        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border rounded-lg"
                                    >
                                        <div class="space-y-2">
                                            <Label>ሰነድ ርዕስ</Label>
                                            <Input
                                                v-model="
                                                    knowledge.document_title
                                                "
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `knowledge_sharing.${index}.document_title`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `knowledge_sharing.${index}.document_title`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `knowledge_sharing.${index}.document_title`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ዓይነት</Label>
                                            <select
                                                v-model="
                                                    knowledge.document_type
                                                "
                                                :class="[
                                                    'w-full rounded border px-3 py-2',
                                                    form.errors[
                                                        `knowledge_sharing.${index}.document_type`
                                                    ]
                                                        ? 'border-red-500'
                                                        : 'border-gray-300',
                                                ]"
                                            >
                                                <option value="">
                                                    ዓይነት ይምረጡ
                                                </option>
                                                <option
                                                    v-for="type in documentTypes"
                                                    :key="type"
                                                    :value="type"
                                                >
                                                    {{ type }}
                                                </option>
                                            </select>
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `knowledge_sharing.${index}.document_type`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `knowledge_sharing.${index}.document_type`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ድረ-ገጽ/ማገናኛ</Label>
                                            <Input
                                                v-model="knowledge.link"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `knowledge_sharing.${index}.link`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `knowledge_sharing.${index}.link`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `knowledge_sharing.${index}.link`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>የተገኘበት ቀን</Label>
                                            <Input
                                                type="date"
                                                v-model="knowledge.date_shared"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `knowledge_sharing.${index}.date_shared`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `knowledge_sharing.${index}.date_shared`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `knowledge_sharing.${index}.date_shared`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="
                                                    removeKnowledgeSharing(
                                                        index
                                                    )
                                                "
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>

                    <!-- Projects Tab -->
                    <TabsContent value="projects">
                        <Card>
                            <CardHeader>
                                <CardTitle>ፕሮጀክቶች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ፕሮጀክቶች ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addProject"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    ፕሮጀክት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            project, index
                                        ) in form.projects"
                                        :key="index"
                                        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border rounded-lg"
                                    >
                                        <div class="space-y-2">
                                            <Label>ፕሮጀክት ርዕስ</Label>
                                            <Input
                                                v-model="project.project_name"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.project_name`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.project_name`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.project_name`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ሚና</Label>
                                            <Input
                                                v-model="project.role"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.role`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.role`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.role`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>የጀመረበት ቀን</Label>
                                            <Input
                                                type="date"
                                                v-model="project.start_date"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.start_date`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.start_date`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.start_date`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ያበቃበት ቀን</Label>
                                            <Input
                                                type="date"
                                                v-model="project.end_date"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.end_date`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.end_date`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.end_date`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>መግለጫ</Label>
                                            <Textarea
                                                v-model="project.description"
                                                rows="3"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.description`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.description`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.description`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="space-y-2">
                                            <Label>ውጤት</Label>
                                            <Input
                                                v-model="project.outcome"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `projects.${index}.outcome`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `projects.${index}.outcome`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `projects.${index}.outcome`
                                                    ]
                                                }}
                                            </p>
                                        </div>

                                        <div class="flex justify-end">
                                            <Button
                                                type="button"
                                                variant="destructive"
                                                @click="removeProject(index)"
                                            >
                                                <Trash2 class="h-4 w-4 mr-2" />
                                                አስወግድ
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    </TabsContent>
                </Tabs>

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
                    >
                        ይመዝግቡ
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
