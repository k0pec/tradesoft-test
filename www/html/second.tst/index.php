<?php
$start = microtime(true);
$delay = rand(1, 4);
sleep($delay);
$elapsed = microtime(true) - $start;

echo "<h1>second.tst</h1>";
echo "<p>Host: " . $_SERVER['HTTP_HOST'] . "</p>";
echo "<p>Execution time: " . round($elapsed, 4) . " seconds</p>";
echo "<p>Sleep delay: " . $delay . " seconds</p>";