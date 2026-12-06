<div>
    <x-admin.page-header title="Projects" subtitle="Work shown on the homepage carousel and your portfolio.">
        <x-slot:actions>
            <a href="{{ route('admin.projects.create') }}" wire:navigate class="btn btn-primary"><i class="icon icon-plus-lg" aria-hidden="true"></i> New project</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat label="All projects" :value="(int) $counts->total" icon="icon-kanban" />
        <x-admin.stat label="Active" :value="(int) $counts->active" icon="icon-check2-circle" tone="green" hint="Visible on the website" />
        <x-admin.stat label="On homepage" :value="(int) $counts->homepage" icon="icon-house" tone="sky" hint="Carousel shows up to 12" />
        <x-admin.stat label="On portfolio" :value="(int) $counts->portfolio" icon="icon-person-badge" tone="violet" />
    </div>

    <section class="card">
        <div class="flex flex-col gap-3 border-b border-line p-4 lg:flex-row lg:items-center lg:justify-between sm:px-5">
            <div class="seg overflow-x-auto" role="group" aria-label="Filter by status">
                @foreach (['' => 'All', 'active' => 'Active', 'inactive' => 'Hidden', 'homepage' => 'Homepage', 'portfolio' => 'Portfolio'] as $value => $label)
                    <button type="button" wire:click="$set('status', '{{ $value }}')" aria-pressed="{{ $status === $value ? 'true' : 'false' }}" class="whitespace-nowrap">{{ $label }}</button>
                @endforeach
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search projects" />
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="sr-only">Category</span>
                    <select wire:model.live="category" class="field field-sm sm:w-44">
                        <option value="">All categories</option>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <x-admin.per-page wire:model.live="perPage" />
            </div>
        </div>

        <div wire:loading.delay.class="opacity-60" class="transition-opacity">
            @if ($projects->count())
                <div class="table-wrap">
                    <table class="adm-table min-w-[56rem]">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Category</th>
                                <th class="text-center">Active</th>
                                <th class="text-center">Homepage</th>
                                <th class="text-center">Portfolio</th>
                                <th class="text-center">Order</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $project)
                                @php $tags = $project->technologies_array; @endphp
                                <tr wire:key="project-{{ $project->id }}" @class(['opacity-60' => ! $project->is_active])>
                                    <td>
                                        <div class="flex items-center gap-3.5">
                                            <div class="h-12 w-20 shrink-0 overflow-hidden rounded-md border border-line bg-surface">
                                                @if ($project->featured_image_url)
                                                    <img src="{{ $project->featured_image_url }}" alt="" loading="lazy" decoding="async" class="size-full object-cover object-top">
                                                @else
                                                    <span class="flex size-full items-center justify-center text-lg text-subtle"><i class="icon icon-image" aria-hidden="true"></i></span>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <a href="{{ route('admin.projects.edit', $project) }}" wire:navigate class="block max-w-xs truncate font-medium text-fg hover:text-accent">{{ $project->title }}</a>
                                                @if ($tags)
                                                    <p class="mt-1 flex flex-wrap gap-1">
                                                        @foreach (array_slice($tags, 0, 3) as $tag)
                                                            <span class="tag">{{ $tag }}</span>
                                                        @endforeach
                                                        @if (count($tags) > 3)
                                                            <span class="text-xs text-subtle">+{{ count($tags) - 3 }}</span>
                                                        @endif
                                                    </p>
                                                @elseif ($project->short_description)
                                                    <p class="max-w-xs truncate text-xs text-subtle">{{ $project->short_description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-neutral">{{ $categories[$project->category] ?? ucfirst((string) $project->category) }}</span></td>
                                    <td class="text-center">
                                        <label class="toggle" title="{{ $project->is_active ? 'Active: click to hide' : 'Hidden: click to activate' }}">
                                            <input type="checkbox" @checked($project->is_active) wire:click="toggleActive({{ $project->id }})" aria-label="Active: {{ $project->title }}"><span></span>
                                        </label>
                                    </td>
                                    <td class="text-center">
                                        <label class="toggle" title="Show on homepage">
                                            <input type="checkbox" @checked($project->show_on_homepage) wire:click="toggleHomepage({{ $project->id }})" aria-label="Show on homepage: {{ $project->title }}"><span></span>
                                        </label>
                                    </td>
                                    <td class="text-center">
                                        <label class="toggle" title="Show on portfolio">
                                            <input type="checkbox" @checked($project->show_on_portfolio) wire:click="togglePortfolio({{ $project->id }})" aria-label="Show on portfolio: {{ $project->title }}"><span></span>
                                        </label>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-center gap-0.5">
                                            <button type="button" class="icon-btn size-7" wire:click="nudgeOrder({{ $project->id }}, -1)" @disabled($project->display_order <= 0) title="Move earlier"><i class="icon icon-chevron-up" aria-hidden="true"></i></button>
                                            <span class="w-6 text-center font-mono text-xs tabular-nums text-fg">{{ $project->display_order }}</span>
                                            <button type="button" class="icon-btn size-7" wire:click="nudgeOrder({{ $project->id }}, 1)" title="Move later"><i class="icon icon-chevron-down" aria-hidden="true"></i></button>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap text-right">
                                        @if ($project->live_url && $project->live_url !== '#')
                                            <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="icon-btn" title="Open live site"><i class="icon icon-box-arrow-up-right" aria-hidden="true"></i></a>
                                        @endif
                                        @if (! $project->show_on_homepage || ! $project->show_on_portfolio)
                                            <button type="button" class="icon-btn" wire:click="showOnBoth({{ $project->id }})" title="Show on homepage and portfolio"><i class="icon icon-layers" aria-hidden="true"></i></button>
                                        @endif
                                        <a href="{{ route('admin.projects.edit', $project) }}" wire:navigate class="icon-btn" title="Edit"><i class="icon icon-pencil" aria-hidden="true"></i></a>
                                        <button type="button" class="icon-btn icon-btn-danger" wire:click="deleteProject({{ $project->id }})" wire:confirm="Delete &quot;{{ $project->title }}&quot;? Its uploaded images are removed too. This cannot be undone." title="Delete"><i class="icon icon-trash3" aria-hidden="true"></i></button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $projects->links('components.admin.pagination') }}
            @else
                <x-admin.empty icon="icon-kanban"
                    :title="$search || $category || $status ? 'No projects match your filters' : 'No projects yet'"
                    :text="$search || $category || $status ? 'Try a different search, category or status.' : 'Add your first project to show it on the website.'">
                    @unless ($search || $category || $status)
                        <a href="{{ route('admin.projects.create') }}" wire:navigate class="btn btn-primary"><i class="icon icon-plus-lg" aria-hidden="true"></i> New project</a>
                    @endunless
                </x-admin.empty>
            @endif
        </div>
    </section>
</div>
