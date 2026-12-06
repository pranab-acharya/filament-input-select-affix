<?php

namespace Marvinosswald\FilamentInputSelectAffix;

use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Arr;

class TextInputSelectAffix extends TextInput
{
    /**
     * Strips the select's own border, ring and background, so it blends into the surrounding input wrapper.
     */
    public const SELECT_STYLE = 'border: none !important; background: transparent !important; box-shadow: none !important;';

    /**
     * Filament 4 renders text inputs through `toEmbeddedHtml()` (no Blade view), so this package no longer
     * ships its own view. The select is injected as the input's prefix / suffix instead.
     */
    protected ?string $publishedViewOverrideCheckPath = null;

    protected ?Closure $selectComponentClosure = null;

    protected ?Select $selectComponent = null;

    protected string $position = 'suffix';

    public function select(Closure | Select $closure): static
    {
        if ($closure instanceof Select) {
            $this->selectComponentClosure = fn () => $closure;

            return $this;
        }

        $this->selectComponentClosure = $closure;

        return $this;
    }

    public function position(string $position = 'suffix'): static
    {
        $this->position = $position;

        return $this;
    }

    public function hasSelect(): bool
    {
        return $this->selectComponentClosure !== null;
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    /**
     * Returns a schema that wraps the select, bound to the same state container as this input.
     * The select is a sibling of this input in state (`data.duration` + `data.unit`), not a child.
     */
    public function getSelectComponent(): Schema
    {
        $evaluated = $this->evaluate($this->selectComponentClosure);

        if (! $evaluated instanceof Select) {
            throw new \RuntimeException('Passed component must be of type Select');
        }

        $this->selectComponent = $evaluated
            ->hiddenLabel()
            ->extraAttributes(array_merge($evaluated->getExtraAttributes(), [
                'style' => static::SELECT_STYLE,
            ]));

        $schema = Schema::make($this->getLivewire())
            ->statePath($this->getSelectContainerStatePath())
            ->components([$this->selectComponent]);

        // Binds the select to the schema (sets its container), so its state path resolves.
        $schema->getComponents(withActions: false, withHidden: true);

        return $schema;
    }

    public function getPrefixLabel(): string | Htmlable | null
    {
        if ($this->hasSelect() && ($this->getPosition() === 'prefix')) {
            return $this->makeSelectAffix();
        }

        return parent::getPrefixLabel();
    }

    public function getSuffixLabel(): string | Htmlable | null
    {
        if ($this->hasSelect() && ($this->getPosition() !== 'prefix')) {
            return $this->makeSelectAffix();
        }

        return parent::getSuffixLabel();
    }

    /**
     * @param  array<string, string>  $attributes
     */
    public function dehydrateValidationAttributes(array &$attributes): void
    {
        parent::dehydrateValidationAttributes($attributes);

        if ($select = $this->resolveSelect(forValidation: true)) {
            $select->dehydrateValidationAttributes($attributes);
        }
    }

    /**
     * @param  array<string, string>  $messages
     */
    public function dehydrateValidationMessages(array &$messages): void
    {
        parent::dehydrateValidationMessages($messages);

        if ($select = $this->resolveSelect(forValidation: true)) {
            $select->dehydrateValidationMessages($messages);
        }
    }

    /**
     * @param  array<string, array<mixed>>  $rules
     */
    public function dehydrateValidationRules(array &$rules): void
    {
        parent::dehydrateValidationRules($rules);

        if ($select = $this->resolveSelect(forValidation: true)) {
            $select->dehydrateValidationRules($rules);
        }
    }

    /**
     * @param  array<string, mixed> | null  $hydratedDefaultState
     * @param  array<string, true>  $appliedStateCastPaths
     */
    public function hydrateState(?array &$hydratedDefaultState, bool $shouldCallHydrationHooks = true, bool $shouldApplyStateCasts = true, array &$appliedStateCastPaths = []): void
    {
        parent::hydrateState($hydratedDefaultState, $shouldCallHydrationHooks, $shouldApplyStateCasts, $appliedStateCastPaths);

        $this->resolveSelect()?->hydrateState($hydratedDefaultState, $shouldCallHydrationHooks, $shouldApplyStateCasts, $appliedStateCastPaths);
    }

    /**
     * @param  array<string>  $statePaths
     */
    public function hydrateStatePartially(array $statePaths, bool $shouldCallHydrationHooks = true): void
    {
        parent::hydrateStatePartially($statePaths, $shouldCallHydrationHooks);

        $this->resolveSelect()?->hydrateStatePartially($statePaths, $shouldCallHydrationHooks);
    }

    /**
     * The state path of the container the select lives in: this input's path without its last segment.
     */
    protected function getSelectContainerStatePath(): ?string
    {
        $path = explode('.', (string) $this->getStatePath());

        array_pop($path);

        return filled($path) ? implode('.', $path) : null;
    }

    /**
     * Resolves the select (re-evaluating the closure, as it may depend on current state) when it takes part
     * in validation and hydration. Returns null when there is no select (or, for validation, when it is excluded).
     */
    protected function resolveSelect(bool $forValidation = false): ?Select
    {
        if (! $this->hasSelect()) {
            return null;
        }

        /** @var Select | null $select */
        $select = Arr::first($this->getSelectComponent()->getComponents(withActions: false, withHidden: true));

        if ($forValidation && $select?->isNeitherDehydratedNorValidated()) {
            return null;
        }

        return $select;
    }

    /**
     * Lazy, so the select is only built (and its closure evaluated) when the affix is actually printed.
     * The `fi-input-wrp-actions` class makes Filament's affix click handler (which focuses the text input)
     * ignore clicks on the select, and keeps the wrapper's focus ring off while the select is focused.
     */
    protected function makeSelectAffix(): Htmlable
    {
        $getHtml = function (): string {
            $select = Arr::first($this->getSelectComponent()->getComponents(withActions: false));

            if (! $select) {
                return '';
            }

            return '<div class="fi-input-wrp-actions">' . $select->toHtml() . '</div>';
        };

        return new class($getHtml) implements Htmlable
        {
            public function __construct(protected Closure $getHtml) {}

            public function toHtml(): string
            {
                return ($this->getHtml)();
            }
        };
    }
}
