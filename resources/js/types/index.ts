export interface Employee {
    id: number;
    first_name: string;
    last_name: string;
    position: string;
    department_id: number | null;
    email: string;
    phone: string | null;
    internal_extension: string | null;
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
    created_at?: string;
    updated_at?: string;
    // Add other relations if needed
}

export interface User {
    id: number;
    email: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    employee?: Employee | null;
    // Add other fields/relations if needed
}

export interface NavItem {
    title: string;
    href: string;
    icon: any;
}
