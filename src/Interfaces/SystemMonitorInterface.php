<?php

namespace YukataRm\Monitor\Interfaces;

use YukataRm\Monitor\Interfaces\BaseMonitorInterface;

use YukataRm\Monitor\Entities\Metric\System\CpuUsage;
use YukataRm\Monitor\Entities\Metric\System\MemoryUsage;
use YukataRm\Monitor\Entities\Metric\System\SwapMemory;
use YukataRm\Monitor\Entities\Metric\System\DiskUsage;
use YukataRm\Monitor\Entities\Metric\System\DiskIO;
use YukataRm\Monitor\Entities\Metric\System\LoadAverage;
use YukataRm\Monitor\Entities\Metric\System\Uptime;

use YukataRm\Monitor\Entities\Metric\SystemMetrics;

/**
 * System Monitor Interface
 *
 * @package YukataRm\Monitor\Interfaces
 */
interface SystemMonitorInterface extends BaseMonitorInterface
{
    /*----------------------------------------*
     * CPU Usage
     *----------------------------------------*/

    /**
     * get system cpu usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\System\CpuUsage
     */
    public function cpuUsage(): CpuUsage;

    /*----------------------------------------*
     * Memory Usage
     *----------------------------------------*/

    /**
     * get system memory usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\System\MemoryUsage
     */
    public function memoryUsage(): MemoryUsage;

    /*----------------------------------------*
     * Swap Memory
     *----------------------------------------*/

    /**
     * get system swap memory
     *
     * @return \YukataRm\Monitor\Entities\Metric\System\SwapMemory
     */
    public function swapMemory(): SwapMemory;

    /*----------------------------------------*
     * Disk Usage
     *----------------------------------------*/

    /**
     * get system disk usage
     *
     * @param string $path
     * @return \YukataRm\Monitor\Entities\Metric\System\DiskUsage
     */
    public function diskUsage(string $path = "/"): DiskUsage;

    /*----------------------------------------*
     * Disk I/O
     *----------------------------------------*/

    /**
     * get system disk I/O
     *
     * @param string $path
     * @return \YukataRm\Monitor\Entities\Metric\System\DiskIO
     */
    public function diskIO(string $path = "/"): DiskIO;

    /*----------------------------------------*
     * Load Average
     *----------------------------------------*/

    /**
     * get system load average
     *
     * @return \YukataRm\Monitor\Entities\Metric\System\LoadAverage
     */
    public function loadAverage(): LoadAverage;

    /*----------------------------------------*
     * Uptime
     *----------------------------------------*/

    /**
     * get system uptime
     *
     * @return \YukataRm\Monitor\Entities\Metric\System\Uptime
     */
    public function uptime(): Uptime;

    /*----------------------------------------*
     * Metric
     *----------------------------------------*/

    /**
     * get all metrics
     *
     * @return \YukataRm\Monitor\Entities\Metric\SystemMetrics
     */
    public function metrics(): SystemMetrics;
}
