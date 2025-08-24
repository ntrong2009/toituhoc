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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'toituhoc' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '6<16.#kRt_ZW[]4cx>i N}94NS%KkSsqT3uCwsV#kr2xPkw4K/nbjhS)3hsBk4M,' );
define( 'SECURE_AUTH_KEY',  '<>gb43]TIYgtu!S+qLW1NSb|KmIPf6>a}A:oOQFagg*t X>BtxZJYY{Zwn[;$8w=' );
define( 'LOGGED_IN_KEY',    '|poh85}!t-7:d#NLWcnE/So(`_K5F0Q,Yf3:(9=/tV|L<Snzx^kFmEBtzu:|/.;2' );
define( 'NONCE_KEY',        '/9r8x39NOl Qe&W@:[1HoRo3~a/5|=,^$M8pUTudYd`w]%I?AZ]+:7I<tA. 5P0P' );
define( 'AUTH_SALT',        'R$,ZC<-q:)pS$640)gQHt@F;c?MTxmQRp1hk]`[RqrzvKxJ>!3&Jyo8H>x< *8>L' );
define( 'SECURE_AUTH_SALT', 'lwSGxL&]V~YqrXzXx3w5TIf(qnj*GaWdeMN#|)_hIlWg9I1ny4o:g)~n}!]GlAX#' );
define( 'LOGGED_IN_SALT',   '=m5E|H]}#,8$4F?[,%LYP8arouotf@L6{pn^Ko?TdeeiM(U:cl^e,9~6$*[LZzG{' );
define( 'NONCE_SALT',       '+gFX?Ok{hwI+%n)m@]2B(jpLvXY>%D|Kx/H0j|*=~py{+gBeg>6V2W}b|]?ub,#s' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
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
