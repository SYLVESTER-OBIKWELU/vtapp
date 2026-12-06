<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Projects')]
class ProjectIndex extends Component
{
    use WithPagination;

    public const CATEGORIES = [
        'web' => 'Web',
        'mobile' => 'Mobile',
        'cross-platform' => 'Cross-platform',
        'open-source' => 'Open source',
        'design' => 'Design',
        'other' => 'Other',
    ];

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $category = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: 10)]
    public int $perPage = 10;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    /** Uploaded files live on the public disk; bundled (/home/...) paths and URLs are never deleted. */
    private static function isStoredPath(?string $path): bool
    {
        return $path && ! str_starts_with($path, '/') && ! preg_match('#^https?://#i', $path);
    }

    private function toggle(int $id, string $column, string $on, string $off): void
    {
        $project = Project::find($id, ['id', 'title', $column]);
        if (! $project) {
            return;
        }
        $project->{$column} = ! $project->{$column};
        $project->save();

        $this->dispatch('alert', text: '"' . $project->title . '" ' . ($project->{$column} ? $on : $off) . '.', icon: 'success');
    }

    public function toggleActive(int $id): void
    {
        $this->toggle($id, 'is_active', 'is now active', 'is now hidden');
    }

    public function toggleHomepage(int $id): void
    {
        $this->toggle($id, 'show_on_homepage', 'now shows on the homepage', 'removed from the homepage');
    }

    public function togglePortfolio(int $id): void
    {
        $this->toggle($id, 'show_on_portfolio', 'now shows on the portfolio', 'removed from the portfolio');
    }

    public function showOnBoth(int $id): void
    {
        Project::whereKey($id)->update(['show_on_homepage' => true, 'show_on_portfolio' => true]);
        $this->dispatch('alert', text: 'Project added to the homepage and portfolio.', icon: 'success');
    }

    /** Move a project earlier (-1) or later (+1) in the display order. */
    public function nudgeOrder(int $id, int $direction): void
    {
        $project = Project::find($id, ['id', 'display_order']);
        if ($project) {
            $project->display_order = max(0, $project->display_order + ($direction < 0 ? -1 : 1));
            $project->save();
        }
    }

    public function deleteProject(int $id): void
    {
        $project = Project::with('images:id,project_id,image_path')->find($id);
        if (! $project) {
            return;
        }

        $disk = Storage::disk('public');
        foreach ($project->images as $image) {
            if (self::isStoredPath($image->image_path) && $disk->exists($image->image_path)) {
                $disk->delete($image->image_path);
            }
        }
        if (self::isStoredPath($project->featured_image) && $disk->exists($project->featured_image)) {
            $disk->delete($project->featured_image);
        }

        $title = $project->title;
        $project->delete();

        $this->dispatch('alert', text: "\"{$title}\" was deleted.", icon: 'success');
    }

    public function render()
    {
        $projects = Project::query()
            ->select(['id', 'title', 'slug', 'short_description', 'category', 'technologies', 'featured_image', 'live_url', 'display_order', 'is_active', 'show_on_homepage', 'show_on_portfolio', 'created_at'])
            ->search($this->search)
            ->category($this->category)
            ->when($this->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($this->status === 'homepage', fn ($q) => $q->where('show_on_homepage', true))
            ->when($this->status === 'portfolio', fn ($q) => $q->where('show_on_portfolio', true))
            ->ordered()
            ->paginate($this->perPage);

        $counts = Project::query()->selectRaw(
            'COUNT(*) as total, SUM(is_active = 1) as active, SUM(show_on_homepage = 1) as homepage, SUM(show_on_portfolio = 1) as portfolio'
        )->first();

        return view('livewire.admin.projects.project-index', [
            'projects' => $projects,
            'counts' => $counts,
            'categories' => self::CATEGORIES,
        ]);
    }
}
