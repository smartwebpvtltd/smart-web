import { InertiaLinkProps } from "@inertiajs/react";
import { LucideIcon } from "lucide-react";

export interface Auth {
	user: User;
}

export interface BreadcrumbItem {
	title: string;
	href: string;
}

export interface NavGroup {
	title: string;
	items: NavItem[];
}

export interface NavItem {
	title: string;
	href: NonNullable<InertiaLinkProps["href"]>;
	icon?: LucideIcon | null;
	isActive?: boolean;
}

export interface Workspace {
	id: number;
	owner_id: number;
	name: string;
	slug: string;
	description?: string | null;
	logo?: string | null;
	settings?: Record<string, unknown> | null;
	created_at: string;
	updated_at: string;
	[key: string]: unknown;
}

export interface SharedData {
	name: string;
	auth: Auth;
	workspace?: Workspace | null;
	sidebarOpen: boolean;
	[key: string]: unknown;
}

export interface User {
	id: number;
	first_name: string;
	middle_name?: string | null;
	last_name: string;
	name?: string; // Kept for backwards compatibility
	email: string;
	phone_number: string;
	avatar?: string;
	email_verified_at: string | null;
	two_factor_enabled?: boolean;
	created_at: string;
	updated_at: string;
	ownedWorkspaces?: Workspace[];
	workspaces?: Workspace[];
	[key: string]: unknown; // This allows for additional properties...
}
