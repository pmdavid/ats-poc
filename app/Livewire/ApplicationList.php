<?php

namespace App\Livewire;

use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationModel;
use Livewire\Component;
use Livewire\WithPagination;

class ApplicationList extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $position = '';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingStatus() { $this->resetPage(); }
    public function updatingPosition() { $this->resetPage(); }

    public function goToDetail($id)
    {
        return $this->redirect('/applications/' . $id, navigate: true);
    }

    public function render()
    {
        $query = EloquentApplicationModel::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->position) {
            $query->where('position', $this->position);
        }

        if ($this->status === 'processed') {
            $query->whereNotNull('ai_score');
        } elseif ($this->status === 'pending') {
            $query->whereNull('ai_score');
        }

        $applications = $query->latest()->paginate(10);

        return view('livewire.application-list', [
            'applications' => $applications
        ]);
    }
}
