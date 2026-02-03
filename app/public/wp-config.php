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
define( 'AUTH_KEY',          'EAIccOF(9#z$gu*/[!kt N9(R~G!C%Dq2,c9@D~A&uMy0:NdXw%wSR)Iii0m3uKE' );
define( 'SECURE_AUTH_KEY',   '2[Y6h5Le.HxyjNGPj2%gCe.~i-p_IQBp$p8i(8)e1Bv{F}.% i6{Pg~*A=L:<4o,' );
define( 'LOGGED_IN_KEY',     ' fP;y}VOZB8A#XA!7&(+L(fgquakEU1KGg.Q{t,XPFdo1S35Sx[j9F?(HOZ.NK=(' );
define( 'NONCE_KEY',         'n&?qeeUwHbQFD7l)UOp)gjT+_.XoP9<CEpXDt20N#k5jMcZ@co[}F<62;zI|#?B ' );
define( 'AUTH_SALT',         'yC%zL*xo7tI7EEP<Rh-BrL0r?fSV&e|q,/(tZc&VEG!L<2F]=_koF*(7D*4j3hO<' );
define( 'SECURE_AUTH_SALT',  'Vqb}:4T2f^DphISO.~0(hl%y`?(%o6VyVCc9#tIZO#2%gM~M)U/:8X5;*+:P4MG3' );
define( 'LOGGED_IN_SALT',    '^:epA<9k[8A|:Vfn18`e#Qyzn;rCE!Ca3h.t>>^*>t:Z=<0XIMEsFc=7rz&2%AE1' );
define( 'NONCE_SALT',        '8!ZrD:TEW|go^V),k?hlpFL3YJRG`M:lG6<CSdm$VZ:0K7iCM]7$C 36s}NS@]`<' );
define( 'WP_CACHE_KEY_SALT', 'sZHv=d1+~aF@>yg`,yU+(+XV|UrS m`#SS}}q/#G1X^lfOHdd=%$e)fyWG#Ja3$!' );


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
