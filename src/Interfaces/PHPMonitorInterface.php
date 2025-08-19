<?php

namespace YukataRm\Monitor\Interfaces;

use YukataRm\Monitor\Interfaces\BaseMonitorInterface;

use YukataRm\Monitor\Entities\Metric\PHP\Version;
use YukataRm\Monitor\Entities\Metric\PHP\Process;
use YukataRm\Monitor\Entities\Metric\PHP\CpuUsage;
use YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage;

use YukataRm\Monitor\Entities\Metric\PHPMetrics;

/**
 * PHP Monitor Interface
 *
 * @package YukataRm\Monitor\Interfaces
 */
interface PHPMonitorInterface extends BaseMonitorInterface
{
    /*----------------------------------------*
     * Version
     *----------------------------------------*/

    /**
     * get php version
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Version
     */
    public function version(): Version;

    /*----------------------------------------*
     * Process
     *----------------------------------------*/

    /**
     * get php process
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Process
     */
    public function process(): Process;

    /*----------------------------------------*
     * CPU Usage
     *----------------------------------------*/

    /**
     * get php cpu usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage
     */
    public function cpuUsage(): CpuUsage;

    /*----------------------------------------*
     * Memory Usage
     *----------------------------------------*/

    /**
     * get php memory usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage
     */
    public function memoryUsage(): MemoryUsage;

    /*----------------------------------------*
     * Metric
     *----------------------------------------*/

    /**
     * get all metrics
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHPMetrics
     */
    public function metrics(): PHPMetrics;
}
