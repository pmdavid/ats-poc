<?php

namespace App\Livewire;

use App\Modules\JobApplication\Application\Commands\SubmitApplicationCommand;
use App\Modules\JobApplication\Application\SubmitApplicationUseCase;
use Livewire\Component;

class JobApplicationForm extends Component
{
    public $fullName = '';
    public $email = '';
    public $position = '';
    public $cvText = '';
    public $notes = '';

    protected $rules = [
        'fullName' => 'required|min:3',
        'email' => 'required|email',
        'position' => 'required',
        'cvText' => 'required|min:20',
    ];

    public function submit(SubmitApplicationUseCase $submitApplicationUseCase)
    {
        // NOTA: Si hubiera verificaciones mas complejas usaria un FormRequest personalizado, pero para este caso es suficiente con el validate estandar
        $this->validate();

        $command = new SubmitApplicationCommand(
            $this->fullName,
            $this->email,
            $this->position,
            $this->cvText,
            $this->notes
        );

        $submitApplicationUseCase->handle($command);

        session()->flash('message', 'Aplicacion enviada con éxito. Nuestra IA está analizando tu perfil de candidato');

        return redirect()->to('/applications');
    }
    public function render()
    {
        return view('livewire.job-application-form');
    }
}
