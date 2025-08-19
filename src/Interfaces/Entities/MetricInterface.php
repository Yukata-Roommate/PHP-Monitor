<?php

namespace YukataRm\Monitor\Interfaces\Entities;

/**
 * Metric Interface
 *
 * @package YukataRm\Monitor\Interfaces\Entities
 */
interface MetricInterface
{
    /*----------------------------------------*
     * To Array
     *----------------------------------------*/

    /**
     * to array
     *
     * @return array
     */
    public function toArray(): array;
}
