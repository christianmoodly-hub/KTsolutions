<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'kttsolr1y5f1_wp_ts6gu' );

/** Database username */
define( 'DB_USER', 'kttsolr1y5f1_wp_7zqgq' );

/** Database password */
define( 'DB_PASSWORD', 'J2*ZoNW_@p8&JTT8' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define('AUTH_KEY', 'R[#5n+!-KTd[mp~+R+asulPgE#eqeH8C/vo+JOsY[8IK7oEYb[%f*7_*ne1btK@h');
define('SECURE_AUTH_KEY', '_r_R|c]Iu:z31YA([ases0KkeC-5x!Nu+ZW#oGzdjOh]G9]X_UGB9s9d_95~kOHe');
define('LOGGED_IN_KEY', ']kMu1Te7wI2N/xJIj2+O25dzUvKA+q+kh!;uTE2F4C5D[+aE_;4-M/7f4yoXn4JX');
define('NONCE_KEY', 'hd22g_FTqat0m]o4*kTZi3(TvroLPE!ytGH9|F3w|IdCGHA(EX4Yy9QzXctG%-zl');
define('AUTH_SALT', 'E!!HN;(~WA/Q*XUZnfArN@*S*Ed]!8_1l|;EFNGICCiXjqY%oE8u(tZkDLn]5ChT');
define('SECURE_AUTH_SALT', '[~wBFxS&QGJ!C)d5jaV997KW59rc75eWgCyr2C+jR87e8THxeR7U/*2Fkz|b!qWn');
define('LOGGED_IN_SALT', 'szW!hf!OaKh[e9pHXxcP9::@s[[SK0@67TkC&@8u/TCW8tT+SbmYN%A%QMbiOXbR');
define('NONCE_SALT', 'd%2dgG%ZkC0[|I;V1GGSP_3&[zTxNZ2R|x0/-ScBCw3(PQPO+s#7#r[(!mNbZNe|');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'j1MymWj1m_';

/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
