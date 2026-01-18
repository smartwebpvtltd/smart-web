import { Form, Head } from "@inertiajs/react";

import InputError from "@/components/input-error";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Spinner } from "@/components/ui/spinner";
import { Textarea } from "@/components/ui/textarea";
import AuthLayout from "@/layouts/auth-layout";
import { store } from "@/routes/workspaces";

export default function Create() {
	return (
		<AuthLayout
			title="Create a Workspace"
			description="Set up your first workspace to get started"
		>
			<Head title="Create Workspace" />
			<Form
				{...store.form()}
				resetOnSuccess
				disableWhileProcessing
				className="flex flex-col gap-6"
			>
				{({ processing, errors }) => (
					<>
						<div className="grid gap-6">
							<div className="grid gap-2">
								<Label htmlFor="name">Workspace Name</Label>
								<Input
									id="name"
									type="text"
									required
									autoFocus
									tabIndex={1}
									name="name"
									placeholder="My Company"
								/>
								<InputError message={errors.name} className="mt-2" />
							</div>

							<div className="grid gap-2">
								<Label htmlFor="slug">Workspace Slug</Label>
								<Input
									id="slug"
									type="text"
									required
									tabIndex={2}
									name="slug"
									placeholder="my-company"
									pattern="[a-z0-9](?:[a-z0-9-]*[a-z0-9])?"
									title="Use lowercase letters, numbers, and hyphens only"
								/>
								<p className="text-xs text-muted-foreground">
									Only lowercase letters, numbers, and hyphens
								</p>
								<InputError message={errors.slug} className="mt-2" />
							</div>

							<div className="grid gap-2">
								<Label htmlFor="description">Description (Optional)</Label>
								<Textarea
									id="description"
									tabIndex={3}
									name="description"
									placeholder="Describe your workspace..."
									className="min-h-24 resize-none"
								/>
								<InputError message={errors.description} className="mt-2" />
							</div>

							<Button type="submit" className="mt-2 w-full" tabIndex={4}>
								{processing && <Spinner />}
								Create Workspace
							</Button>
						</div>
					</>
				)}
			</Form>
		</AuthLayout>
	);
}
