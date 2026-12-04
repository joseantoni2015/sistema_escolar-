<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$escaped = e('<script>');
if ($escaped !== '&lt;script&gt;') {
    throw new RuntimeException('HTML escaping smoke test failed.');
}

$router = new App\Core\Router();
$router->get('/', static function (): void {
});

echo "Smoke tests passed.\n";
