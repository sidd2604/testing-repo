<?php

function hello(string $name = 'World') {
    return "Hello, " . htmlspecialchars($name) . "!";
}