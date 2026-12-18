<?php
if (file_exists(__DIR__ . '/db_secret.php')) {
    include __DIR__ . '/db_secret.php';
}

define("HOST", getenv("DB_HOST") ?: (defined("PROD_DB_HOST") ? PROD_DB_HOST : "localhost"));
define("DATABASE", getenv("DB_NAME") ?: (defined("PROD_DB_NAME") ? PROD_DB_NAME : "bookstore_vn"));
define("USERNAME", getenv("DB_USER") ?: (defined("PROD_DB_USER") ? PROD_DB_USER : "root"));
define("PASSWORD", getenv("DB_PASS") !== false ? getenv("DB_PASS") : (defined("PROD_DB_PASS") ? PROD_DB_PASS : ""));
