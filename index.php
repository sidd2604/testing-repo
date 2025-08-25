<?php

require __DIR__ . 'src/hello.php';

$name = $_GET['name'] ?? 'World';
echo hello($name);