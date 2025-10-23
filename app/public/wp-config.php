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
define( 'AUTH_KEY',          '8C;Hz%t~3o:nzLA$zF(5+@x,V:3GOYS@8IIhOKB2Jq ^M8Y.5u>D Q1r|0A:`^0n' );
define( 'SECURE_AUTH_KEY',   'O;&cV&Vv~2kX1.C*xHh;0x_GA;,57>p$T>9[UM/6)v(A&Bsbuq3{W_?=i@9!5@{z' );
define( 'LOGGED_IN_KEY',     'fa<5yCoU>yit(?wJez2iM@dc175@0qoOJ*_Z`5G]}B(><iJ odn[6*5PfGq~~k8A' );
define( 'NONCE_KEY',         '[~42wkwp{=upnaT$Tp?{Dy15V:Cy:W[&x*/plO<bX78NZvwovM9Gyj6a{!MhMv01' );
define( 'AUTH_SALT',         '6IZjkMn:.qzGwMcs%v-6R=i;I6MTCe@x7KB~-YS8B5ZjH=o5H/.v&>}9E)BkO}Ll' );
define( 'SECURE_AUTH_SALT',  '%Q?&2jd/Tyg)Wf!C[)zg{/xCpxuAv(/HKTZ:Gj#rl|#9uXV%M7x,MK#mb:CkSO^{' );
define( 'LOGGED_IN_SALT',    'PLHl(Vt(2Nb29G+_4kJf=mkX`59jBz3E_t_=h5B>.2#c<=jb@!4Uu&trY/c+/FqB' );
define( 'NONCE_SALT',        '.T1gs~2XQ*C%=FeZA{J>3)7,(-Fd|axVREB#T7+Sw;~wN^o.&g5Fcivy_s@DT^}6' );
define( 'WP_CACHE_KEY_SALT', 'N`_<kT23HF6=+~K9neTd/=]%h^.fqb4@!&0D3olO>}gts--P.dc4I.CWha}J)#<s' );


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
