<?php
// prod/google-calendar/google-calendar-config.php

// Load environment variables
require_once __DIR__ . '/../load-env.php';
loadEnv(__DIR__ . '/../.env');

// Google API credentials
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID'));
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET'));
define('GOOGLE_REDIRECT_URI', getenv('GOOGLE_REDIRECT_URI'));

// Calendar settings
define('CALENDAR_ID', getenv('CALENDAR_ID') ?: 'primary');
define('TIMEZONE', getenv('TIMEZONE') ?: 'Europe/Bucharest');

// Meeting duration
define('DEFAULT_MEETING_DURATION', (int)getenv('DEFAULT_MEETING_DURATION') ?: 60);

// Email templates
define('MEETING_INVITATION_SUBJECT', getenv('MEETING_INVITATION_SUBJECT'));
define('MEETING_INVITATION_BODY', getenv('MEETING_INVITATION_BODY'));

// Error messages
define('GOOGLE_API_ERROR', getenv('GOOGLE_API_ERROR'));
define('GOOGLE_AUTH_ERROR', getenv('GOOGLE_AUTH_ERROR'));
