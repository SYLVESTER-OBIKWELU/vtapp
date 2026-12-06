<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Edit project')]
class ProjectEdit extends Component
{
    use WithFileUploads;

    public Project $project;

    public string $title = '';
    public string $slug = '';
    public string $short_description = '';
    public string $full_description = '';
    public string $category = 'web';
    public string $technologies = '';
    public string $live_url = '';
    public string $github_url = '';
    public string $video_url = '';
    public string $guide_content = '';
    public $featured_image;
    public $new_gallery_images = [];
    public string $gradient_color = 'from-cyan-500 to-blue-500';
    public $display_order = 0; // untyped: an emptied number input sends ""
    public bool $is_active = true;
    public bool $show_on_homepage = false;
    public bool $show_on_portfolio = true;

    protected function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'slug' => 'nullable|alpha_dash|max:255|unique:projects,slug,' . $this->project->id,
            'short_description' => 'nullable|max:500',
            'full_description' => 'nullable',
            'category' => 'required|in:' . implode(',', array_keys(ProjectIndex::CATEGORIES)),
            'technologies' => 'nullable|max:1000',
            'live_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'guide_content' => 'nullable',
            'featured_image' => 'nullable|image|max:4096',
            'new_gallery_images.*' => 'nullable|image|max:4096',
            'gradient_color' => 'required',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'show_on_portfolio' => 'boolean',
        ];
    }

    public function mount(Project $project): void
    {
        $this->project = $project;
        $this->title = (string) $project->title;
        $this->slug = (string) $project->slug;
        $this->short_description = (string) $project->short_description;
        $this->full_description = (string) $project->full_description;
        $this->category = array_key_exists($project->category, ProjectIndex::CATEGORIES) ? $project->category : 'other';
        $this->technologies = implode(', ', $project->technologies_array);
        $this->live_url = (string) $project->live_url;
        $this->github_url = (string) $project->github_url;
        $this->video_url = (string) $project->video_url;
        $this->guide_content = (string) $project->guide_content;
        $this->gradient_color = $project->gradient_color ?: 'from-cyan-500 to-blue-500';
        $this->display_order = (int) $project->display_order;
        $this->is_active = (bool) $project->is_active;
        $this->show_on_homepage = (bool) $project->show_on_homepage;
        $this->show_on_portfolio = (bool) $project->show_on_portfolio;
    }

    /** Uploaded files live on the public disk; bundled (/home/...) paths and URLs are never deleted. */
    private static function isStoredPath(?string $path): bool
    {
        return $path && ! str_starts_with($path, '/') && ! preg_match('#^https?://#i', $path);
    }

    public function generateSlug(): void
    {
        $this->slug = Str::slug($this->title);
    }

    /** Discard a newly chosen (not yet saved) featured image. */
    public function clearNewFeaturedImage(): void
    {
        $this->featured_image = null;
    }

    /** Remove the saved featured image. */
    public function removeFeaturedImage(): void
    {
        $path = $this->project->featured_image;
        if (self::isStoredPath($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        $this->project->update(['featured_image' => null]);
        $this->featured_image = null;
        $this->dispatch('alert', text: 'Featured image removed.', icon: 'success');
    }

    public function removeExistingImage(int $imageId): void
    {
        $image = ProjectImage::where('project_id', $this->project->id)->find($imageId);
        if (! $image) {
            return;
        }
        if (self::isStoredPath($image->image_path) && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();
        $this->dispatch('alert', text: 'Image removed.', icon: 'success');
    }

    public function setAsPrimary(int $imageId): void
    {
        $image = ProjectImage::where('project_id', $this->project->id)->find($imageId);
        if (! $image) {
            return;
        }
        $this->project->images()->where('is_primary', true)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        $this->dispatch('alert', text: 'Primary gallery image updated.', icon: 'success');
    }

    public function removeNewGalleryImage(int $index): void
    {
        array_splice($this->new_gallery_images, $index, 1);
    }

    public function save(): void
    {
        $this->validate();

        $featuredImagePath = $this->project->featured_image;
        if ($this->featured_image) {
            if (self::isStoredPath($featuredImagePath) && Storage::disk('public')->exists($featuredImagePath)) {
                Storage::disk('public')->delete($featuredImagePath);
            }
            $featuredImagePath = $this->featured_image->store('projects/featured', 'public');
        }

        $this->project->update([
            'title' => $this->title,
            'slug' => $this->slug ?: Str::slug($this->title),
            'short_description' => $this->short_description ?: null,
            'full_description' => $this->full_description ?: null,
            'category' => $this->category,
            'technologies' => ProjectCreate::parseTechnologies($this->technologies),
            'live_url' => $this->live_url ?: null,
            'github_url' => $this->github_url ?: null,
            'video_url' => $this->video_url ?: null,
            'guide_content' => $this->guide_content ?: null,
            'featured_image' => $featuredImagePath,
            'gradient_color' => $this->gradient_color,
            'display_order' => (int) $this->display_order,
            'is_active' => $this->is_active,
            'show_on_homepage' => $this->show_on_homepage,
            'show_on_portfolio' => $this->show_on_portfolio,
        ]);

        if ($this->new_gallery_images) {
            $order = (int) ($this->project->images()->max('display_order') ?? -1);
            foreach ($this->new_gallery_images as $image) {
                $order++;
                $this->project->images()->create([
                    'image_path' => $image->store('projects/gallery', 'public'),
                    'alt_text' => $this->title . ' - Image ' . ($order + 1),
                    'is_primary' => false,
                    'display_order' => $order,
                ]);
            }
        }

        session()->flash('success', "\"{$this->project->title}\" was updated.");
        $this->redirectRoute('admin.projects.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.projects.project-edit', [
            'categories' => ProjectIndex::CATEGORIES,
            'gradientOptions' => ProjectCreate::gradientOptions(),
            'existingImages' => $this->project->images()->get(['id', 'image_path', 'alt_text', 'is_primary', 'display_order']),
        ]);
    }
}
