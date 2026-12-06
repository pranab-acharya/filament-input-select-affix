<?php

namespace Marvinosswald\FilamentInputSelectAffix\Tests\Fixtures;

use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Livewire\Component;

class Livewire extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    /**
     * @var array<string, mixed> | null
     */
    public $data;

    public static function make(): static
    {
        return new static;
    }

    public function render(): string
    {
        return '<div></div>';
    }
}
