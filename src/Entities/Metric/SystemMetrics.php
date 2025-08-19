<?php

namespace YukataRm\Monitor\Entities\Metric;

use YukataRm\Monitor\Entities\Metric\Base\BaseMetrics;

use YukataRm\Monitor\Entities\Metric\System\CpuUsage;
use YukataRm\Monitor\Entities\Metric\System\MemoryUsage;
use YukataRm\Monitor\Entities\Metric\System\SwapMemory;
use YukataRm\Monitor\Entities\Metric\System\DiskUsage;
use YukataRm\Monitor\Entities\Metric\System\DiskIO;
use YukataRm\Monitor\Entities\Metric\System\LoadAverage;
use YukataRm\Monitor\Entities\Metric\System\Uptime;

/**
 * System Metrics
 *
 * @package YukataRm\Monitor\Entities\Metric
 */
class SystemMetrics extends BaseMetrics
{
    /*----------------------------------------*
     * Constructor
     *----------------------------------------*/

    /**
     * constructor
     *
     * @param \YukataRm\Monitor\Entities\Metric\System\CpuUsage $cpuUsage
     * @param \YukataRm\Monitor\Entities\Metric\System\MemoryUsage $memoryUsage
     * @param \YukataRm\Monitor\Entities\Metric\System\SwapMemory $swapMemory
     * @param \YukataRm\Monitor\Entities\Metric\System\DiskUsage $diskUsage
     * @param \YukataRm\Monitor\Entities\Metric\System\DiskIO $diskIO
     * @param \YukataRm\Monitor\Entities\Metric\System\LoadAverage $loadAverage
     * @param \YukataRm\Monitor\Entities\Metric\System\Uptime $uptime
     * @param string $timestamp
     */
    public function __construct(
        CpuUsage $cpuUsage,
        MemoryUsage $memoryUsage,
        SwapMemory $swapMemory,
        DiskUsage $diskUsage,
        DiskIO $diskIO,
        LoadAverage $loadAverage,
        Uptime $uptime,
        string $timestamp
    ) {
        $this->cpuUsage    = $cpuUsage;
        $this->memoryUsage = $memoryUsage;
        $this->swapMemory  = $swapMemory;
        $this->diskUsage   = $diskUsage;
        $this->diskIO      = $diskIO;
        $this->loadAverage = $loadAverage;
        $this->uptime      = $uptime;
        $this->timestamp   = $timestamp;
    }

    /*----------------------------------------*
     * Property
     *----------------------------------------*/

    /**
     * cpu usage
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\CpuUsage
     */
    public readonly CpuUsage $cpuUsage;

    /**
     * memory usage
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\MemoryUsage
     */
    public readonly MemoryUsage $memoryUsage;

    /**
     * swap memory
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\SwapMemory
     */
    public readonly SwapMemory $swapMemory;

    /**
     * disk usage
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\DiskUsage
     */
    public readonly DiskUsage $diskUsage;

    /**
     * disk IO
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\DiskIO
     */
    public readonly DiskIO $diskIO;

    /**
     * load average
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\LoadAverage
     */
    public readonly LoadAverage $loadAverage;

    /**
     * uptime
     *
     * @var \YukataRm\Monitor\Entities\Metric\System\Uptime
     */
    public readonly Uptime $uptime;

    /**
     * timestamp
     *
     * @var string
     */
    public readonly string $timestamp;

    /*----------------------------------------*
     * To Array
     *----------------------------------------*/

    /**
     * to array
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            "cpu"       => $this->cpuUsage->toArray(),
            "memory"    => [
                "usage" => $this->memoryUsage->toArray(),
                "swap"  => $this->swapMemory->toArray(),
            ],
            "disk"      => [
                "usage" => $this->diskUsage->toArray(),
                "io"    => $this->diskIO->toArray(),
            ],
            "load"      => $this->loadAverage->toArray(),
            "uptime"    => $this->uptime->toArray(),
            "timestamp" => $this->timestamp,
        ];
    }
}
