<?php
// Keep credentials in the ignored .settings.php; override exception handling only.
$settings = include __DIR__ . '/.settings.php';
$exceptionHandling = $settings['exception_handling'];
$exceptionHandling['value']['debug'] = false;
$exceptionHandling['value']['log'] = array(
    'settings' => array(
        'file' => dirname(__DIR__, 3) . '/bitrix-logs/exceptions.log',
        'log_size' => 10485760,
    ),
);

return array('exception_handling' => $exceptionHandling);
