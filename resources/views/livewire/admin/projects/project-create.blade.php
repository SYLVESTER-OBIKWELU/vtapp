<div>
    <x-admin.page-header title="New project" subtitle="Add work to the homepage carousel and your portfolio.">
        <x-slot:actions>
            <a href="{{ route('admin.projects.index') }}" wire:navigate class="btn btn-ghost"><i class="icon icon-arrow-left" aria-hidden="true"></i> All projects</a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('components.admin.project-form', ['editing' => false])
</div>
