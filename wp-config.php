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
define( 'AUTH_KEY',          'cP[G!j.J1v]wGAk7;i`R-#i5..*DIwf1cMql>G`4XB#2![-d}C-M=Vj+_Fic.},W' );
define( 'SECURE_AUTH_KEY',   ')7cPab/sZY{^f24hdTu$amM67_1YO>WhlG_L8}jS}3TZXHsM=[`%}-x^Tr_gah_!' );
define( 'LOGGED_IN_KEY',     ';M2X+k:h{8%gf~JEB<d))CbU2P13=f`Xpg<|ENLs/&4|AMY]rp`]X[x2T_1&_=}i' );
define( 'NONCE_KEY',         '>}3/q|ytD%E*/FWLaSD-!M.*[iKmvNhuicu7D!%6Gl$w7$?(PIKN7b.EGz`J)&or' );
define( 'AUTH_SALT',         'c.7#$NR@pfPgjjwqn:o%YN0Px*9MP$DGi>z&.* ;B;U%~z0D|x#0n(}=91D+l_v,' );
define( 'SECURE_AUTH_SALT',  '|pijiSK0<- z3wT#<GQo8ZNy@pTNoAeZn>ZG7beAvD%BA!zkD[}I{G :l@?O]FFD' );
define( 'LOGGED_IN_SALT',    ')&q/57T)f#WY,$CRPdmwS2ZB-XL|LnO],4qao`#`|%slA2#L55FsmkK:j.{f9@#P' );
define( 'NONCE_SALT',        'BH;i[{IWk&7cW-I|60-aI`5O19JB%zS@TB:FI/n<[ww5jrdYfM/yZVnTxLK~G;gz' );
define( 'WP_CACHE_KEY_SALT', 'q,GfU}pB$4i]P%.zxr_;2:{hgf$MCS&@Gd>sn_SfJ8I7TS*h&bf@Fsw>GjCr%=mR' );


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
