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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'V>:1[hbmu=bAHK>k)-4LU)Spij*Z]wi6pP6<Nl=e#ds:,_vcDegzQlf0NIA=Z$FV' );
define( 'SECURE_AUTH_KEY',   '|D -Myiwq%sq,)RV$ybp~_/b+(~-O?G9Yab=<F|U||6{!(~sWqG?Xh?|R8rJ:6T=' );
define( 'LOGGED_IN_KEY',     '3ue}Qy$1K+uk0z(erX<TW_TvcM+E7>{qv;#4j/=NX*QZ|.K/1?Z=E|`1Yc4&gW[C' );
define( 'NONCE_KEY',         '$Md3Up*7RDGY4Rj{j5S4]3BXO?fuUF(=D36acapg*m6//x_T-8M49Z&u5c(KXo?X' );
define( 'AUTH_SALT',         ']w7z^B|}5G]M^qH!)}*4-yBv]UZCR;aBqAft&>dN0pDLSR:qT<nY&<0|be^oo-QX' );
define( 'SECURE_AUTH_SALT',  '7*I4v,kbBDd}48JU>q%?Q+>M-(84LACD=l%lWLP;Q[6&FMu33mvG=Lx;SSh+|LwA' );
define( 'LOGGED_IN_SALT',    '<&2AW2Om&bit:ecbbWaMkgQRRksjGE!*TsC1m`0!V4a3j)b1IaoxQ@eQL!!Rq=:)' );
define( 'NONCE_SALT',        '1o_/Piop?7WG8[Jp9){r}v04`hj d9f1s[Z[#s!.pbLdff+XnjHDqCBh `?/;bx}' );
define( 'WP_CACHE_KEY_SALT', '7s (e*N~x`Y_NG4ib+*$:()kn+s6iHqMYK7l)f5Ycb&,Z ;9j&g$u>YxP} gifVs' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
