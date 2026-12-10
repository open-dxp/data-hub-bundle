<?php

declare(strict_types=1);

namespace OpenDxp\Bundle\DataHubBundle\Tests\Feature\GraphQL;

use OpenDxp\Bundle\DataHubBundle\GraphQL\PropertyType\TextType;
use OpenDxp\Bundle\DataHubBundle\GraphQL\Service;
use OpenDxp\Model\Element\Data\MarkerHotspotItem;
use OpenDxp\Model\Property;
use OpenDxp\TestFoundation\Container;

function resolvedPropertyField(string $field, Property|MarkerHotspotItem $value): ?bool
{
    $type = new TextType(Container::get(Service::class));

    return ($type->getField($field)->resolveFn)($value);
}

it('shows that a property is inherited', function () {
    $property = new Property();
    $property->setInherited(true);

    $inherited = resolvedPropertyField('inherited', $property);

    expect($inherited)->toBeTrue();
});

it('shows that a property is inheritable', function () {
    $property = new Property();
    $property->setInheritable(true);

    $inheritable = resolvedPropertyField('inheritable', $property);

    expect($inheritable)->toBeTrue();
});

it('has no inheritance flag for hotspot metadata', function (string $field) {
    $item = new MarkerHotspotItem([
        'name' => 'label',
        'type' => 'textfield',
        'value' => 'Front door',
    ]);

    $flag = resolvedPropertyField($field, $item);

    expect($flag)->toBeNull();
})->with([
    'inherited' => ['inherited'],
    'inheritable' => ['inheritable'],
]);
