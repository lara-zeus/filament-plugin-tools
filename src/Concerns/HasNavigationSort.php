<?php

namespace LaraZeus\FilamentPluginTools\Concerns;

use Closure;

trait HasNavigationSort
{
    /**
     * @var array<string, Closure | int | null> | int | Closure | null
     */
    protected array | int | Closure | null $navigationSort = null;

    /**
     * @param  array<string, Closure | int | null> | int | Closure | null  $sort
     */
    public function navigationSort(array | int | Closure | null $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(?string $resource = null, ?int $default = null): ?int
    {
        $sort = $this->evaluate($this->navigationSort, [
            'resource' => $resource,
        ]);

        if (is_array($sort)) {
            if ($resource === null || ! array_key_exists($resource, $sort)) {
                return $default;
            }

            $value = $this->evaluate($sort[$resource], [
                'resource' => $resource,
            ]);

            return is_int($value) ? $value : null;
        }

        return is_int($sort) ? $sort : $default;
    }
}
