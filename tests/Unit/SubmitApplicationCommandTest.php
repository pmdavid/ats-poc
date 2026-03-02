<?php

namespace Tests\Unit;

use App\Modules\JobApplication\Application\Commands\SubmitApplicationCommand;
use Tests\TestCase;

class SubmitApplicationCommandTest extends TestCase
{
    public function test_it_correctly_maps_input_data()
    {
        $command = new SubmitApplicationCommand('Name', 'email@test.com', 'Backend Developer', 'CV text', 'Note');

        $this->assertEquals('Name', $command->fullName);
        $this->assertEquals('email@test.com', $command->email);
        $this->assertEquals('Backend Developer', $command->position);
        $this->assertEquals('CV text', $command->cvText);
        $this->assertEquals('Note', $command->notes);
    }
}
