<?php declare(strict_types=1);

use App\HelloWorld;

require 'vendor/autoload.php';

$helloWorld = new HelloWorld();
echo $helloWorld->hello() . "\n";
