<?php
/**
 * PHPUnit bootstrap: the plugin's own autoloader plus the test tooling's.
 */

require_once __DIR__ . '/vendor/autoload.php';
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Where WordPress would live; nothing is read from these paths.
define( 'ABSPATH', '/wp/' );
define( 'WP_CONTENT_DIR', '/wp/wp-content' );
define( 'DAGLAB_LOG_PLUGIN_FILE', dirname( __DIR__ ) . '/daglab-log.php' );
