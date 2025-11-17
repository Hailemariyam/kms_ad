<script setup lang="ts">
import ServerDataTable from "@/components/DataTable/ServerDataTable.vue";
import { CommonColumns, createColumn } from "@/components/DataTable/renderers";
import { Button } from "@/components/ui/button";
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from "@/components/ui/dialog";
import { useServerDataTable } from "@/composables/useServerDataTable";
import AppLayout from "@/layouts/AppLayout.vue";
import { type ServerPaginatedResponse } from "@/types/datatable";
import { Head, router, useForm } from "@inertiajs/vue3";
import { Edit, Eye, Plus, Trash2 } from "lucide-vue-next";
import { ref, computed } from "vue";
import { route } from "ziggy-js";
import { BreadcrumbItem } from "../../types";
interface EndorsementItem {
    id: number;
    employee_id: number;
    skill_name: string; // Direct string field, not an object
    endorsed_by: string; // Direct string field, not an object
    endorsement_date: string;
    endorsement_message: string;
    created_at: string;
    updated_at: string;
    employee: {
        id: number;
        first_name: string;
        last_name: string;
        full_name: string;
        position: string;
        department: string;
        email: string;
        phone: string;
        internal_extension: string | null;
        profile_picture: string;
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
        created_at: string;
        updated_at: string;
    } | null;
}

const props = defineProps<{
    endorsements?: ServerPaginatedResponse<EndorsementItem>;
}>();

// Add default values to prevent undefined errors
const endorsementsData = computed(
    () =>
        props.endorsements || {
            data: [],
            meta: {
                total: 0,
                current_page: 1,
                per_page: 10,
                last_page: 1,
                from: 0,
                to: 0,
            },
            links: {
                first: "",
                last: "",
                prev: null,
                next: null,
            },
        }
);

const breadcrumbs: BreadcrumbItem[] = [
    { title: "Kms", href: route("dashboard") },
    { title: "የክህሎት ማረጋገጫወች", href: route("endorsements.index") },
];
const columns = [
    CommonColumns.id(),
    createColumn("employee", "የሰራተኛ ስም", {
        sortable: true,
        searchable: true,
        render: (employee) => employee?.full_name ?? "-",
    }),
    createColumn("employee", "የስራ ሃላፊነት", {
        sortable: true,
        searchable: true,
        render: (employee) => employee?.position ?? "-",
    }),
    createColumn("employee", "የስራ ክፍል", {
        sortable: true,
        searchable: true,
        render: (employee) => employee?.department ?? "-",
    }),
    createColumn("skill_name", "የክህሎት ስም", {
        sortable: true,
        searchable: true,
        render: (skill_name) => skill_name ?? "-",
    }),
    createColumn("endorsed_by", "ያረጋገጠው", {
        sortable: true,
        searchable: true,
        render: (endorsed_by) => endorsed_by ?? "-",
    }),
    createColumn("endorsement_date", "ቀን", {
        sortable: true,
        render: (endorsement_date: string) => {
            if (!endorsement_date) return "-";
            try {
                return new Date(endorsement_date).toLocaleDateString("en-GB");
            } catch {
                return endorsement_date;
            }
        },
    }),
    createColumn("endorsement_message", "መልዕክት", {
        render: (message: string) => {
            if (!message) return "-";
            return message.length > 50
                ? message.substring(0, 50) + "..."
                : message;
        },
    }),
    CommonColumns.createdAt(),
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
    baseRoute: route("endorsements.index"),
    defaultSort: { field: "created_at", order: "desc" },
    defaultPerPage: 10,
    columns: columns.map((col) => ({
        key: col.key,
        sortable: col.sortable,
        searchable: col.searchable,
    })),
});

const deleteDialogOpen = ref(false);
const bulkDeleteDialogOpen = ref(false);
const itemToDelete = ref<EndorsementItem | null>(null);
const selectedItemsForBulkDelete = ref<EndorsementItem[]>([]);
const deleteForm = useForm({});

const showDeleteDialog = (row: EndorsementItem) => {
    itemToDelete.value = row;
    deleteDialogOpen.value = true;
};

const confirmDelete = () => {
    if (!itemToDelete.value) return;
    deleteForm.delete(route("endorsements.destroy", itemToDelete.value.id), {
        onBefore: () => {
            deleteDialogOpen.value = false;
            itemToDelete.value = null;
        },
        onSuccess: () => refresh(),
        onError: () => {},
    });
};

const showBulkDeleteDialog = (items: EndorsementItem[]) => {
    selectedItemsForBulkDelete.value = items;
    bulkDeleteDialogOpen.value = true;
};

const confirmBulkDelete = () => {
    const ids = selectedItemsForBulkDelete.value.map((item) => item.id);
    router.post(
        route("endorsements.bulk-destroy"),
        { ids },
        {
            onSuccess: () => {
                refresh();
                bulkDeleteDialogOpen.value = false;
                selectedItemsForBulkDelete.value = [];
            },
            onError: () => {
                bulkDeleteDialogOpen.value = false;
            },
        }
    );
};

const actions = [
    {
        icon: Edit,
        variant: "outline" as const,
        tooltip: "ያስተካክሉ",
        onClick: (row: EndorsementItem) => {
            router.visit(route("endorsements.edit", { id: row.id }));
        },
        class: "text-green-600 hover:text-green-700 border-green-200 hover:border-green-300",
    },
    {
        icon: Trash2,
        variant: "destructive" as const,
        tooltip: "ይሰርዙ",
        onClick: showDeleteDialog,
        class: "text-red-600 hover:text-red-700",
    },
];

const handleBulkAction = (data: {
    action: string;
    selectedRows: EndorsementItem[];
}) => {
    if (data.action === "delete") {
        showBulkDeleteDialog(data.selectedRows);
    }
};

const handleClearFilters = () => clearFilters();
</script>

<template>
    <Head title="Endorsements" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold text-gray-900 dark:text-gray-100"
                    >
                        የክህሎት ማረጋገጫዎች
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        የሠራተኛ ክህሎት ማረጋገጫዎችን ያስተዳድሩ።
                    </p>
                </div>
                <div class="flex justify-end">
                    <Button
                        @click="router.visit(route('endorsements.create'))"
                        class="flex w-full cursor-pointer items-center space-x-2 sm:w-auto"
                    >
                        <Plus class="h-4 w-4" />
                        <span>የክህሎት ማረጋገጫ ይመዝግቡ</span>
                    </Button>
                </div>
            </div>
            <ServerDataTable
                :data="endorsementsData.data"
                :columns="columns"
                :actions="actions"
                :total-records="endorsementsData.meta.total"
                :loading="loading"
                :current-page="endorsementsData.meta.current_page"
                :default-rows-per-page="endorsementsData.meta.per_page"
                :last-page="endorsementsData.meta.last_page"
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
                @refresh="refresh"
                @bulk-action="handleBulkAction"
            />
        </div>
        <!-- Single Delete Confirmation Dialog -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>የክህሎት ማረጋገጫ ይሰርዙ</span>
                    </DialogTitle>
                    <DialogDescription>
                        ይህን ማረጋገጫ መሰረዝ እንደሚፈልጉ እርግጠኛ ነዎት?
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
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong>{{
                                    itemToDelete.employee?.full_name ?? "አይታወቅም"
                                }}</strong>
                                (<span>{{
                                    itemToDelete.skill_name ?? "አይታወቅም"
                                }}</span
                                >) ያረጋገጠው
                                <strong>{{
                                    itemToDelete.endorsed_by ?? "አይታወቅም"
                                }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button variant="outline" @click="deleteDialogOpen = false"
                        >አይ</Button
                    >
                    <Button
                        variant="destructive"
                        @click="confirmDelete"
                        :loading="deleteForm.processing"
                    >
                        <Trash2 class="mr-2 h-4 w-4" />ይሰርዙ
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
        <!-- Bulk Delete Confirmation Dialog -->
        <Dialog v-model:open="bulkDeleteDialogOpen">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle class="flex items-center space-x-2">
                        <Trash2 class="h-5 w-5 text-red-500" />
                        <span>የተመረጡ የክህሎት ማረጋገጫዎችን ይሰርዙ</span>
                    </DialogTitle>
                    <DialogDescription>
                        የተመረጡትን {{ selectedItemsForBulkDelete.length }} ንጥሎች
                        መሰረዝ ይፈልጋሉ?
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
                            <div class="text-sm text-red-700 dark:text-red-300">
                                <strong
                                    >{{
                                        selectedItemsForBulkDelete.length
                                    }}
                                    ንጥሎች</strong
                                >
                                ይሰርዙ.
                            </div>
                        </div>
                    </div>
                    <div class="max-h-32 overflow-y-auto">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>የሚሰረዙት ማረጋገጫዎች:</strong>
                            <ul class="mt-1 space-y-1">
                                <li
                                    v-for="item in selectedItemsForBulkDelete"
                                    :key="item.id"
                                    class="text-sm"
                                >
                                    •
                                    {{ item.employee?.full_name ?? "አይታወቅም" }}
                                    ({{ item.skill_name ?? "አይታወቅም" }}) ያረጋገጠው
                                    {{ item.endorsed_by ?? "አይታወቅም" }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <DialogFooter class="space-x-2">
                    <Button
                        variant="outline"
                        @click="bulkDeleteDialogOpen = false"
                    >
                        አይ
                    </Button>
                    <Button
                        variant="destructive"
                        @click="confirmBulkDelete"
                        :loading="deleteForm.processing"
                    >
                        <Trash2 class="mr-2 h-4 w-4" />
                        ሁሉንም ይሰርዙ ({{ selectedItemsForBulkDelete.length }})
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>
