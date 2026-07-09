<?php
/**
 * Central configuration file.
 *
 * IMPORTANT: In a real deployment this file (or better, the values
 * inside it) should come from environment variables / a .env file
 * that is NOT committed to git. It is kept simple here for a
 * student/demo project.
 */

// --- Database settings ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'dataproject');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- AI Assistant settings ---
// Get a free/low-cost API key at https://console.anthropic.com
// Then either put it directly here (fine for a local demo) or,
// better, set it as an environment variable named ANTHROPIC_API_KEY
// and leave the line below as it is.
define('ANTHROPIC_API_KEY', getenv('ANTHROPIC_API_KEY') ?: 'PUT_YOUR_API_KEY_HERE');
define('ANTHROPIC_MODEL', 'claude-sonnet-5');
