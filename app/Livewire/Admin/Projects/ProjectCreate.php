<?php

namespace App\Livewire\Admin\Projects;

use App\Models\Project;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('New project')]
class ProjectCreate extends Component
{
    use WithFileUploads;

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
    public $gallery_images = [];
    public string $gradient_color = 'from-cyan-500 to-blue-500';
    public $display_order = 0; // untyped: an emptied number input sends ""
    public bool $is_active = true;
    public bool $show_on_homepage = false;
    public bool $show_on_portfolio = true;

    protected function rules(): array
    {
        return [
            'title' => 'required|min:3|max:255',
            'slug' => 'nullable|alpha_dash|unique:projects,slug|max:255',
            'short_description' => 'nullable|max:500',
            'full_description' => 'nullable',
            'category' => 'required|in:' . implode(',', array_keys(ProjectIndex::CATEGORIES)),
            'technologies' => 'nullable|max:1000',
            'live_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'guide_content' => 'nullable',
            'featured_image' => 'nullable|image|max:4096',
            'gallery_images.*' => 'nullable|image|max:4096',
            'gradient_color' => 'required',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'show_on_homepage' => 'boolean',
            'show_on_portfolio' => 'boolean',
        ];
    }

    public function updatedTitle(): void
    {
        if ($this->slug === '') {
            $this->slug = Str::slug($this->title);
        }
    }

    public function generateSlug(): void
    {
        $this->slug = Str::slug($this->title);
    }

    public function removeFeaturedImage(): void
    {
        $this->featured_image = null;
    }

    public function removeGalleryImage(int $index): void
    {
        array_splice($this->gallery_images, $index, 1);
    }

    public function save(): void
    {
        $this->validate();

        $featuredImagePath = $this->featured_image?->store('projects/featured', 'public');

        $project = Project::create([
            'title' => $this->title,
            'slug' => $this->slug ?: Str::slug($this->title),
            'short_description' => $this->short_description ?: null,
            'full_description' => $this->full_description ?: null,
            'category' => $this->category,
            'technologies' => self::parseTechnologies($this->technologies),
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

        foreach ($this->gallery_images as $index => $image) {
            $project->images()->create([
                'image_path' => $image->store('projects/gallery', 'public'),
                'alt_text' => $this->title . ' - Image ' . ($index + 1),
                'is_primary' => $index === 0 && ! $featuredImagePath,
                'display_order' => $index,
            ]);
        }

        session()->flash('success', "\"{$project->title}\" was created.");
        $this->redirectRoute('admin.projects.index', navigate: true);
    }

    /** "Laravel, React , ,Tailwind" -> ['Laravel', 'React', 'Tailwind'] */
    public static function parseTechnologies(string $value): array
    {
        return array_values(array_unique(array_filter(array_map('trim', explode(',', $value)), 'strlen')));
    }

    public static function gradientOptions(): array
    {
        return [
            'from-cyan-500 to-blue-500' => 'Cyan to blue',
            'from-purple-500 to-pink-500' => 'Purple to pink',
            'from-green-500 to-teal-500' => 'Green to teal',
            'from-orange-500 to-red-500' => 'Orange to red',
            'from-yellow-500 to-orange-500' => 'Yellow to orange',
            'from-indigo-500 to-purple-500' => 'Indigo to purple',
            'from-pink-500 to-rose-500' => 'Pink to rose',
            'from-teal-500 to-cyan-500' => 'Teal to cyan',
            'from-emerald-500 to-teal-500' => 'Emerald to teal',
            'from-violet-500 to-purple-500' => 'Violet to purple',
        ];
    }

    public function render()
    {
        return view('livewire.admin.projects.project-create', [
            'categories' => ProjectIndex::CATEGORIES,
            'gradientOptions' => self::gradientOptions(),
        ]);
    }
}
