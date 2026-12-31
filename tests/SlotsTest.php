<?php

declare(strict_types=1);

namespace Juaniquillo\BaseBackendComponent\Tests;

use Juaniquillo\BaseBackendComponent\BaseBackendComponent;
use Juaniquillo\BaseBackendComponent\Concerns\HasSlots;
use Juaniquillo\BaseBackendComponent\Contracts\SlotsComponent;
use PHPUnit\Framework\TestCase;

final class SlotsTest extends TestCase
{
    public function testSetAndGetSlot(): void
    {
        $component = new SlotStubComponent();

        $this->assertSame($component, $component->setSlot('trigger', 'Open'));

        $this->assertSame('Open', $component->getSlot('trigger'));
        $this->assertTrue($component->hasSlot('trigger'));
    }

    public function testGetMissingSlotReturnsNull(): void
    {
        $component = new SlotStubComponent();

        $this->assertNull($component->getSlot('missing'));
        $this->assertFalse($component->hasSlot('missing'));
        $this->assertSame([], $component->getSlots());
    }

    public function testSetSlotOverwritesPerName(): void
    {
        $component = new SlotStubComponent();

        $component->setSlot('trigger', 'First');
        $component->setSlot('trigger', 'Second');

        $this->assertSame(['trigger' => 'Second'], $component->getSlots());
    }

    public function testSetSlotsInBatch(): void
    {
        $component = new SlotStubComponent();

        $this->assertSame($component, $component->setSlots([
            'trigger' => 'Open',
            'footer' => 'Footer content',
        ]));

        $this->assertSame(
            ['trigger' => 'Open', 'footer' => 'Footer content'],
            $component->getSlots()
        );

        $component->setSlots(['trigger' => 'Replaced']);

        $this->assertSame(
            ['trigger' => 'Replaced', 'footer' => 'Footer content'],
            $component->getSlots()
        );
    }

    public function testAddToSlotOnEmptySlot(): void
    {
        $component = new SlotStubComponent();

        $this->assertSame($component, $component->addToSlot('trigger', 'First'));

        $this->assertSame(['First'], $component->getSlot('trigger'));
    }

    public function testAddToSlotOnScalarSlot(): void
    {
        $component = new SlotStubComponent();
        $component->setSlot('trigger', 'First');

        $component->addToSlot('trigger', 'Second');

        $this->assertSame(['First', 'Second'], $component->getSlot('trigger'));
    }

    public function testAddToSlotOnArraySlot(): void
    {
        $component = new SlotStubComponent();
        $component->setSlot('trigger', ['First', 'Second']);

        $component->addToSlot('trigger', 'Third');

        $this->assertSame(['First', 'Second', 'Third'], $component->getSlot('trigger'));
    }

    public function testSlotsAcceptComponentsAndArrays(): void
    {
        $component = new SlotStubComponent();
        $child = new BaseBackendComponent('span');

        $component->setSlot('trigger', $child);
        $component->setSlot('items', ['label', $child, 3]);

        $this->assertSame($child, $component->getSlot('trigger'));
        $this->assertSame(['label', $child, 3], $component->getSlot('items'));
    }
}

final class SlotStubComponent implements SlotsComponent
{
    use HasSlots;
}
