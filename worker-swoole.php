<?php

declare(strict_types=1);

use App\Environment;
use Psr\Log\LogLevel;
use Yiisoft\ErrorHandler\ErrorHandler;
use Yiisoft\ErrorHandler\Renderer\PlainTextRenderer;
use Yiisoft\Log\Logger;
use Yiisoft\Log\StreamTarget;
use Yiisoft\Yii\Runner\Swoole\SwooleApplicationRunner;

$root = __DIR__;
require_once $root . '/src/bootstrap.php';

$runner = new SwooleApplicationRunner(
    rootPath: $root,
    debug: Environment::appDebug(),
    checkEvents: Environment::appDebug(),
    environment: Environment::appEnv(),
    host: '0.0.0.0',
    port: 8080,
    settings: [
        'worker_num' => 20,
        'max_request' => 10000,
        'reload_async' => true,
        'max_request_grace' => 0,
        'max_wait_time' => 30,
        'max_conn' => 4096,
        'http_compression' => false,
        'package_max_length' => 8 * 1024 * 1024,
        'heartbeat_check_interval' => 30,
        'heartbeat_idle_time' => 60,
        'log_file' => '/proc/self/fd/2',
    ],
    temporaryErrorHandler: new ErrorHandler(
        new Logger([(new StreamTarget())->setLevels([LogLevel::EMERGENCY, LogLevel::ERROR, LogLevel::WARNING])]),
        new PlainTextRenderer(),
    ),
);
$runner->run();
