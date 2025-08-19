<?php

namespace YukataRm\Monitor\Proxies;

use YukataRm\Monitor\Interfaces\PHPMonitorInterface;
use YukataRm\Monitor\PHPMonitor;

use YukataRm\Monitor\Interfaces\SystemMonitorInterface;
use YukataRm\Monitor\SystemMonitor;

/**
 * Monitor Proxy Manager
 *
 * @package YukataRm\Monitor\Proxies
 */
class Manager
{
    /*----------------------------------------*
     * Make
     *----------------------------------------*/

    /**
     * make PHP Monitor instance
     *
     * @return \YukataRm\Monitor\Interfaces\PHPMonitorInterface
     */
    public function php(): PHPMonitorInterface
    {
        return new PHPMonitor();
    }

    /**
     * make System Monitor instance
     *
     * @return \YukataRm\Monitor\Interfaces\SystemMonitorInterface
     */
    public function system(): SystemMonitorInterface
    {
        return new SystemMonitor();
    }
}
