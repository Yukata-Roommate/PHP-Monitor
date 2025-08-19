<?php

namespace YukataRm\Monitor\Entities\Metric\Base;

use YukataRm\Monitor\Entities\Metric\Base\BaseMetrics;

/**
 * Emptiable Metrics
 *
 * @package YukataRm\Monitor\Entities\Metric\Base
 */
abstract class EmptiableMetrics extends BaseMetrics
{
    /*----------------------------------------*
     * Emptiable
     *----------------------------------------*/

    /**
     * make empty
     *
     * @return static
     */
    abstract public static function empty(): static;
}
