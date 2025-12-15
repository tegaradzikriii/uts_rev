<?php
/**
 * Constants Configuration
 * Konfigurasi konstanta aplikasi
 */

define('SITE_URL', 'http://localhost/absensi');
define('SITE_NAME', 'Aplikasi Absensi Santri');
define('SITE_OWNER', 'TPQ TA\'AJUSY SYAROF');

// User types
define('USER_TYPE_ADMIN', 1);
define('USER_TYPE_USER', 2);

// Absence types
define('ABSENCE_TYPE_MASUK', 1);
define('ABSENCE_TYPE_KELUAR', 2);
define('ABSENCE_TYPE_IZIN', 3);

// Session timeout (in seconds)
define('SESSION_TIMEOUT', 3600);

// Timezone
date_default_timezone_set('Asia/Jakarta');
