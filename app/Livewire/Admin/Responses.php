<?php

namespace App\Livewire\Admin;

use App\Models\Response;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Responses extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 10)]
    public int $perPage = 10;

    public ?int $viewing = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function openResponse(int $id): void
    {
        $this->viewing = $id;
    }

    public function closeResponse(): void
    {
        $this->viewing = null;
    }

    public function render()
    {
        return view('livewire.admin.responses', [
            'responses' => Response::query()
                ->with('contact:id,name,subject,body,created_at')
                ->search($this->search)
                ->latest()
                ->paginate($this->perPage),
            'response' => $this->viewing ? Response::with('contact')->find($this->viewing) : null,
        ]);
    }
}
