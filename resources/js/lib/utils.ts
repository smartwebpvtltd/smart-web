import { InertiaLinkProps } from "@inertiajs/react";
import { type ClassValue, clsx } from "clsx";
import { twMerge } from "tailwind-merge";
import { type User } from "@/types";

export function cn(...inputs: ClassValue[]) {
	return twMerge(clsx(inputs));
}

export function toUrl(url: NonNullable<InertiaLinkProps["href"]>): string {
	return typeof url === "string" ? url : url.url;
}

export function getFullName(user: User): string {
	const parts = [user.first_name];
	if (user.middle_name) {
		parts.push(user.middle_name);
	}
	parts.push(user.last_name);
	return parts.join(" ");
}
