<?php

declare(strict_types=1);

$loader = require __DIR__ . '/../vendor/autoload.php';

// nextcloud/ocp ships without autoload config; map its namespaces for standalone runs.
$loader->addPsr4('OCP\\', __DIR__ . '/../vendor/nextcloud/ocp/OCP/');
$loader->addPsr4('NCU\\', __DIR__ . '/../vendor/nextcloud/ocp/NCU/');

require_once __DIR__ . '/stubs/Emitter.php';

// App classes are final; allow PHPUnit to mock them.
DG\BypassFinals::enable();
