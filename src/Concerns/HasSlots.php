<?php

declare(strict_types=1);

namespace Juaniquillo\BaseBackendComponent\Concerns;

use Juaniquillo\BaseBackendComponent\Contracts\BackendComponent;
use Juaniquillo\BaseBackendComponent\Contracts\SlotsComponent;

/**
 * @see SlotsComponent
 */
trait HasSlots
{
    /**
     * @var array<string, string|int|BackendComponent|array<string|int, string|int|BackendComponent>>
     */
    private array $slots = [];

    /**
     * @param string|int|BackendComponent|array<string|int, string|int|BackendComponent> $content
     */
    public function setSlot(string $name, string|int|BackendComponent|array $content): static
    {
        $this->slots[$name] = $content;

        return $this;
    }

    /**
     * @return string|int|BackendComponent|array<string|int, string|int|BackendComponent>|null
     */
    public function getSlot(string $name): string|int|BackendComponent|array|null
    {
        return $this->slots[$name] ?? null;
    }

    public function hasSlot(string $name): bool
    {
        return isset($this->slots[$name]);
    }

    /**
     * @return array<string, string|int|BackendComponent|array<string|int, string|int|BackendComponent>>
     */
    public function getSlots(): array
    {
        return $this->slots;
    }

    /**
     * @param array<string, string|int|BackendComponent|array<string|int, string|int|BackendComponent>> $slots
     */
    public function setSlots(array $slots): static
    {
        foreach ($slots as $name => $content) {
            $this->setSlot($name, $content);
        }

        return $this;
    }

    /**
     * Accumulate (append) content into a named slot instead of replacing it.
     */
    public function addToSlot(string $name, string|int|BackendComponent $content): static
    {
        $existing = $this->slots[$name] ?? [];

        $existing = \is_array($existing) ? $existing : [$existing];
        $existing[] = $content;

        $this->slots[$name] = $existing;

        return $this;
    }
}
