<script setup lang="ts">
import { Head, router, useForm } from "@inertiajs/vue3";
import { Edit, Plus, Trash2, Eye } from "lucide-vue-next";
import { computed, ref } from "vue";
import { route } from "ziggy-js";
import { createColumn } from "../../components/DataTable/renderers";
import ServerDataTable from "../../components/DataTable/ServerDataTable.vue";
import { Button } from "../../components/ui/button";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "../../components/ui/dialog";
import { useServerDataTable } from "../../composables/useServerDataTable";
import AppLayout from "../../layouts/AppLayout.vue";
import { BreadcrumbItem } from "../../types";
import { renderImage } from "../../components/DataTable/renderers";

interface Employee {
    id: number;
    first_name: string;
    last_name: string;
    full_name: string;
    position: string;
    department: string;
    email: string;
    phone: string;
    internal_extension: string;
    profile_picture: string | null;
    date_joined: string;
    social_links: {
        linkedin: string | null;
        facebook: string | null;
        twitter: string | null;
        github: string | null;
        personal_website: string | null;
    };
    languages: string;
    mentoring_interest: string;
    availability_for_sharing: boolean;
    experiences: any[];
    projects: any[];
    skills: any[];
    achievements: any[];
    certifications: any[];
    education: any[];
    knowledge_sharing: any[];
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    employees: {
        data: Employee[];
        meta: {
            total: number;
            count: number;
            per_page: number;
            current_page: number;
            total_pages: number;
            from: number;
            last_page: number;
            links: Array<{
                url: string | null;
                label: string;
                active: boolean;
            }>;
            path: string;
            to: number;
        };
        links: {
            first: string;
            last: string;
            prev: string | null;
            next: string | null;
        };
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: "ሰራተኞች", href: route("employees.index") },
];

const {
    handleSearch,
    handleSort,
    handlePageChange,
    handleFilter,
    clearFilters,
    refresh,
    loading,
} = useServerDataTable({
    baseRoute: route("employees.index"),
    defaultSort: { field: "first_name", order: "asc" },
    defaultPerPage: 15,
});

const selectedItems = ref<Employee[]>([]);
const itemToDelete = ref<Employee | null>(null);
const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const selectedItemsForBulkDelete = ref<Employee[]>([]);
const deleteForm = useForm({});

const columns = computed(() => [
    createColumn("id", "መለያ", { sortable: true, searchable: false }),
    createColumn("first_name", "ስም", {
        sortable: true,
        searchable: true,
    }),
    createColumn("last_name", "የአባት ስም", {
        sortable: true,
        searchable: true,
    }),
    createColumn("full_name", "ሙሉ ስም", {
        sortable: true,
        searchable: true,
    }),
    createColumn("position", "የሥራ ሃላፊነት", { sortable: true, searchable: true }),
    createColumn("department", "የሥራ ክፍል", {
        sortable: true,
        searchable: true,
    }),
    createColumn("email", "ኢሜይል", { sortable: false, searchable: true }),
    createColumn("phone", "ስልክ", { sortable: false, searchable: true }),
    createColumn("internal_extension", "እትም", {
        sortable: false,
        searchable: false,
    }),
    createColumn("profile_picture", "የመደበኛ ምስል", {
        sortable: false,
        searchable: false,
        clickable: false, // Add this to prevent click navigation
        render: (val: string | null) => {
            if (!val) return "";
            // Ensure we're creating a proper storage URL and not a route
            const url = val.startsWith("http") ? val : `/storage/${val}`;
            // Only render image if it looks like a valid image path
            if (val.match(/\.(jpg|jpeg|png|gif|webp)$/i)) {
                return renderImage(url, "Profile", 32, false); // Add false parameter to disable click
            }
            return "";
        },
    }),
    createColumn("date_joined", "የተቀላቀለበት ቀን", {
        sortable: true,
        searchable: false,
    }),
    createColumn("languages", "ቋንቋዎች", {
        sortable: false,
        searchable: true,
    }),
    createColumn("mentoring_interest", "የማሰተማር ፈለግ", {
        sortable: false,
        searchable: true,
    }),
    createColumn("availability_for_sharing", "የማካፈል ፈለግ", {
        sortable: false,
        searchable: false,
        render: (val: boolean) => (val ? "አዎን" : "አይ"),
    }),
    createColumn("created_at", "የተመዘገበበት ቀን", {
        sortable: false,
        searchable: false,
    }),
]);

const actions = computed(() => [
    {
        label: "አስተካክል",
        icon: Edit,
        variant: "outline" as const,
        tooltip: "ሰራተኛውን አስተካክል",
        onClick: (item: Employee) =>
            router.visit(route("employees.edit", item.id)),
        class: "text-blue-600 hover:text-blue-700 border-blue-200 hover:border-blue-300",
    },
    {
        label: "ይሰርዝ",
        icon: Trash2,
        variant: "destructive" as const,
        tooltip: "ሰራተኛውን ሰርዝ",
        onClick: (item: Employee) => deleteItem(item.id),
        class: "text-red-600 hover:text-red-700",
    },
]);

const bulkActions = computed(() => [
    {
        label: "የተመረጡትን አጥፋ",
        action: "delete",
        icon: Trash2,
        variant: "destructive" as const,
    },
]);

function deleteItem(id: number) {
    const item = props.employees.data.find((i) => i.id === id);
    if (item) {
        itemToDelete.value = item;
        deleteDialogOpen.value = true;
    }
}

const handleRefresh = () => {
    selectedItems.value = [];
    refresh();
};

const handleClearFilters = () => {
    clearFilters();
    selectedItems.value = [];
};

function confirmDelete() {
    if (!itemToDelete.value) return;
    deleteForm.delete(route("employees.destroy", itemToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
            refresh();
        },
    });
}

function confirmBulkDelete() {
    if (selectedItemsForBulkDelete.value.length === 0) return;
    router.post(
        route("employees.bulk-destroy"),
        { ids: selectedItemsForBulkDelete.value.map((i) => i.id) },
        {
            preserveScroll: true,
            onSuccess: () => {
                bulkDeleteDialogOpen.value = false;
                selectedItemsForBulkDelete.value = [];
                refresh();
            },
        }
    );
}

const handleBulkAction = (data: {
    action: string;
    selectedRows: Employee[];
}) => {
    selectedItemsForBulkDelete.value = data.selectedRows;
    if (data.action === "delete") {
        bulkDeleteDialogOpen.value = true;
    }
};
</script>

<template>
    <Head title="Employees Management" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Header (Responsive) -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold text-gray-900 dark:text-gray-100"
                    >
                        ሰራተኞች
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        የድርጅቱን ሠራተኞች እና ዝርዝሮቻቸውን ያስተዳድሩ
                    </p>
                </div>
                <div class="flex items-center space-x-0 sm:space-x-3">
                    <Button
                        @click="router.visit(route('employees.create'))"
                        class="flex w-full cursor-pointer items-center justify-center space-x-2 sm:w-auto"
                    >
                        <Plus class="h-4 w-4" />
                        <span>ሰራተኛ ይመዝግቡ</span>
                    </Button>
                </div>
            </div>

            <!-- Table -->
            <div>
                <ServerDataTable
                    :data="props.employees?.data || []"
                    :columns="columns"
                    :actions="actions"
                    :bulk-actions="bulkActions"
                    :total-records="props.employees?.meta?.total || 0"
                    :current-page="props.employees?.meta?.current_page || 1"
                    :loading="loading"
                    :default-rows-per-page="
                        props.employees?.meta?.per_page || 15
                    "
                    searchable
                    sortable
                    paginator
                    filterable
                    exportable
                    selection-mode="multiple"
                    @search="handleSearch"
                    @sort="handleSort"
                    @page-change="handlePageChange"
                    @filter="handleFilter"
                    @clear-filters="handleClearFilters"
                    @refresh="handleRefresh"
                    @bulk-action="handleBulkAction"
                />
            </div>

            <!-- Dialogs -->
            <div>
                <!-- Single Delete Dialog -->
                <Dialog v-model:open="deleteDialogOpen">
                    <DialogContent class="sm:max-w-md">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>ሰራተኛውን ይሰርዝ</span>
                            </DialogTitle>
                            <DialogDescription>
                                ይህን ሠራተኛ መሰረዝ እንደሚፈልጉ እርግጠኛ ነዎት? ይህ እርምጃ ከተፈጸመ
                                በኋላ መሰረዝ የማይችሉት ነው።
                            </DialogDescription>
                        </DialogHeader>
                        <div v-if="itemToDelete" class="space-y-4">
                            <div
                                class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20"
                            >
                                <div class="flex items-start space-x-2">
                                    <Trash2
                                        class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400"
                                    />
                                    <div
                                        class="text-sm text-red-700 dark:text-red-300"
                                    >
                                        <strong>{{
                                            itemToDelete.full_name
                                        }}</strong
                                        ><br />
                                        <span class="text-xs"
                                            >ሃላፊነት:
                                            {{ itemToDelete.position }}</span
                                        ><br />
                                        <span class="text-xs"
                                            >የስራ ኪፍል:
                                            {{ itemToDelete.department }}</span
                                        ><br />
                                        <span class="text-xs"
                                            >ኢሜይል:
                                            {{ itemToDelete.email }}</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <DialogFooter class="space-x-2">
                            <Button
                                variant="outline"
                                @click="deleteDialogOpen = false"
                                class="cursor-pointer"
                                >አይ</Button
                            >
                            <Button
                                variant="destructive"
                                @click="confirmDelete"
                                :loading="deleteForm.processing"
                                class="cursor-pointer"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                ሰራተኛውን ይሰርዝ
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </Dialog>

                <!-- Bulk Delete Dialog -->
                <Dialog v-model:open="bulkDeleteDialogOpen">
                    <DialogContent class="sm:max-w-lg">
                        <DialogHeader>
                            <DialogTitle class="flex items-center space-x-2">
                                <Trash2 class="h-5 w-5 text-red-500" />
                                <span>የተመረጡትን ሰራተኞች ይሰርዝ</span>
                            </DialogTitle>
                            <DialogDescription>
                                ይህን የተመረጡትን ሰራተኞች መሰረዝ እንደሚፈልጉ እርግጠኛ ነዎት? ይህ
                                እርምጃ ከተፈጸመ በኋላ መሰረዝ የማይችሉት ነው።
                            </DialogDescription>
                        </DialogHeader>
                        <div class="space-y-4">
                            <div
                                class="rounded-lg border border-red-200 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20"
                            >
                                <div class="flex items-start space-x-2">
                                    <Trash2
                                        class="mt-0.5 h-4 w-4 text-red-600 dark:text-red-400"
                                    />
                                    <div
                                        class="text-sm text-red-700 dark:text-red-300"
                                    >
                                        <strong
                                            >{{
                                                selectedItemsForBulkDelete.length
                                            }}
                                            ሰራተኞች</strong
                                        >
                                        በቋሚነት ይሰረዛል።.
                                    </div>
                                </div>
                            </div>
                            <div
                                class="max-h-32 overflow-y-auto text-sm text-gray-600 dark:text-gray-400"
                            >
                                <strong>የሚሰረዙ ሰራተኞች:</strong>
                                <ul class="mt-1 space-y-1">
                                    <li
                                        v-for="item in selectedItemsForBulkDelete"
                                        :key="item.id"
                                    >
                                        • {{ item.full_name }} ({{
                                            item.position
                                        }}, {{ item.department }})
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <DialogFooter class="space-x-2">
                            <Button
                                variant="outline"
                                @click="bulkDeleteDialogOpen = false"
                                class="cursor-pointer"
                                >አይ</Button
                            >
                            <Button
                                variant="destructive"
                                @click="confirmBulkDelete"
                                :loading="deleteForm.processing"
                                class="cursor-pointer"
                            >
                                <Trash2 class="mr-2 h-4 w-4" />
                                ሁሉንም ሰርዝ ({{
                                    selectedItemsForBulkDelete.length
                                }})
                            </Button>
                        </DialogFooter>
                    </DialogContent>
                </Dialog>
            </div>
        </div>
    </AppLayout>
</template>
