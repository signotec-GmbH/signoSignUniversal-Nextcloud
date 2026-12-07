<?php

declare(strict_types=1);

namespace OC\Hooks;

// Private server interface referenced by OCP\Files\IRootFolder in nextcloud/ocp stable32.
interface Emitter {
	public function listen($scope, $method, callable $callback);

	public function removeListener($scope = null, $method = null, ?callable $callback = null);
}
