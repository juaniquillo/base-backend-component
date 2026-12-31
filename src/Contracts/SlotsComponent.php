<?php

declare(strict_types=1);

namespace Juaniquillo\BaseBackendComponent\Contracts;

/**
 * Allows components to carry named slots: content addressed by name
 * alongside the default slot defined by ContentComponent. Rendering
 * engines map each slot name to their own named-slot mechanism (for
 * example Blade named slots); this contract only stores the state.
 *
 * Slot content uses the same shapes as default content (scalar values,
 * components, or arrays of them). Slots are deliberately left out of
 * toArray(), keeping exports JSON-safe and round-trippable, and they
 * never flow through the attribute channels: slot names are not HTML
 * attributes.
 */
interface SlotsComponent
{
    /**
     * @param string|int|BackendComponent|array<string|int, string|int|BackendComponent> $content
     */
    public function setSlot(string $name, string|int|BackendComponent|array $content): static;

    /**
     * @return string|int|BackendComponent|array<string|int, string|int|BackendComponent>|null
     */
    public function getSlot(string $name): string|int|BackendComponent|array|null;

    public function hasSlot(string $name): bool;

    /**
     * @return array<string, string|int|BackendComponent|array<string|int, string|int|BackendComponent>>
     */
    public function getSlots(): array;

    /**
     * @param array<string, string|int|BackendComponent|array<string|int, string|int|BackendComponent>> $slots
     */
    public function setSlots(array $slots): static;

    /**
     * Accumulate (append) content into a named slot instead of replacing it.
     */
    public function addToSlot(string $name, string|int|BackendComponent $content): static;
}
