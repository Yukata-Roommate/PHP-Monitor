<?php

namespace YukataRm\Monitor\Interfaces;

use YukataRm\Monitor\Interfaces\Entities\MetricInterface;

/**
 * Base Monitor Interface
 *
 * @package YukataRm\Monitor\Interfaces
 */
interface BaseMonitorInterface
{
    /*----------------------------------------*
     * OS
     *----------------------------------------*/

    /**
     * get os family
     *
     * @return string
     */
    public function os(): string;

    /**
     * whether os is linux
     *
     * @return bool
     */
    public function isLinux(): bool;

    /**
     * whether os is darwin
     *
     * @return bool
     */
    public function isDarwin(): bool;

    /**
     * whether os is macOS
     *
     * @return bool
     */
    public function isMacOS(): bool;

    /*----------------------------------------*
     * Metric
     *----------------------------------------*/

    /**
     * get all metrics
     *
     * @return \YukataRm\Monitor\Interfaces\Entities\MetricInterface
     */
    public function metrics(): MetricInterface;
}
