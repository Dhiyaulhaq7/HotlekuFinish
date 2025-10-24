<?php
$passwords = [
  '123pengguna',
  '123kamar',
  '123reservasi'
];

foreach ($passwords as $p) {
    echo $p . " → " . password_hash($p, PASSWORD_DEFAULT) . "<br>";
}
