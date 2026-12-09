#!/usr/bin/env bash
# The "before": Hostellerie Marchal as the client built it over the years, by hand in wp-admin.
# Elementor pages, PHP in Code Snippets, options and menus set by hand. Nothing here uses Loopress.
#
#   legacy/build.sh                    # WP-CLI on this machine, run from the site's root
#   WP="wpbox wp" legacy/build.sh      # or any command that runs WP-CLI against the site
#
# Run it once, on a fresh site: it creates the pages and media again on every run.
set -euo pipefail
WP=${WP:-wp}
here=$(cd "$(dirname "$0")" && pwd)

# The plugins and theme the client picked, at the versions the takeover finds.
$WP plugin install elementor --version=4.4.3 --activate
$WP plugin install code-snippets --version=4.2.0 --activate
$WP plugin install contact-form-7 --version=6.2.6 --activate
$WP theme install hello-elementor --version=3.5.2 --activate

# Settings > General, Reading, Discussion and Permalinks, typed in by hand.
$WP option update blogname "Hostellerie Marchal"
$WP option update blogdescription "Hotel and restaurant on Lake Gérardmer, since 1931"
$WP option update timezone_string "Europe/Paris"
$WP option update date_format "j F Y"
$WP option update time_format "H:i"
$WP option update start_of_week 1
$WP option update default_comment_status closed
# Read by the [hm_contact] snippet.
$WP option update hm_contact '{"phone":"+33 3 29 60 41 18","email":"bonjour@hostellerie-marchal.fr","address":"18 chemin de la Rive, 88400 Gérardmer"}' --format=json
$WP rewrite structure "/%postname%/"

# Photos uploaded to the media library (Wikimedia Commons, public domain or CC0, see the README).
commons=https://upload.wikimedia.org/wikipedia/commons/thumb
media() { $WP media import "$commons/$1" --title="$2" --porcelain; }
lake=$(media "8/8a/Lac_Gerardmer.JPG/1280px-Lac_Gerardmer.JPG" "Lake Gérardmer")
shore=$(media "b/b4/VOL_-_abord_du_lac_de_G%C3%A9rardmer.JPG/1280px-VOL_-_abord_du_lac_de_G%C3%A9rardmer.JPG" "The shore")
room=$(media "e/e6/Mobilier_fran%C3%A7ais_traditionnel_-_Chambre_1.jpg/1280px-Mobilier_fran%C3%A7ais_traditionnel_-_Chambre_1.jpg" "Room 4")
munster=$(media "4/4a/Munster_gratin%C3%A9.jpg/1280px-Munster_gratin%C3%A9.jpg" "Munster gratiné")
tart=$(media "b/ba/Tarte_aux_myrtilles%2C_L%27Antigel%2C_Les_Menuires.jpg/1280px-Tarte_aux_myrtilles%2C_L%27Antigel%2C_Les_Menuires.jpg" "Tarte aux myrtilles")

# Pages and their Elementor data, the snippets, the contact form and the menus: site.php, run
# inside WordPress. WP-CLI's eval takes the code as an argument, so this works in a container too.
$WP eval "\$media = ['lake' => $lake, 'shore' => $shore, 'room' => $room, 'munster' => $munster, 'tart' => $tart]; $(sed 1d "$here/site.php")"
$WP rewrite flush
