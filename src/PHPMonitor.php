<?php

namespace YukataRm\Monitor;

use YukataRm\Monitor\Interfaces\PHPMonitorInterface;
use YukataRm\Monitor\Base\BaseMonitor;

use YukataRm\Monitor\Entities\Metric\PHP\Version;
use YukataRm\Monitor\Entities\Metric\PHP\Process;
use YukataRm\Monitor\Entities\Metric\PHP\CpuUsage;
use YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage;

use YukataRm\Monitor\Entities\Metric\PHPMetrics;

/**
 * PHP Monitor
 *
 * @package YukataRm\Monitor
 */
class PHPMonitor extends BaseMonitor implements PHPMonitorInterface
{
    /*----------------------------------------*
     * Version
     *----------------------------------------*/

    /**
     * get php version
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Version
     */
    public function version(): Version
    {
        return new Version();
    }

    /*----------------------------------------*
     * Process
     *----------------------------------------*/

    /**
     * get php process
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Process
     */
    public function process(): Process
    {
        return $this->switchByOs(
            fn() => $this->processAtLinux(),
            fn() => $this->processAtDarwin(),
        );
    }

    /**
     * get php process at linux
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Process
     */
    protected function processAtLinux(): Process
    {
        $fpmResult = $this->exec("pgrep -c \"php-fpm\"");
        $fpm       = $fpmResult->isSuccess() ? (int)trim($fpmResult->outputAt(0)) : 0;

        $cliResult = $this->exec("ps aux | grep -E \"^[^ ]+ +[0-9]+ .* php \" | grep -v \"php-fpm\\|php-cgi\\|grep\" | wc -l");
        $cli       = $cliResult->isSuccess() ? (int)trim($cliResult->outputAt(0)) : 0;

        $cgiResult = $this->exec("pgrep -c \"php-cgi\"");
        $cgi       = $cgiResult->isSuccess() ? (int)trim($cgiResult->outputAt(0)) : 0;

        $mod = $this->isServiceRunning("apache2") || $this->isServiceRunning("httpd") ? 1 : 0;

        $total = $fpm + $cli + $cgi + $mod;

        return new Process($total, $fpm, $cli, $cgi, $mod);
    }

    /**
     * get php process at darwin
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\Process
     */
    protected function processAtDarwin(): Process
    {
        return $this->processAtLinux();
    }

    /*----------------------------------------*
     * CPU Usage
     *----------------------------------------*/

    /**
     * get php cpu usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage
     */
    public function cpuUsage(): CpuUsage
    {
        return $this->switchByOs(
            fn() => $this->cpuUsageAtLinux(),
            fn() => $this->cpuUsageAtDarwin(),
        );
    }

    /**
     * get php cpu usage at linux
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage
     */
    protected function cpuUsageAtLinux(): CpuUsage
    {
        $fpm = $this->getTotalCpuUsageByName("php-fpm");
        $cli = $this->getTotalCpuUsage($this->getPhpCliPids());
        $cgi = $this->getTotalCpuUsageByName("php-cgi");

        $total = round($fpm + $cli + $cgi, 2);

        return new CpuUsage($total, $fpm, $cli, $cgi);
    }

    /**
     * get php cpu usage at darwin
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\CpuUsage
     */
    protected function cpuUsageAtDarwin(): CpuUsage
    {
        return $this->cpuUsageAtLinux();
    }

    /*----------------------------------------*
     * Memory Usage
     *----------------------------------------*/

    /**
     * get php memory usage
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage
     */
    public function memoryUsage(): MemoryUsage
    {
        return $this->switchByOs(
            fn() => $this->memoryUsageAtLinux(),
            fn() => $this->memoryUsageAtDarwin(),
        );
    }

    /**
     * get php memory usage at linux
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage
     */
    protected function memoryUsageAtLinux(): MemoryUsage
    {
        $fpm = $this->getTotalMemoryUsageByName("php-fpm");
        $cli = $this->getTotalMemoryUsage($this->getPhpCliPids());
        $cgi = $this->getTotalMemoryUsageByName("php-cgi");

        $total = round($fpm + $cli + $cgi, 2);

        return new MemoryUsage($total, $fpm, $cli, $cgi);
    }

    /**
     * get php memory usage at darwin
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHP\MemoryUsage
     */
    protected function memoryUsageAtDarwin(): MemoryUsage
    {
        return $this->memoryUsageAtLinux();
    }

    /*----------------------------------------*
     * Metrics
     *----------------------------------------*/

    /**
     * get all metrics
     *
     * @return \YukataRm\Monitor\Entities\Metric\PHPMetrics
     */
    public function metrics(): PHPMetrics
    {
        return new PHPMetrics(
            $this->version(),
            $this->process(),
            $this->cpuUsage(),
            $this->memoryUsage(),
            $this->timestamp()
        );
    }

    /*----------------------------------------*
     * Pids
     *----------------------------------------*/

    /**
     * get PHP CLI process PIDs
     *
     * @return array<int>
     */
    protected function getPhpCliPids(): array
    {
        $pids = [];

        $result = $this->exec("ps aux | grep -E \"^[^ ]+ +[0-9]+ .* php \" | grep -v \"php-fpm\\|php-cgi\\|grep\" | awk \"{print $2}\"");

        if ($result->isFailure()) return $pids;

        foreach ($result->outputIterate() as $line) {
            $pid = trim($line);

            if (!is_numeric($pid)) continue;

            if ((int)$pid <= 0) continue;

            $pids[] = (int)$pid;
        }

        return $pids;
    }
}
