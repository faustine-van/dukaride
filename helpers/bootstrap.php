<?php
// Every page loads this one file. It loads all the other helpers.
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/validation.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/jobs.php';
require_once __DIR__ . '/merchant_queries.php';
require_once __DIR__ . '/rider_queries.php';
