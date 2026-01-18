import { usePage } from "@inertiajs/react";
import { Check, Plus } from "lucide-react";
import { useMemo } from "react";

import { Button } from "@/components/ui/button";
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuItem,
	DropdownMenuLabel,
	DropdownMenuSeparator,
	DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { SidebarMenuButton } from "@/components/ui/sidebar";
import { switchMethod } from "@/routes/workspaces";
import { type SharedData, type Workspace } from "@/types";

export function WorkspaceSwitcher() {
	const { workspace, auth } = usePage<SharedData>().props;
	const user = auth.user;

	// Get all workspaces (owned + member of)
	const allWorkspaces = useMemo(() => {
		const workspaces: Workspace[] = [];

		// Add owned workspaces
		if (user.ownedWorkspaces) {
			workspaces.push(...user.ownedWorkspaces);
		}

		// Add member workspaces
		if (user.workspaces) {
			workspaces.push(...user.workspaces);
		}

		return workspaces;
	}, [user]);

	if (!workspace || allWorkspaces.length === 0) {
		return null;
	}

	return (
		<DropdownMenu>
			<DropdownMenuTrigger asChild>
				<SidebarMenuButton
					size="lg"
					className="data-[state=open]:bg-sidebar-accent data-[state=open]:text-sidebar-accent-foreground"
				>
					<div className="flex aspect-square size-8 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground">
						{workspace.name.charAt(0).toUpperCase()}
					</div>
					<div className="flex flex-col gap-0.5 leading-none">
						<span className="font-semibold">{workspace.name}</span>
						<span className="text-xs text-muted-foreground">
							{workspace.slug}
						</span>
					</div>
				</SidebarMenuButton>
			</DropdownMenuTrigger>
			<DropdownMenuContent className="w-56" align="start" side="right">
				<DropdownMenuLabel className="text-xs font-medium text-muted-foreground">
					Workspaces
				</DropdownMenuLabel>
				<DropdownMenuSeparator />

				{allWorkspaces.map((ws) => (
					<DropdownMenuItem key={ws.id} asChild className="cursor-pointer">
						<form
							method="post"
							action={switchMethod({ workspace: ws.id }).url}
							onSubmit={(e) => {
								e.preventDefault();
								(e.currentTarget as HTMLFormElement).submit();
							}}
						>
							<input type="hidden" name="_method" value="POST" />
							<input
								type="hidden"
								name="_token"
								value={
									(
										document.querySelector(
											'meta[name="csrf-token"]',
										) as HTMLMetaElement
									)?.content || ""
								}
							/>
							<button
								type="submit"
								className="flex w-full cursor-pointer items-center gap-2"
							>
								<div className="flex size-6 items-center justify-center rounded text-xs font-medium">
									{ws.name.charAt(0).toUpperCase()}
								</div>
								<div className="flex-1">
									<div className="text-sm font-medium">{ws.name}</div>
									<div className="text-xs text-muted-foreground">{ws.slug}</div>
								</div>
								{workspace.id === ws.id && <Check className="ml-auto size-4" />}
							</button>
						</form>
					</DropdownMenuItem>
				))}

				<DropdownMenuSeparator />

				<DropdownMenuItem asChild>
					<a href="/workspaces/create" className="cursor-pointer">
						<Plus className="mr-2 size-4" />
						<span>Create Workspace</span>
					</a>
				</DropdownMenuItem>
			</DropdownMenuContent>
		</DropdownMenu>
	);
}
