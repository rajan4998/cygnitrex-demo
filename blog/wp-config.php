<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'i10469494_h7bk1' );

/** Database username */
define( 'DB_USER', 'i10469494_h7bk1' );

/** Database password */
define( 'DB_PASSWORD', 'Z.uuIhP9cwfNinaXXNu06' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'L0uApo9RnRv7l4YX0hm4PQ5jXoWvtyEq27F9I8VoHvikOsbB6TkVAqW20O6WOsqL');
define('SECURE_AUTH_KEY',  'JEDPHI0s27KIK3YcONUrVmeDjWx70dblXrSAgPzy7f4yV1rBJXvk0JSuf2Plwlwm');
define('LOGGED_IN_KEY',    '5NUyTLmYDPtNdECybXIuJLtV0xPqar16rFegj4qoqw3JRTkD1tPkvydWIhShMDVe');
define('NONCE_KEY',        'hFuiSzQOku4otnU6jBhdt3l72SYWZH08r6JJSBPmT24cOfvMiPkYvdaKO5qjbYN3');
define('AUTH_SALT',        'jfsucgCHBt9adYADz95RizxzMfDwJSGOwVq7RLb5dO77eO54fSII5KsA3OyGsKqK');
define('SECURE_AUTH_SALT', 'wHeBbejlFwoexef032Y59NzdMKQUER960mYQHZItfEtp98gTN9uzwsoFVKKLgnNX');
define('LOGGED_IN_SALT',   '1I7Q3lH8LecbF4ckfqHtRt2DuOau1RkJ4Rjs5Wk7wwok0nozqzMFivzlu9wPfl6l');
define('NONCE_SALT',       'jQAFi6CD3nKhietynMFSy8hqgNjthfw3qvxwXPURRpC0uRl3xUUnfCEyxNfekahJ');

/**
 * Other customizations.
 */
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'efe2_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
