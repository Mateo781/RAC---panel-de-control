<?php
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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'RJd4=;o2<e:0Vm@28K]!QXKY;x!k1nfN|Xlli_HvlhB1E!dDb~iziA;rj*j1nCU6' );
define( 'SECURE_AUTH_KEY',  'Az^GMT 4GG.ar`!7bCBl};[ZK}~fm8(W@ZbH?JD@As)0Vurz@[ 42A{^%#,xZ(ld' );
define( 'LOGGED_IN_KEY',    'U#8,3m;9T8O|je^x+V~!(n5^I>(-AhTrqN9x&xN^UBM4fL8`K)Wiv>KU.` `=Ob#' );
define( 'NONCE_KEY',        '8lyJo&pJRBz~!KD bgX|I=Fr@y<4U@%>0?(pXI2#x<wBhF|m$lQ52lA;j]OhA3@@' );
define( 'AUTH_SALT',        '|p`Af!b&E_j_aJj~Lr{,P=(tekj%nE,xKi7G+)S{G$@e?a1<w:oKG+c]O.R^P9Bc' );
define( 'SECURE_AUTH_SALT', '>vp+BCE/]*|OqGINNmmV(i_WaCj&ME,VVWflYTOAF)^tz;9`)b7pg&#d@f>bJt J' );
define( 'LOGGED_IN_SALT',   '~kzP~%0:/Q30YQqoNRFpg}p*iG#!.51<CPyl=rFSKEiu2`-nh}vZy/V4gfwpdbZY' );
define( 'NONCE_SALT',       'y-;-pQnQ?rk}8=/`G9%3}/)xgI^Bj?KX m}D]i(!FP^3UfzC1LKJ^&3W[B[*oML{' );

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
$table_prefix = 'wp_';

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
