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
define( 'AUTH_KEY',          '+-KIzg.uV,K@kdduRBE<bD]hz!I)]FTE!g=rCxM`sO{K.vH4pXvUD,C26&y^P6Xd' );
define( 'SECURE_AUTH_KEY',   'R0~L:NtmGoB Y6h5/G^?<B+f|sbHKHnakT|4[tDTKM7sTvWuaxgdA;=S4Q~UdT;?' );
define( 'LOGGED_IN_KEY',     'X{_}(m{~TGT6pmqCY![X]&S p*bK8wc:9 $xVR(Hn~9r!Nvr0KqtF~Bz)]k8?9w?' );
define( 'NONCE_KEY',         'uIce:mtRONIku.C?t7(ymx1s}R|ZR`!zHys+-#)9!x[sWA6}t9x8$tMUK{o^MLs!' );
define( 'AUTH_SALT',         '55.VvbJUT6Sr+pW?j|1tIZ>jc$W h]Y:E{gfYQ@e{UmAxs$relL6~tk{STY(x@RK' );
define( 'SECURE_AUTH_SALT',  '3 )_0/R7Mq49AYe]i6,Gm(.<fJd:AFdU.[+z$T+Yzr4~~]anDIaW]Uv*jJ)&1hp@' );
define( 'LOGGED_IN_SALT',    'mMyp#hFvE^JC-&(V#]oRSyiP&J5@p!#bd3p.n(D&|qPxWZ1m*RUk5:60y(U_!>e&' );
define( 'NONCE_SALT',        ',4=r)&pH*`Mdb~g+D@clr/(~jaQn?SXtWcFA|-t|uJhD2s.#<^,17`;5bG|uiz 1' );
define( 'WP_CACHE_KEY_SALT', '4@vDc?E EG,nh@!Nxp0jY~+jkh)#vAU),Den_utx^}Hx7u!_%#0`z!,cMR-ky=de' );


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
