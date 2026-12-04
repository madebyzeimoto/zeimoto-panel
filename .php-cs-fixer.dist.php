<?php
// ==========================================================
// Tooling :: PHP-CS-Fixer
// ==========================================================
//
// Reuses the host kit's formatting rules for this plugin.
//
// ==========================================================

declare(strict_types=1);

use PhpCsFixer\Finder;

// The kit is ZEIMOTO_KIT_DIR when set, otherwise the kit this plugin is installed in.
$kit = getenv("ZEIMOTO_KIT_DIR") ?: dirname(__DIR__, 3);
$config = require $kit . "/.php-cs-fixer.dist.php";

return $config->setFinder(
  Finder::create()
    ->exclude(".git")
    ->exclude("node_modules")
    ->exclude("vendor")
    ->exclude("kirby")
    ->exclude("site")
    ->notName("kirby.stubs.php")
    ->in(__DIR__),
);
