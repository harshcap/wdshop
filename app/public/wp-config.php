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
define( 'AUTH_KEY',          'CRj**ULKuZ[OZK&!(SYoDt_s/%j0skH=5H0},A!!,AV]!d(n1xP@4[oV?<^j>.=;' );
define( 'SECURE_AUTH_KEY',   '-%+<2Gf<bAZt^(8:xc-b&QT*VcKiMR3`@|B4Y0Y2Fax=Kqz{0-!9C)N$lH<FsPRk' );
define( 'LOGGED_IN_KEY',     'bDG+|^_J-$AYk[d:(Wn5H)a0>]fuZ.rlXo)gQxpoi2_:NS.P3w3F=&O::LCST~2*' );
define( 'NONCE_KEY',         'HGvp.{L+/@D!?20OfZk TqR4V-Fk6t>XUz:s`KmL,;)?fs$xJa q+M+!b0U%GBU ' );
define( 'AUTH_SALT',         ',!s]K@lS_$4t4/c]PBipB=G=,v53-.,*J]_$=2w|+o@?j8{hnE>f Ix.-3i[|uWG' );
define( 'SECURE_AUTH_SALT',  '>PjTI(+z2Yb?B[Q>4]kaJg#f-d(U:m=^/.v@yw(D-A7Hy(Idb7[_koET1JpyeLlp' );
define( 'LOGGED_IN_SALT',    '2$=];8sk^BA/y^|A<)k7|pEP -^cQMNHpMat$f:b}f[TkysQQ?H0~%[3Jw;uo3hy' );
define( 'NONCE_SALT',        'XX?S%?E9zk`960t6Zgf[S+o5rjO:fW|v[*bRA[B,wbc^lWm{7  K2A*+5#yaB5a/' );
define( 'WP_CACHE_KEY_SALT', '@AgjjQT4d.z^q0:Wn T[vz<<Lr1=b|dy!{n#5%&2`<FsyCj9xDF*?>?lPE37$gts' );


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
