<?php

require_once __DIR__ . '/../vendor/autoload.php';

App\Application\PDO\PDOService::configure('mysql:host=sibers-mysql;dbname=sibers', 'root', 'root');