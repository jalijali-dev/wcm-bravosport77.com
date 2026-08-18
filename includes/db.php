<?php
declare(strict_types=1);

/**
 * Frontend DB bootstrap — reuses the SAME connection config as cms-admin
 * (single source of truth for credentials), but does NOT touch any other
 * cms-admin file. Per CLAUDE.md: frontend is built from scratch, only
 * config/database.php is reused.
 */
require_once __DIR__ . '/../cms-admin/config/database.php';

// $pdo is now available (defined inside database.php).
