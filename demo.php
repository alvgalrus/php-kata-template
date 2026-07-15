<?php declare(strict_types=1);

use App\SecretEntrance;

require 'vendor/autoload.php';

$secretEntrance = new SecretEntrance();
$secretEntrance->parseRotation(file_get_contents('input/SecretEntrance.txt'));
echo "SecretEntrance password: {$secretEntrance->password}\n";
