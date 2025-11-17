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

interface Skill {
    id: number;
    skill_name: string;
}

const props = defineProps<{
    employee: {
        id: number;
        first_name: string;
        last_name: string;
        position: string;
        department: string | null;
        department_id?: number | null;
        email: string;
        phone: string;
        internal_extension: string;
        profile_picture: string | null;
        date_joined: string | null;
        linkedin: string | null;
        facebook: string | null;
        twitter: string | null;
        github: string | null;
        personal_website: string | null;
        languages: string | null;
        mentoring_interest: string | null;
        availability_for_sharing: boolean;
        // Updated related data structures to match simplified approach
        employee_skills?: Array<{
            id?: number;
            skill_name: string; // Changed from skill_id
            proficiency_level: string;
            endorsements_count: number;
        }>;
        experiences?: Array<{
            id?: number;
            job_title: string;
            company: string;
            start_date: string;
            end_date: string;
            description: string;
            responsibilities: string;
        }>;
        achievements?: Array<{
            id?: number;
            title: string;
            description: string;
            date_achieved: string;
        }>;
        education?: Array<{
            id?: number;
            field_of_study: string;
            institution: string;
            graduation_year: string;
        }>;
        certifications?: Array<{
            id?: number;
            certification_name: string;
            issuing_organization: string;
            issue_date: string;
            image: File | null;
            existing_image?: string;
        }>;
        endorsements?: Array<{
            id?: number;
            skill_name: string; // Changed from skill_id
            endorsed_by: string;
            endorsement_date: string;
            endorsement_message?: string; // Add message field
        }>;
        knowledge_sharing?: Array<{
            id?: number;
            document_title: string;
            document_type: string;
            link: string;
            date_shared: string;
        }>;
        projects?: Array<{
            id?: number;
            project_name: string;
            description: string;
            role: string;
            start_date: string;
            end_date: string;
            outcome: string;
        }>;
    };
    departments: Department[];
}>();

const breadcrumbs = [
    { title: "Employees", href: route("employees.index") },
    { title: "ያስተካክሉ", href: "" },
];

const imagePreview = ref<string | null>(
    props.employee.profile_picture
        ? `/storage/${props.employee.profile_picture}`
        : null
);
const imageInputRef = ref<HTMLInputElement | null>(null);
const imageError = ref<string | null>(null);
const shouldDeleteProfilePicture = ref(false); // Add this flag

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

// Add helper function to format date
const formatDateForInput = (dateString: string | null | undefined): string => {
    if (!dateString) return "";

    try {
        // Handle ISO date format (2025-11-15T00:00:00.000000Z)
        const date = new Date(dateString);

        // Check if date is valid
        if (isNaN(date.getTime())) return "";

        // Format to YYYY-MM-DD for HTML date input
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, "0");
        const day = String(date.getDate()).padStart(2, "0");

        return `${year}-${month}-${day}`;
    } catch (error) {
        console.error("Date formatting error:", error);
        return "";
    }
};

const form = useForm<{
    first_name: string;
    last_name: string;
    position: string;
    department_id: string | number;
    email: string;
    phone: string;
    internal_extension: string;
    profile_picture: File | null;
    date_joined: string;
    linkedin: string;
    facebook: string;
    twitter: string;
    github: string;
    personal_website: string;
    languages: string;
    mentoring_interest: string;
    availability_for_sharing: boolean;
    // Related data for comprehensive editing
    employee_skills: Array<{
        id?: number;
        skill_name: string; // Changed from skill_id
        proficiency_level: string;
        endorsements_count: number;
    }>;
    experiences: Array<{
        id?: number;
        job_title: string;
        company: string;
        start_date: string;
        end_date: string;
        responsibilities: string;
    }>;
    achievements: Array<{
        id?: number;
        title: string;
        description: string;
        date_achieved: string;
    }>;
    education: Array<{
        id?: number;
        field_of_study: string;
        institution: string;
        graduation_year: string;
    }>;
    certifications: Array<{
        id?: number;
        certification_name: string;
        issuing_organization: string;
        issue_date: string;
        image: File | null;
        existing_image?: string;
    }>;
    endorsements: Array<{
        id?: number;
        skill_name: string; // Changed from skill_id
        endorsed_by: string;
        endorsement_date: string;
        endorsement_message: string; // Add message field
    }>;
    knowledge_sharing: Array<{
        id?: number;
        document_title: string;
        document_type: string;
        link: string;
        date_shared: string;
    }>;
    projects: Array<{
        id?: number;
        project_name: string;
        description: string;
        role: string;
        start_date: string;
        end_date: string;
        outcome: string;
    }>;
}>({
    first_name: props.employee.first_name ?? "",
    last_name: props.employee.last_name ?? "",
    position: props.employee.position ?? "",
    department_id: props.employee.department_id ?? "",
    email: props.employee.email ?? "",
    phone: props.employee.phone ?? "",
    internal_extension: props.employee.internal_extension ?? "",
    profile_picture: null,
    date_joined: props.employee.date_joined ?? "",
    linkedin: props.employee.linkedin ?? "",
    facebook: props.employee.facebook ?? "",
    twitter: props.employee.twitter ?? "",
    github: props.employee.github ?? "",
    personal_website: props.employee.personal_website ?? "",
    languages: props.employee.languages ?? "",
    mentoring_interest: props.employee.mentoring_interest ?? "",
    availability_for_sharing: props.employee.availability_for_sharing ?? false,

    // Initialize with existing related data
    employee_skills:
        props.employee.employee_skills?.map((skill) => ({
            id: skill.id,
            skill_name: skill.skill_name || "", // Use skill_name directly
            proficiency_level: skill.proficiency_level,
            endorsements_count: skill.endorsements_count,
        })) || [],
    experiences:
        props.employee.experiences?.map((exp) => ({
            id: exp.id,
            job_title: exp.job_title || "",
            company: exp.company || "",
            start_date: formatDateForInput(exp.start_date),
            end_date: formatDateForInput(exp.end_date),
            responsibilities: exp.responsibilities || "",
        })) || [],
    achievements:
        props.employee.achievements?.map((achievement) => ({
            id: achievement.id,
            title: achievement.title || "",
            description: achievement.description || "",
            date_achieved: formatDateForInput(achievement.date_achieved),
        })) || [],
    education:
        props.employee.education?.map((edu) => ({
            id: edu.id,
            field_of_study: edu.field_of_study || "",
            institution: edu.institution || "",
            graduation_year: edu.graduation_year || "",
        })) || [],
    certifications:
        props.employee.certifications?.map((cert) => ({
            id: cert.id,
            certification_name: cert.certification_name || "",
            issuing_organization: cert.issuing_organization || "",
            issue_date: formatDateForInput(cert.issue_date),
            image: null,
            existing_image: cert.existing_image || "",
        })) || [],
    endorsements:
        props.employee.endorsements?.map((endorsement) => ({
            id: endorsement.id,
            skill_name: endorsement.skill_name || "", // Use skill_name directly
            endorsed_by: endorsement.endorsed_by || "",
            endorsement_date: formatDateForInput(endorsement.endorsement_date),
            endorsement_message: endorsement.endorsement_message || "", // Add message field
        })) || [],
    knowledge_sharing:
        props.employee.knowledge_sharing?.map((knowledge) => ({
            id: knowledge.id,
            document_title: knowledge.document_title || "",
            document_type: knowledge.document_type || "",
            link: knowledge.link || "",
            date_shared: formatDateForInput(knowledge.date_shared), // Fix: Format the date properly
        })) || [],
    projects:
        props.employee.projects?.map((project) => ({
            id: project.id,
            project_name: project.project_name || "",
            description: project.description || "",
            role: project.role || "",
            start_date: formatDateForInput(project.start_date),
            end_date: formatDateForInput(project.end_date),
            outcome: project.outcome || "",
        })) || [],
});

// Enhanced validation schema matching the StoreEmployeeRequest
const employeeSchema = z.object({
    first_name: z.string().min(1, "ስም ያስገቡ").max(255),
    last_name: z.string().min(1, "የአባት ስም ያስገቡ").max(255),
    position: z.string().min(1, "የሥራ ሃላፊነት ያስገቡ").max(255),
    department_id: z.union([z.string(), z.number()]).optional(),
    email: z.string().email("የተሳሳተ ኢሜል").max(255),
    phone: z.string().max(255).optional(),
    internal_extension: z.string().max(255).optional(),
    profile_picture: z.instanceof(File).nullable().optional(),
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
                id: z.number().optional(),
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
                id: z.number().optional(),
                job_title: z.string().min(1, "የስራ ሃላፊነት ያስገቡ").max(255),
                company: z.string().min(1, "ድርጅት ስም ያስገቡ").max(255),
                start_date: z.string().min(1, "የጀመረበት ቀን ያስገቡ"),
                end_date: z.string().min(1, "የጨረሰበት ቀን ያስገቡ"),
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
                id: z.number().optional(),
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
                id: z.number().optional(),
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
                id: z.number().optional(),
                certification_name: z
                    .string()
                    .min(1, "ምስክር ወረቀት ስም ያስገቡ")
                    .max(255),
                issuing_organization: z
                    .string()
                    .min(1, "የሰጠው ድርጅት ያስገቡ")
                    .max(255),
                issue_date: z.string().min(1, "የተሰጠበት ቀን ያስገቡ"),
                image: z.instanceof(File).nullable().optional(),
                existing_image: z.string().optional(),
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
                id: z.number().optional(),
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
                id: z.number().optional(),
                document_title: z.string().min(1, "ሰነድ ርዕስ ያስገቡ").max(255),
                document_type: z.string().min(1, "ዓይነት ይምረጡ").max(255),
                link: z
                    .string()
                    .url("ትክክለኛ ድረ-ገጽ ያስገቡ")
                    .optional()
                    .or(z.literal("")),
                date_shared: z.string().min(1, "የተገኙበት ቀን ያስገቡ"),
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
                id: z.number().optional(),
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

// Functions to add new items (same as Create page)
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
        responsibilities: "",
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
        existing_image: "",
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
    shouldDeleteProfilePicture.value = false; // Reset delete flag

    if (target.files && target.files[0]) {
        const file = target.files[0];
        if (!file.type.startsWith("image/")) {
            imageError.value = "የምስል ፋይሎች ብቻ ይቀበላሉ";
            form.profile_picture = null;
            imagePreview.value = null;
            return;
        }
        form.profile_picture = file;
        const reader = new FileReader();
        reader.onload = (ev) => {
            imagePreview.value = ev.target?.result as string;
        };
        reader.readAsDataURL(file);
    } else {
        form.profile_picture = null;
        imagePreview.value = props.employee.profile_picture
            ? `/storage/${props.employee.profile_picture}`
            : null;
    }
}

// Add function to delete profile picture
function deleteProfilePicture() {
    form.profile_picture = null;
    imagePreview.value = null;
    shouldDeleteProfilePicture.value = true;
    // Clear the file input
    if (imageInputRef.value) {
        imageInputRef.value.value = "";
    }
}

// Add function to handle certification image change
function handleCertificationImageChange(e: Event, certIndex: number) {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        const file = target.files[0];
        if (!file.type.startsWith("image/")) {
            // Could add error handling here
            return;
        }
        form.certifications[certIndex].image = file;

        // Create preview URL
        const reader = new FileReader();
        reader.onload = (ev) => {
            // You might want to store preview URLs in a reactive ref if needed
            const img = document.querySelector(
                `#cert-preview-${certIndex}`
            ) as HTMLImageElement;
            if (img) {
                img.src = ev.target?.result as string;
                img.style.display = "block";
            }
        };
        reader.readAsDataURL(file);
    }
}

const handleSubmit = () => {
    console.log("handleSubmit called");
    console.log("Form data:", form.data());
    console.log(
        "Should delete profile picture:",
        shouldDeleteProfilePicture.value
    );

    imageError.value = null;

    // Clear previous errors
    form.errors = {};

    // Clean the form data before validation
    const cleanedData = { ...form.data() };

    // Ensure graduation_year is string if it exists
    if (cleanedData.education) {
        cleanedData.education = cleanedData.education.map((edu) => ({
            ...edu,
            graduation_year: edu.graduation_year
                ? String(edu.graduation_year)
                : "",
        }));
    }

    // Clean certification data
    if (cleanedData.certifications) {
        cleanedData.certifications = cleanedData.certifications.map((cert) => ({
            ...cert,
            image: cert.image instanceof File ? cert.image : null,
        }));
    }

    const result = employeeSchema.safeParse(cleanedData);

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

    // Use POST directly since route only supports POST for updates
    const formData = new FormData();

    // Add all basic form fields
    Object.entries(form.data()).forEach(([key, value]) => {
        if (key === "profile_picture" && value instanceof File) {
            formData.append("profile_picture", value);
        } else if (key === "availability_for_sharing") {
            // Convert boolean to string representation for FormData
            formData.append(key, value ? "1" : "0");
        } else if (Array.isArray(value)) {
            formData.append(key, JSON.stringify(value));
        } else if (
            key !== "profile_picture" &&
            value !== undefined &&
            value !== null
        ) {
            formData.append(key, String(value));
        }
    });

    // Add the delete flag
    formData.append(
        "delete_profile_picture",
        shouldDeleteProfilePicture.value ? "1" : "0"
    );
    console.log(
        "✅ Added delete_profile_picture=" +
            (shouldDeleteProfilePicture.value ? "1" : "0") +
            " to FormData"
    );

    // Handle certification images
    form.certifications.forEach((cert, index) => {
        if (cert.image instanceof File) {
            formData.append(`certification_images[${index}]`, cert.image);
        }
    });

    // Debug: Log FormData contents
    console.log("FormData entries:");
    for (let pair of formData.entries()) {
        console.log(pair[0], pair[1]);
    }

    // Use router.post directly - no method spoofing needed
    router.post(route("employees.update", props.employee.id), formData, {
        forceFormData: true,
        preserveScroll: true,
        onStart: () => {
            form.processing = true;
            console.log("Update request started");
        },
        onSuccess: (page) => {
            form.processing = false;
            console.log("Update successful:", page);
        },
        onError: (errors) => {
            form.processing = false;
            form.errors = errors;
            console.error("Update failed:", errors);
        },
        onFinish: () => {
            form.processing = false;
            console.log("Update request finished");
        },
    });
};

const handleCancel = () => {
    router.visit(route("employees.index"));
};
</script>

<template>
    <Head title="Edit Employee" />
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
                        ወደ ኋላ ይመለሱ
                    </Button>
                    <div>
                        <h1
                            class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-gray-100"
                        >
                            የሰራተኛ መረጃ ይቀይሩ
                        </h1>
                        <p
                            class="text-sm text-gray-600 sm:text-base dark:text-gray-400"
                        >
                            {{ props.employee.first_name }}
                            {{ props.employee.last_name }} ዝርዝር ይቀይሩ።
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
                                <CardDescription>ዝርዝር ይቀይሩ።</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div
                                    class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 lg:gap-6"
                                >
                                    <!-- Basic employee fields with error validation -->
                                    <div class="space-y-2">
                                        <Label for="first_name">ስም *</Label>
                                        <Input
                                            id="first_name"
                                            v-model="form.first_name"
                                            placeholder="ስም"
                                            :maxlength="255"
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
                                            :maxlength="255"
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
                                            :maxlength="255"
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
                                            >የስራ ክፍል *</Label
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
                                                አንድ የስራ ክፍል ይምረጡ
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
                                            :maxlength="255"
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
                                            :maxlength="20"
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
                                            :maxlength="10"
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
                                            >የተመዘገበት ቀን *</Label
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
                                            :maxlength="500"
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
                                            :maxlength="500"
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
                                            :maxlength="500"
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
                                            :maxlength="500"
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
                                            >የጊል ድረ-ገጽ</Label
                                        >
                                        <Input
                                            id="personal_website"
                                            v-model="form.personal_website"
                                            placeholder="የጊል ድረ-ገጽ ዩአርኤል"
                                            :maxlength="500"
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
                                            :maxlength="500"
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
                                            :maxlength="5000"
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
                                            >እውቀትዎን ያካፍሉ</Label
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
                                            <option :value="false">
                                                አይደለም
                                            </option>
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

                                <!-- Profile Picture Upload Section -->
                                <div
                                    class="mt-8 border-t pt-6 dark:border-gray-700"
                                >
                                    <div class="space-y-4">
                                        <Label
                                            for="profile_picture"
                                            class="text-lg font-medium"
                                        >
                                            የፕሮፋይል ምስል
                                        </Label>

                                        <!-- Current Image Display with Delete Option -->
                                        <div
                                            v-if="imagePreview"
                                            class="flex items-center space-x-4 mb-4"
                                        >
                                            <img
                                                :src="imagePreview"
                                                alt="Current Profile"
                                                class="w-20 h-20 rounded-full object-cover border-2 border-gray-300"
                                            />
                                            <div
                                                class="flex flex-col space-y-2"
                                            >
                                                <p
                                                    class="text-sm text-gray-600"
                                                >
                                                    አሁን ያለ የፕሮፋይል ምስል
                                                </p>
                                                <Button
                                                    type="button"
                                                    variant="destructive"
                                                    size="sm"
                                                    @click="
                                                        deleteProfilePicture
                                                    "
                                                    class="w-fit"
                                                >
                                                    <Trash2
                                                        class="h-4 w-4 mr-1"
                                                    />
                                                    ምስል ሰርዝ
                                                </Button>
                                            </div>
                                        </div>

                                        <!-- Drag and Drop Area -->
                                        <div
                                            @click="imageInputRef?.click()"
                                            @dragover.prevent
                                            @drop.prevent="handleImageChange"
                                            class="relative border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-400 transition-colors duration-200 bg-gray-50 hover:bg-blue-50 min-h-[200px] flex flex-col items-center justify-center"
                                            :class="{
                                                'border-red-300 bg-red-50':
                                                    imageError ||
                                                    form.errors.profile_picture,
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

                                            <!-- Upload Icon and Text -->
                                            <div class="space-y-2">
                                                <Upload
                                                    class="w-12 h-12 text-gray-400 mx-auto"
                                                />
                                                <div class="text-center">
                                                    <p
                                                        class="text-lg font-medium text-gray-700"
                                                    >
                                                        {{
                                                            imagePreview
                                                                ? "የፕሮፋይል ምስል ቀይር"
                                                                : "የፕሮፋይል ምስል አስገባ"
                                                        }}
                                                    </p>
                                                    <p
                                                        class="text-sm text-gray-500 mt-1"
                                                    >
                                                        ምስልን እዚህ ይጎትቱ እና ይጣሉ፣
                                                        ወይም ለመምረጥ ጠቅ ያድርጉ።
                                                    </p>
                                                    <p
                                                        class="text-xs text-gray-400 mt-1"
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
                                                form.errors.profile_picture
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{
                                                imageError ||
                                                form.errors.profile_picture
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
                                    >የሰራተኛውን ክህሎቶች ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEmployeeSkill"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ክህሎት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            skill, index
                                        ) in form.employee_skills"
                                        :key="skill.id || index"
                                        class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border rounded-lg"
                                        :class="
                                            skill.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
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
                                                class="w-full rounded border px-3 py-2"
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
                                        <!-- Show existing/new indicator -->
                                        <div
                                            class="md:col-span-4 text-xs text-gray-500"
                                        >
                                            {{
                                                skill.id
                                                    ? "አሁን ያለ (በማስተካከል)"
                                                    : "አዲስ ክህሎት"
                                            }}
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
                                    >የሰራተኛውን የስራ ልምዶች ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addExperience"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ልምድ ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(exp, index) in form.experiences"
                                        :key="exp.id || index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                        :class="
                                            exp.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>የስራ ሃላፊነት</Label>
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
                                            <Label>የስራ ኃላፊነት</Label>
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
                                        <div class="text-xs text-gray-500">
                                            {{
                                                exp.id
                                                    ? "አሁን ያለ (በማስተካከል)"
                                                    : "አዲስ ልምድ"
                                            }}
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
                                    >የሰራተኛውን ስኬቶች ይቀይሩ ወይም ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addAchievement"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ስኬት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            achievement, index
                                        ) in form.achievements"
                                        :key="achievement.id || index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                        :class="
                                            achievement.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
                                    >
                                        <div
                                            class="grid grid-cols-1 md:grid-cols-2 gap-4"
                                        >
                                            <div class="space-y-2">
                                                <Label>ስኬት ርዕስ</Label>
                                                <Input
                                                    v-model="achievement.title"
                                                    :maxlength="255"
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
                                                :maxlength="5000"
                                                :class="{
                                                    'border-red-500':
                                                        form.errors[
                                                            `achievements.${index}.description`
                                                        ],
                                                }"
                                            />
                                            <p
                                                v-if="
                                                    form.errors[
                                                        `achievements.${index}.description`
                                                    ]
                                                "
                                                class="text-sm text-red-600"
                                            >
                                                {{
                                                    form.errors[
                                                        `achievements.${index}.description`
                                                    ]
                                                }}
                                            </p>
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
                                        <div class="text-xs text-gray-500">
                                            {{
                                                achievement.id
                                                    ? "አሁን ያለ (በማስተካከል)"
                                                    : "አዲስ ስኬት"
                                            }}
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
                                    >የሰራተኛውን የትምህርት ዳራ ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEducation"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ትምህርት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(edu, index) in form.education"
                                        :key="edu.id || index"
                                        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border rounded-lg"
                                        :class="
                                            edu.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
                                    >
                                        <div class="space-y-2">
                                            <Label>የትምህርት ዘርፍ</Label>
                                            <Input
                                                v-model="edu.field_of_study"
                                                :maxlength="255"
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
                                                :maxlength="255"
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
                                                type="number"
                                                v-model="edu.graduation_year"
                                                placeholder="YYYY"
                                                :min="1900"
                                                :max="
                                                    new Date().getFullYear() +
                                                    10
                                                "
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
                                            class="md:col-span-3 flex justify-between items-center"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{
                                                    edu.id
                                                        ? "አሁን ያለ (በማስተካከል)"
                                                        : "አዲስ ትምህርት"
                                                }}
                                            </div>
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
                                    >የሰራተኛውን ምስክር ወረቀቶች ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addCertification"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ምስክር ወረቀት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            cert, index
                                        ) in form.certifications"
                                        :key="cert.id || index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                        :class="
                                            cert.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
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
                                                    :maxlength="255"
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
                                                    :maxlength="255"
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

                                        <div class="space-y-4">
                                            <Label>ምስል</Label>

                                            <!-- Display existing image if available -->
                                            <div
                                                v-if="cert.existing_image"
                                                class="mb-4"
                                            >
                                                <div
                                                    class="flex items-start space-x-4"
                                                >
                                                    <div class="flex-shrink-0">
                                                        <img
                                                            :src="`/storage/${cert.existing_image}`"
                                                            :alt="
                                                                cert.certification_name ||
                                                                'Certificate'
                                                            "
                                                            class="w-32 h-24 object-cover rounded-lg border-2 border-gray-300"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                                                        />
                                                        <div
                                                            class="w-32 h-24 bg-gray-100 rounded-lg border-2 border-gray-300 flex items-center justify-center text-gray-500 text-sm hidden"
                                                        >
                                                            ምስል አልተገኘም
                                                        </div>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p
                                                            class="text-sm font-medium text-gray-700 dark:text-gray-300"
                                                        >
                                                            አሁን ያለ ምስል
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- File input for new image -->
                                            <div class="space-y-2">
                                                <input
                                                    :id="`cert-file-${index}`"
                                                    type="file"
                                                    accept="image/*"
                                                    @change="
                                                        (e) =>
                                                            handleCertificationImageChange(
                                                                e,
                                                                index
                                                            )
                                                    "
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `certifications.${index}.image`
                                                            ],
                                                    }"
                                                    class="w-full p-2 border rounded"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `certifications.${index}.image`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `certifications.${index}.image`
                                                        ]
                                                    }}
                                                </p>

                                                <!-- Preview for newly selected image -->
                                                <div class="mt-2">
                                                    <img
                                                        :id="`cert-preview-${index}`"
                                                        style="display: none"
                                                        class="w-32 h-24 object-cover rounded-lg border-2 border-green-300"
                                                        alt="New certificate preview"
                                                    />
                                                </div>

                                                <p
                                                    class="text-xs text-gray-500"
                                                >
                                                    PNG, JPG, GIF ይቀበላሉ (ከ 2MB
                                                    ያላነሰ)
                                                </p>
                                            </div>
                                        </div>

                                        <div
                                            class="flex justify-between items-center"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{
                                                    cert.id
                                                        ? "አሁን ያለ (በማስተካከል)"
                                                        : "አዲስ ምስክር ወረቀት"
                                                }}
                                            </div>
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
                                    >የሰራተኛውን ማረጋገጫዎች ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addEndorsement"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ማረጋገጫ ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            endorsement, index
                                        ) in form.endorsements"
                                        :key="endorsement.id || index"
                                        class="grid grid-cols-1 gap-4 p-4 border rounded-lg"
                                        :class="
                                            endorsement.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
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
                                                    :class="{
                                                        'border-red-500':
                                                            form.errors[
                                                                `endorsements.${index}.endorsement_date`
                                                            ],
                                                    }"
                                                />
                                                <p
                                                    v-if="
                                                        form.errors[
                                                            `endorsements.${index}.endorsement_date`
                                                        ]
                                                    "
                                                    class="text-sm text-red-600"
                                                >
                                                    {{
                                                        form.errors[
                                                            `endorsements.${index}.endorsement_date`
                                                        ]
                                                    }}
                                                </p>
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
                                        <div
                                            class="flex justify-between items-center"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{
                                                    endorsement.id
                                                        ? "አሁን ያለ (በማስተካከል)"
                                                        : "አዲስ ማረጋገጫ"
                                                }}
                                            </div>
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

                    <!-- Knowledge Sharing Tab - Add missing validation error displays -->
                    <TabsContent value="knowledge">
                        <Card>
                            <CardHeader>
                                <CardTitle>እውቀት</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን እውቀት ዝርዝር ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addKnowledgeSharing"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ እውቀት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            knowledge, index
                                        ) in form.knowledge_sharing"
                                        :key="knowledge.id || index"
                                        class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 border rounded-lg"
                                        :class="
                                            knowledge.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
                                    >
                                        <div class="space-y-2">
                                            <Label>ሰነድ ርዕስ</Label>
                                            <Input
                                                v-model="
                                                    knowledge.document_title
                                                "
                                                :maxlength="255"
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
                                                type="url"
                                                :maxlength="500"
                                                placeholder="https://example.com"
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

                                        <div
                                            class="md:col-span-4 flex justify-between items-center"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{
                                                    knowledge.id
                                                        ? "አሁን ያለ (በማስተካከል)"
                                                        : "አዲስ እውቀት"
                                                }}
                                            </div>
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

                    <!-- Projects Tab - Add missing validation error displays -->
                    <TabsContent value="projects">
                        <Card>
                            <CardHeader>
                                <CardTitle>ፕሮጀክቶች</CardTitle>
                                <CardDescription
                                    >የሰራተኛውን ፕሮጀክቶች ይቀይሩ ወይም
                                    ይጨምሩ</CardDescription
                                >
                                <Button
                                    type="button"
                                    @click="addProject"
                                    class="w-fit"
                                >
                                    <Plus class="h-4 w-4 mr-2" />
                                    አዲስ ፕሮጀክት ጨምር
                                </Button>
                            </CardHeader>
                            <CardContent>
                                <div class="space-y-4">
                                    <div
                                        v-for="(
                                            project, index
                                        ) in form.projects"
                                        :key="project.id || index"
                                        class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 border rounded-lg"
                                        :class="
                                            project.id
                                                ? 'bg-blue-50 dark:bg-blue-950'
                                                : 'bg-green-50 dark:bg-green-950'
                                        "
                                    >
                                        <div class="space-y-2">
                                            <Label>ፕሮጀክት ርዕስ</Label>
                                            <Input
                                                v-model="project.project_name"
                                                :maxlength="255"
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
                                                :maxlength="255"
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

                                        <div class="space-y-2 md:col-span-2">
                                            <Label>መግለጫ</Label>
                                            <Textarea
                                                v-model="project.description"
                                                rows="3"
                                                :maxlength="5000"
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

                                        <div class="space-y-2 md:col-span-3">
                                            <Label>ውጤት</Label>
                                            <Textarea
                                                v-model="project.outcome"
                                                rows="2"
                                                :maxlength="5000"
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

                                        <div
                                            class="md:col-span-3 flex justify-between items-center"
                                        >
                                            <div class="text-xs text-gray-500">
                                                {{
                                                    project.id
                                                        ? "አሁን ያለ (በማስተካከል)"
                                                        : "አዲስ ፕሮጀክት"
                                                }}
                                            </div>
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
                        የሰራተኛ መረጃ ያስተካክሉ
                    </Button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
