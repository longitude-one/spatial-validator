<?php

/*
 * This file is part of the LongitudeOne Spatial project.
 *
 * Copyright (c) 2026-2027 Alexandre Tranchant <alexandre.tranchant@gmail.com>
 *
 * See LICENSE for copyright and license information.
 *
 */

declare(strict_types=1);

namespace LongitudeOne\SpatialValidator\Internal;

use LongitudeOne\Core\Enum\GeometryTypeEnum;
use LongitudeOne\SpatialTypes\Interfaces\PolygonInterface;
use LongitudeOne\SpatialTypes\Interfaces\TriangleInterface;
use Symfony\Component\Validator\Constraint;

/** @internal Structural building block for complete Polygon validation; never a public validity claim. */
final class PolygonStructure extends Constraint
{
    public const string DEGENERATE_ERROR = 'polygonstructure-degenerate';
    public const string PLANE_ERROR = 'polygonstructure-plane';
    public const string UNAVAILABLE_ERROR = 'polygonstructure-unavailable';

    /**
     * @param array|null $groups  Validation groups
     * @param mixed      $payload application-specific constraint metadata
     *
     * @phpstan-param string[]|null $groups
     */
    public function __construct(?array $groups = null, mixed $payload = null)
    {
        parent::__construct(null, $groups, $payload);
    }

    /**
     * Accepts type.
     *
     * @param PolygonInterface $value spatial value to validate
     */
    public static function acceptsType(PolygonInterface $value): bool
    {
        return $value instanceof TriangleInterface
            ? GeometryTypeEnum::TRIANGLE === $value->getType()
            : GeometryTypeEnum::POLYGON === $value->getType();
    }
}
