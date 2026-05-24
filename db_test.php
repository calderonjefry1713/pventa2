<?php
$hosts = ['localhost','127.0.0.1','::1'];
$user = 'root';
$passwords = ['','root','1234'];
$db = 'pventa';
foreach ($hosts as $host) {
    foreach ($passwords as $pass) {
        $start = microtime(true);
        $link = @mysqli_connect($host, $user, $pass, $db, 3306);
        $time = round((microtime(true)-$start)*1000,2);
        if ($link) {
            echo "OK: host=$host user=$user pass='" . ($pass === '' ? "(empty)" : $pass) . "' time={$time}ms\n";
            mysqli_close($link);
        } else {
            echo "ERR: host=$host user=$user pass='" . ($pass === '' ? "(empty)" : $pass) . "' -> " . mysqli_connect_error() . "\n";
        }
    }
}
?>