#!/bin/sh
set -e

echo "Waiting for WordPress files..."
i=0
while [ ! -f /var/www/html/wp-includes/version.php ]; do
  i=$((i + 1))
  if [ "$i" -gt 90 ]; then
    echo "WordPress files not ready"
    exit 1
  fi
  sleep 2
done

echo "Waiting for WordPress to accept CLI commands..."
i=0
until wp core version --allow-root >/dev/null 2>&1; do
  i=$((i + 1))
  if [ "$i" -gt 90 ]; then
    echo "WordPress CLI not ready"
    exit 1
  fi
  sleep 2
done

if ! wp core is-installed --allow-root 2>/dev/null; then
  echo "Installing WordPress..."
  wp core install \
    --url="http://localhost:8080" \
    --title="Pura Vida Prepping" \
    --admin_user="admin" \
    --admin_password="puraVidaLocal!" \
    --admin_email="admin@puravidaprepping.local" \
    --skip-email \
    --allow-root
else
  echo "WordPress already installed."
fi

wp rewrite structure '/%postname%/' --allow-root
wp rewrite flush --allow-root
wp theme activate pura-vida --allow-root
wp option update blogdescription "alternative energy" --allow-root
wp option update show_on_front page --allow-root

# Remove Hello World / Sample Page if present
wp post delete $(wp post list --post_type=post,page --name='hello-world,sample-page,privacy-policy' --field=ID --allow-root) --force --allow-root 2>/dev/null || true

get_or_create_page() {
  name="$1"
  title="$2"
  content="$3"
  template="$4"
  id=$(wp post list --post_type=page --name="$name" --field=ID --allow-root | head -1)
  if [ -z "$id" ]; then
    if [ -n "$content" ]; then
      id=$(wp post create --post_type=page --post_title="$title" --post_name="$name" --post_status=publish --post_content="$content" --porcelain --allow-root)
    else
      id=$(wp post create --post_type=page --post_title="$title" --post_name="$name" --post_status=publish --porcelain --allow-root)
    fi
  fi
  if [ -n "$template" ]; then
    wp post meta update "$id" _wp_page_template "$template" --allow-root
  fi
  echo "$id"
}

HOME_ID=$(get_or_create_page home "Home" "" "")
wp option update page_on_front "$HOME_ID" --allow-root

ABOUT_CONTENT='We at Pura Vida Prepping are always experimenting to find the easiest and most effective ways of getting energy in the jungle of Costa Rica. From solar to hydro to wood burning solutions, we try them all.

Off grid to on-grid and everything in between, we will bring you the most innovative solutions we can find to help sustain you in this ever changing world.'
ABOUT_ID=$(get_or_create_page about "About" "$ABOUT_CONTENT" "")

ENERGY_ID=$(get_or_create_page energy-freedom "Energy Freedom" "" "page-energy-freedom.php")
CONTACT_ID=$(get_or_create_page contact-us "Contact Us" "" "page-contact.php")

TESTIMONIALS_CONTENT='<p>Customers across Costa Rica trust Pura Vida Prepping for practical, jungle-ready energy solutions. Share your story — we love hearing how solar and off-grid tools change daily life.</p>
<blockquote><p>“Finally reliable power at our place in the hills. Clear advice and gear that actually works here.”</p><cite>— Local homeowner</cite></blockquote>'
TESTIMONIALS_ID=$(get_or_create_page testimonials "Testimonials" "$TESTIMONIALS_CONTENT" "")

# Categories
get_or_create_cat() {
  slug="$1"
  name="$2"
  id=$(wp term list category --slug="$slug" --field=term_id --allow-root | head -1)
  if [ -z "$id" ]; then
    id=$(wp term create category "$name" --slug="$slug" --porcelain --allow-root)
  fi
  echo "$id"
}

BIOLITE=$(get_or_create_cat biolite BIOLITE)
FELICITY=$(get_or_create_cat felicity-solar "FELICITY SOLAR")
DEYE=$(get_or_create_cat deye DEYE)

create_post_if_missing() {
  slug="$1"
  title="$2"
  cat="$3"
  content="$4"
  exists=$(wp post list --post_type=post --name="$slug" --field=ID --allow-root | head -1)
  if [ -z "$exists" ]; then
    wp post create --post_type=post --post_title="$title" --post_name="$slug" --post_status=publish --post_category="$cat" --post_content="$content" --allow-root >/dev/null
  fi
}

create_post_if_missing "biolite-travel-light" "BioLite Travel Light" "$BIOLITE" "<p>Compact rechargeable lighting for camp and cabin use. Contact us for availability.</p>"
create_post_if_missing "felicity-solar-mini-home-backup-kit" "Felicity solar mini home backup kit" "$FELICITY" "<p>A compact backup kit for essential loads. Contact us for more information.</p>"
create_post_if_missing "deye-5000-8000-watt-hybrid-inverter" "Deye 5000-8000 Watt hybrid inverter" "$DEYE" "<p>Hybrid inverter options for solar + storage control. Contact us for more information.</p>"
create_post_if_missing "400-500-watt-half-cell-mono-solar-panels" "400-500 Watt half cell mono solar panels" "$FELICITY" "<p>High-efficiency mono panels for rooftop arrays. Contact us for current stock.</p>"

# Primary menu
PRIMARY=$(wp menu list --fields=term_id,name --format=csv --allow-root | awk -F, '$2 ~ /^Primary$/ {print $1; exit}')
if [ -z "$PRIMARY" ]; then
  PRIMARY=$(wp menu create "Primary" --porcelain --allow-root)
fi

COUNT=$(wp menu item list "$PRIMARY" --format=count --allow-root)
if [ "$COUNT" = "0" ]; then
  wp menu item add-post "$PRIMARY" "$HOME_ID" --title="Home" --allow-root
  wp menu item add-post "$PRIMARY" "$ABOUT_ID" --title="About" --allow-root
  wp menu item add-post "$PRIMARY" "$ENERGY_ID" --title="Energy Freedom" --allow-root
  wp menu item add-post "$PRIMARY" "$CONTACT_ID" --title="Contact Us" --allow-root
  wp menu item add-term "$PRIMARY" category "$BIOLITE" --allow-root
  wp menu item add-term "$PRIMARY" category "$FELICITY" --allow-root
  wp menu item add-term "$PRIMARY" category "$DEYE" --allow-root
  wp menu item add-post "$PRIMARY" "$TESTIMONIALS_ID" --title="Testimonials" --allow-root
fi
wp menu location assign "$PRIMARY" primary --allow-root

FOOTER=$(wp menu list --fields=term_id,name --format=csv --allow-root | awk -F, '$2 ~ /^Footer$/ {print $1; exit}')
if [ -z "$FOOTER" ]; then
  FOOTER=$(wp menu create "Footer" --porcelain --allow-root)
  wp menu item add-post "$FOOTER" "$ABOUT_ID" --title="About" --allow-root
  wp menu item add-post "$FOOTER" "$ENERGY_ID" --title="Energy Freedom" --allow-root
  wp menu item add-post "$FOOTER" "$CONTACT_ID" --title="Contact" --allow-root
  wp menu item add-post "$FOOTER" "$TESTIMONIALS_ID" --title="Testimonials" --allow-root
fi
wp menu location assign "$FOOTER" footer --allow-root

echo ""
echo "Setup complete."
echo "Visit http://localhost:8080"
echo "Admin: http://localhost:8080/wp-admin  (admin / puraVidaLocal!)"
