<?php

namespace YukataRm\Monitor\Proxies;

use YukataRm\Proxy\ProxySource;

use YukataRm\Monitor\Proxies\Manager;

/**
 * Monitor Proxy
 *
 * @package YukataRm\Monitor\Proxies
 *
 * @method static \YukataRm\Monitor\Interfaces\PHPMonitorInterface php()
 * @method static \YukataRm\Monitor\Interfaces\SystemMonitorInterface system()
 *
 * @see \YukataRm\Monitor\Proxies\Manager
 */
class Monitor extends ProxySource
{
    /**
     * proxy target
     *
     * @var string
     */
    protected string $proxyTarget = Manager::class;
}
