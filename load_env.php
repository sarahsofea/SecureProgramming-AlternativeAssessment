<?php

$env = parse_ini_file('.env');

$secretKey = hash(
    'sha256',
    $env['APP_KEY'],
    true
);