#!/usr/bin/env bash
set -euo pipefail

WP_PATH="${WP_PATH:-/Users/19h47/Sites/collective-la-cabane/app/public}"
WP_URL="${WP_URL:-collective-la-cabane.local}"

export WP_CLI_PHP_ARGS='-d error_reporting=0 -d display_errors=0'

WP=( wp --path="${WP_PATH}" --url="${WP_URL}" --quiet )

wp_out() {
	"${WP[@]}" "$@" 2>/dev/null | grep -Ev '^(Deprecated|PHP Deprecated|Notice|Warning):' | sed '/^[[:space:]]*$/d'
}

wp_id() {
	wp_out "$@" | grep -E '^[0-9]+$' | tail -1
}

wp_url() {
	wp_out post url "$@" | grep -E '^https?://' | tail -1
}

wp_archive_url() {
	local post_type="$1"
	local url

	url="$(
		wp_out eval "echo get_post_type_archive_link('${post_type}') ?: home_url('/ressources/');" \
			| tr -d '\n' \
			| sed 's/.*script>//' \
			| grep -oE 'https?://[^[:space:]<"]+' \
			| tail -1
	)"

	if [ -z "${url}" ]; then
		url="https://${WP_URL}/ressources/"
	fi

	echo "${url}"
}

create_page() {
	local title="$1"
	local slug="$2"
	local id

	id="$(wp_id post list --post_type=page --name="${slug}" --field=ID)"

	if [ -z "${id}" ]; then
		id="$(wp_id post create --post_type=page --post_title="${title}" --post_name="${slug}" --post_status=publish --porcelain)"
	fi

	echo "${id}"
}

ensure_menu() {
	local name="$1"
	local slug="$2"
	local menu_id

	menu_id="$(wp_out menu list --fields=term_id,slug --format=csv | awk -F, -v slug="${slug}" '$2 == slug { print $1 }' | tail -1)"

	if [ -z "${menu_id}" ]; then
		menu_id="$(wp_id menu create "${name}")"
	fi

	echo "${menu_id}"
}

clear_menu() {
	local menu_slug="$1"
	local id

	while IFS= read -r id; do
		if [ -n "${id}" ] && [ "${id}" -eq "${id}" ] 2>/dev/null && [ "${id}" -gt 0 ]; then
			"${WP[@]}" menu item delete "${id}" >/dev/null 2>&1 || true
		fi
	done < <(wp_out menu item list "${menu_slug}" --fields=db_id --format=csv | tail -n +2 | grep -E '^[0-9]+$')
}

PAGE_COLLECTIVE="$(create_page "La collective" "la-collective")"
PAGE_ACCOMP="$(create_page "Accompagnement" "accompagnement")"
RESSOURCES_URL="$(wp_archive_url resource)"
PAGE_ACTU="$(create_page "Actualités" "actualites")"
PAGE_CONTACT="$(create_page "Contact" "contact")"
PAGE_PARTICIPER="$(create_page "Nous rejoindre" "participer")"
PAGE_DOCUMENTS="$(create_page "Documents fondateurs" "documents-fondateurs")"
PAGE_LEGAL="$(create_page "Mentions légales" "mentions-legales")"
DOCUMENTS_URL="$(wp_url "${PAGE_DOCUMENTS}")"
PRIVACY_PAGE_ID="$(wp_id option get wp_page_for_privacy_policy)"

ensure_menu "Main Menu" "main-menu" >/dev/null
ensure_menu "Header CTA" "header-cta" >/dev/null
ensure_menu "Footer Menu" "footer-menu" >/dev/null
ensure_menu "Footer Documents" "footer-documents" >/dev/null
ensure_menu "Legals Menu" "legals-menu" >/dev/null

clear_menu main-menu
clear_menu header-cta
clear_menu footer-menu
clear_menu footer-documents
clear_menu legals-menu

"${WP[@]}" menu item add-post main-menu "${PAGE_COLLECTIVE}" --position=1 >/dev/null 2>&1
"${WP[@]}" menu item add-post main-menu "${PAGE_ACCOMP}" --position=2 >/dev/null 2>&1
"${WP[@]}" menu item add-custom main-menu "Ressources" "${RESSOURCES_URL}" --position=3 >/dev/null 2>&1
"${WP[@]}" menu item add-post main-menu "${PAGE_ACTU}" --position=4 >/dev/null 2>&1
"${WP[@]}" menu item add-post main-menu "${PAGE_CONTACT}" --position=5 >/dev/null 2>&1
"${WP[@]}" menu item add-post header-cta "${PAGE_PARTICIPER}" --position=1 >/dev/null 2>&1

"${WP[@]}" menu item add-post footer-menu "${PAGE_COLLECTIVE}" --position=1 >/dev/null 2>&1
"${WP[@]}" menu item add-post footer-menu "${PAGE_ACCOMP}" --title="Accompagnement & prestations" --position=2 >/dev/null 2>&1
"${WP[@]}" menu item add-custom footer-menu "Ressources" "${RESSOURCES_URL}" --position=3 >/dev/null 2>&1
"${WP[@]}" menu item add-post footer-menu "${PAGE_ACTU}" --position=4 >/dev/null 2>&1
"${WP[@]}" menu item add-post footer-menu "${PAGE_PARTICIPER}" --title="Participer" --position=5 >/dev/null 2>&1

"${WP[@]}" menu item add-custom footer-documents "Statuts" "${DOCUMENTS_URL}" --position=1 >/dev/null 2>&1
"${WP[@]}" menu item add-custom footer-documents "Charte" "${DOCUMENTS_URL}" --position=2 >/dev/null 2>&1
"${WP[@]}" menu item add-custom footer-documents "Règlement intérieur" "${DOCUMENTS_URL}" --position=3 >/dev/null 2>&1
"${WP[@]}" menu item add-custom footer-documents "Gouvernance" "${DOCUMENTS_URL}" --position=4 >/dev/null 2>&1

"${WP[@]}" menu item add-post legals-menu "${PAGE_LEGAL}" --position=1 >/dev/null 2>&1

if [ -n "${PRIVACY_PAGE_ID}" ] && [ "${PRIVACY_PAGE_ID}" != "0" ]; then
	"${WP[@]}" menu item add-post legals-menu "${PRIVACY_PAGE_ID}" --title="Confidentialité (RGPD)" --position=2 >/dev/null 2>&1
else
	"${WP[@]}" menu item add-custom legals-menu "Confidentialité (RGPD)" "#" --position=2 >/dev/null 2>&1
fi

"${WP[@]}" menu location assign main-menu main >/dev/null 2>&1
"${WP[@]}" menu location assign header-cta secondary >/dev/null 2>&1
"${WP[@]}" menu location assign footer-menu footer >/dev/null 2>&1
"${WP[@]}" menu location assign footer-documents footer_documents >/dev/null 2>&1
"${WP[@]}" menu location assign legals-menu legals >/dev/null 2>&1

if command -v wp >/dev/null 2>&1; then
	"${WP[@]}" eval '
		if ( ! function_exists( "update_field" ) ) {
			return;
		}

		$theme = get_field( "theme", "option" );
		if ( ! is_array( $theme ) ) {
			$theme = array();
		}

		$footer = is_array( $theme["footer"] ?? null ) ? $theme["footer"] : array();

		$theme["footer"] = array_merge(
			$footer,
			array(
				"tagline"                  => "Un lieu ressource culturel, coopératif et expérimental, ancré à Marseille et sur son territoire.",
				"email"                    => "contact@collectivelacabane.fr",
				"show_construction_notice" => 1,
				"construction_notice"      => "Site en construction 🚧",
			)
		);

		update_field( "theme", $theme, "option" );
	' >/dev/null 2>&1 || true
fi

echo "Main Menu:"
"${WP[@]}" menu item list main-menu --fields=title,url --format=table 2>/dev/null

echo ""
echo "Header CTA:"
"${WP[@]}" menu item list header-cta --fields=title,url --format=table 2>/dev/null

echo ""
echo "Footer Menu:"
"${WP[@]}" menu item list footer-menu --fields=title,url --format=table 2>/dev/null

echo ""
echo "Footer Documents:"
"${WP[@]}" menu item list footer-documents --fields=title,url --format=table 2>/dev/null

echo ""
echo "Legals Menu:"
"${WP[@]}" menu item list legals-menu --fields=title,url --format=table 2>/dev/null

echo ""
echo "Theme menu locations:"
"${WP[@]}" menu location list 2>/dev/null
