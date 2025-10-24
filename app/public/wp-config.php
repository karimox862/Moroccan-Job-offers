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
define( 'AUTH_KEY',          '&D,v~-Qg#Bf]f*iuqncGD.Ad0y`H*nKz}@VT1!;2B{/{#99(?D|y>Ce$O!a3qezz' );
define( 'SECURE_AUTH_KEY',   '#!3uFDHWzoU)kw(0**U+K,-q|_E:Xu|=12~hN_$_n21J%U[]Kq5jmO:})&35INpO' );
define( 'LOGGED_IN_KEY',     'rX@3x->Q!gRXs4?{i.8AkGtS]PLvHP0bUjT^<&*P/.oCz`:1ciODQU2L%7qb|!aT' );
define( 'NONCE_KEY',         'Arpc2i>#iepv>ZO0dv}7!6Qu-9iU$RHJ5^Tz=&/6xVg!,y@K1D9%X6c=K/K17Y_N' );
define( 'AUTH_SALT',         'O@7eKXDa&9=M;8h*!an0$Ej9{MZ3e>x7=wK2zvl`I2rsujh_&C$C:cLF@TT0GkRE' );
define( 'SECURE_AUTH_SALT',  'Ne2,MiScA~r,%G?.z2Mpq5p/UOnj|s:|zd%py?2bfAAE7C$pq-IzLP9g>!~@8`!,' );
define( 'LOGGED_IN_SALT',    'JWC&^%R<6$$V=H5r_GX,$~,)RqWDt7C]=EXBFz{k%R<=R$;|Qbu(buH)v(]FU@ms' );
define( 'NONCE_SALT',        'Iq|UA7qZhlQz20nk`2<K]cG[TcOp!M@TB_HTUP`1lYR>6CRZciv_w1C~:QR*ew93' );
define( 'WP_CACHE_KEY_SALT', 'qoL$#$Hwc:)BYvSNJRYkHlL/SBS -gH1_Tgw*lJ dq-XwOTErdc+S33MaB[louRZ' );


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
