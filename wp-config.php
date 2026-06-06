<?php
define( 'WP_CACHE', true );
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
define( 'DB_NAME', 'u839480263_1MC6A' );

/** Database username */
define( 'DB_USER', 'u839480263_oQiXq' );

/** Database password */
define( 'DB_PASSWORD', '02C3KuPF9v' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '6DA*;(5W);+;pJM,Z_e`fBCX@]V|u{{31>vc[W`qGQt.8-JKGQ=IRl,BhQtmWN`K' );
define( 'SECURE_AUTH_KEY',   'SR}_Gtur;naOJ_Y`vDaF.TvD6`HEkwkmCmZChbEgz_=fP|mbn97OMT@cybEMk<.u' );
define( 'LOGGED_IN_KEY',     '}jIPpAnt2_*#ZG^YB9:247tHv!r@$`6c=P9dv(QX4fk6R+X$vs$}w0ED aip6#w>' );
define( 'NONCE_KEY',         'S!b75VqfPUQT3Ws?vF }yTGxUluGEoHb}h|MK{/97j}EXnVv}iM7#{xn|D(GEj^D' );
define( 'AUTH_SALT',         'X0(DD`%BO,[g R2A]N7+-rIMtlb)Jpa2l4li)E`i]U<>W^,/Avz>I{cDz^E>W>s:' );
define( 'SECURE_AUTH_SALT',  'e%QeUZn%o8oqHT7jMW@>DZVD9yMv+#|!aq66%fq6D1jjpu;LW&sF^CKk_M!zzV)Y' );
define( 'LOGGED_IN_SALT',    '|aSYTL&]Y=%W~[Y<W(#>epkmFsihB,lkdA}d707Md4sn7eQ66nu=@_RiVCvyPiGE' );
define( 'NONCE_SALT',        '7M/~)q*1dDov3jvi&WJghax76v=u~5q}SWSnCLdLwe#[c)XjymxmFFQ0  {d&|Z5' );
define( 'WP_CACHE_KEY_SALT', '2#:jCKD]%zl<,t ;PdWVx}P9^QUlt7+,e[Pk=:WiPkt%2n)x6IPuNn}JrInu-ij5' );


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

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', 'b264d0b8f0eb0a35e0dee50a5fc230e0' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';