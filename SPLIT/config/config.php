<?php
declare(strict_types=1);
define('DB_HOST', getenv('SPLIT_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('SPLIT_DB_NAME') ?: 'split_fitness');
define('DB_USER', getenv('SPLIT_DB_USER') ?: 'root');
define('DB_PASS', getenv('SPLIT_DB_PASS') ?: '');
define('APP_NAME', 'SPLIT');
define('BASE_URL', '');
