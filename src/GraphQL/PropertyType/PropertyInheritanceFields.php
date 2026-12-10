<?php

/**
 * OpenDXP
 *
 * This source file is licensed under the GNU General Public License version 3 (GPLv3).
 *
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 * @copyright  Copyright (c) Pimcore GmbH (https://pimcore.com)
 * @copyright  Modification Copyright (c) OpenDXP (https://www.opendxp.io)
 * @license    https://www.gnu.org/licenses/gpl-3.0.html  GNU General Public License version 3 (GPLv3)
 */

namespace OpenDxp\Bundle\DataHubBundle\GraphQL\PropertyType;

use Closure;
use GraphQL\Type\Definition\Type;
use OpenDxp\Model\Property;

/**
 * @internal
 */
final class PropertyInheritanceFields
{
    /**
     * @return array<string, array{type: Type, resolve: Closure(mixed): ?bool}>
     */
    public static function getFields(): array
    {
        return [
            'inheritable' => [
                'type' => Type::boolean(),
                'resolve' => static fn (mixed $value): ?bool => $value instanceof Property
                    ? $value->getInheritable()
                    : null,
            ],
            'inherited' => [
                'type' => Type::boolean(),
                'resolve' => static fn (mixed $value): ?bool => $value instanceof Property
                    ? $value->getInherited()
                    : null,
            ],
        ];
    }
}
