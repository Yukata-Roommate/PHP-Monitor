<?php

namespace YukataRm\Monitor\Entities\Metric;

use YukataRm\Monitor\Entities\Metric\Base\BaseMetrics;

use YukataRm\Monitor\Entities\Metric\PHP\Version;
use YukataRm\Monitor\Entities\Metric\PHP\Process;
use YukataRm\Monitor\Entities\Metric\PHP\CpuUsage;
use YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage;

/**
 * PHP Metrics
 *
 * @package YukataRm\Monitor\Entities\Metric
 */
class PHPMetrics extends BaseMetrics
{
    /*----------------------------------------*
     * Constructor
     *----------------------------------------*/

    /**
     * constructor
     *
     * @param \YukataRm\Monitor\Entities\Metric\PHP\Version $version
     * @param \YukataRm\Monitor\Entities\Metric\PHP\Process $process
     * @param \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage $cpuUsage
     * @param \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage $memoryUsage
     * @param string $timestamp
     */
    public function __construct(
        Version $version,
        Process $process,
        CpuUsage $cpuUsage,
        MemoryUsage $memoryUsage,
        string $timestamp
    ) {
        $this->version     = $version;
        $this->process     = $process;
        $this->cpuUsage    = $cpuUsage;
        $this->memoryUsage = $memoryUsage;
        $this->timestamp   = $timestamp;
    }

    /*----------------------------------------*
     * Property
     *----------------------------------------*/

    /**
     * version
     *
     * @var \YukataRm\Monitor\Entities\Metric\PHP\Version
     */
    public readonly Version $version;

    /**
     * process
     *
     * @var \YukataRm\Monitor\Entities\Metric\PHP\Process
     */
    public readonly Process $process;

    /**
     * cpu usage
     *
     * @var \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage
     */
    public readonly CpuUsage $cpuUsage;

    /**
     * memory usage
     *
     * @var \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage
     */
    public readonly MemoryUsage $memoryUsage;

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
            "version"      => $this->version->toArray(),
            "process"      => $this->process->toArray(),
            "cpu_usage"    => $this->cpuUsage->toArray(),
            "memory_usage" => $this->memoryUsage->toArray(),
            "timestamp"    => $this->timestamp,
        ];
    }
}
