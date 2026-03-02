<?php

namespace App\Livewire;

use App\Modules\JobApplication\Infrastructure\Persistence\EloquentApplicationModel;
use Livewire\Component;

class ApplicationDetail extends Component
{
    public $application;

    public function mount($id)
    {
        $this->application = EloquentApplicationModel::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.application-detail');
    }
}
