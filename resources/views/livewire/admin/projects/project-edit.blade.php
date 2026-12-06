<div>
    <x-admin.page-header :title="$project->title" subtitle="Edit project details, images and where it appears.">
        <x-slot:actions>
            <a href="{{ route('admin.projects.index') }}" wire:navigate class="btn btn-ghost"><i class="icon icon-arrow-left" aria-hidden="true"></i> All projects</a>
            @if ($project->live_url && $project->live_url !== '#')
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener" class="btn btn-secondary"><i class="icon icon-box-arrow-up-right" aria-hidden="true"></i> Live site</a>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    @include('components.admin.project-form', ['editing' => true])
</div>
