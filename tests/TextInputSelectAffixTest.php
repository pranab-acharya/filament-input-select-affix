<?php

use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Marvinosswald\FilamentInputSelectAffix\Tests\Fixtures\Livewire;
use Marvinosswald\FilamentInputSelectAffix\TextInputSelectAffix;

function makeUnitSelect(): Select
{
    return Select::make('unit')
        ->options(['mm' => 'mm', 'm' => 'm'])
        ->default('mm');
}

function makeAffixSchema(TextInputSelectAffix $field, ?Livewire $livewire = null): Schema
{
    $schema = Schema::make($livewire ?? Livewire::make())
        ->statePath('data')
        ->components([$field]);

    // Filament binds a component to its schema container lazily, when the schema resolves its components
    // (in a real request this happens on render / hydration). Do it here so the field's state path resolves.
    $schema->getComponents(withActions: false, withHidden: true);

    return $schema;
}

beforeEach(function (): void {
    view()->share('errors', (new ViewErrorBag)->put('default', new MessageBag));
});

it('works without a select like a normal text field', function () {
    $field = TextInputSelectAffix::make('weight');

    makeAffixSchema($field);

    expect($field->getStatePath())->toBe('data.weight')
        ->and($field->hasSelect())->toBeFalse()
        ->and($field->getSuffixLabel())->toBeNull()
        ->and($field->getPrefixLabel())->toBeNull();
});

it('accepts a select instance or a closure returning a select', function () {
    expect(TextInputSelectAffix::make('weight')->select(makeUnitSelect())->hasSelect())->toBeTrue()
        ->and(TextInputSelectAffix::make('weight')->select(fn () => makeUnitSelect())->hasSelect())->toBeTrue();
});

it('rejects anything that is not a select', function () {
    $field = TextInputSelectAffix::make('weight')->select(fn () => 'not a select');

    makeAffixSchema($field);

    $field->getSelectComponent();
})->throws(RuntimeException::class, 'Passed component must be of type Select');

it('places the select next to the input in state, not below it', function () {
    $field = TextInputSelectAffix::make('weight')->select(makeUnitSelect());

    makeAffixSchema($field);

    $select = $field->getSelectComponent()->getComponents(withActions: false)[0];

    expect($select)->toBeInstanceOf(Select::class)
        ->and($select->getStatePath())->toBe('data.unit');
});

it('contributes the rules and attributes of both the input and the select to validation', function () {
    $field = TextInputSelectAffix::make('weight')
        ->required()
        ->select(makeUnitSelect()->required()->label('Unit'));

    $schema = makeAffixSchema($field);

    $rules = $schema->getValidationRules();

    expect($rules)->toHaveKeys(['data.weight', 'data.unit'])
        ->and($rules['data.weight'])->toContain('required')
        ->and($rules['data.unit'])->toContain('required')
        ->and($schema->getValidationAttributes())->toHaveKeys(['data.weight', 'data.unit']);
});

it('hydrates the default state of the select', function () {
    $livewire = Livewire::make();
    $field = TextInputSelectAffix::make('weight')->select(fn () => makeUnitSelect());

    makeAffixSchema($field, $livewire)->fill();

    expect(data_get($livewire, 'data.unit'))->toBe('mm');
});

it('hydrates the stored state of both the input and the select', function () {
    $livewire = Livewire::make();
    $field = TextInputSelectAffix::make('weight')->select(fn () => makeUnitSelect());

    makeAffixSchema($field, $livewire)->fill(['weight' => '5', 'unit' => 'm']);

    expect(data_get($livewire, 'data.weight'))->toBe('5')
        ->and(data_get($livewire, 'data.unit'))->toBe('m');
});

it('renders the select as the suffix by default', function () {
    $field = TextInputSelectAffix::make('weight')->select(fn () => makeUnitSelect());

    $html = makeAffixSchema($field)->toHtml();

    expect($html)
        ->toContain('wire:model="data.weight"')
        ->toContain('wire:model="data.unit"')
        ->toContain('fi-input-wrp-suffix')
        ->toContain('fi-input-wrp-actions')
        ->toContain('value="mm"')
        ->and(strpos($html, 'wire:model="data.unit"'))->toBeGreaterThan(strpos($html, 'wire:model="data.weight"'));
});

it('renders the select as the prefix when positioned there', function () {
    $field = TextInputSelectAffix::make('weight')
        ->position('prefix')
        ->select(fn () => makeUnitSelect());

    $html = makeAffixSchema($field)->toHtml();

    expect($html)
        ->toContain('fi-input-wrp-prefix')
        ->toContain('wire:model="data.unit"')
        ->and(strpos($html, 'wire:model="data.unit"'))->toBeLessThan(strpos($html, 'wire:model="data.weight"'));
});
