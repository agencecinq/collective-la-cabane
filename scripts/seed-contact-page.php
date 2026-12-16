<?php
/**
 * Seed the Contact page and Contact Form 7 markup.
 *
 * Usage: wp eval-file scripts/seed-contact-page.php
 *
 * @package CollectiveLaCabane
 */

if ( ! function_exists( 'update_field' ) ) {
	echo "ACF is required.\n";
	return;
}

$page_slug = 'contact';

/**
 * Returns the Contact page ID, creating the page when missing.
 *
 * @param string $slug Page slug.
 * @return int
 */
function cabane_seed_get_or_create_contact_page( string $slug ): int {
	$page = get_page_by_path( $slug );

	if ( $page instanceof WP_Post ) {
		return (int) $page->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'  => 'Contact',
			'post_name'   => $slug,
			'post_type'   => 'page',
			'post_status' => 'publish',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		echo esc_html( sprintf( 'Failed to create page: %s', $page_id->get_error_message() ) ) . "\n";
		return 0;
	}

	return (int) $page_id;
}

/**
 * Returns the first Contact Form 7 form ID.
 *
 * @return int
 */
function cabane_seed_contact_form_id(): int {
	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'orderby'        => 'ID',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);

	return ! empty( $forms ) ? (int) $forms[0] : 0;
}

/**
 * Returns the Contact Form 7 form template markup.
 *
 * @return string
 */
function cabane_seed_contact_form_template(): string {
	$privacy_url = get_privacy_policy_url();
	$privacy_url = is_string( $privacy_url ) && '' !== $privacy_url ? $privacy_url : '#';

	return <<<HTML
<p><label>Objet de votre message<br />
[select* your-subject "Demande d'accompagnement" "Demande de prestation" "Proposition de partenariat" "Question générale"]</label></p>

<p><label>Nom<br />
[text* your-name autocomplete:name placeholder "Votre nom"]</label></p>

<p><label>E-mail<br />
[email* your-email autocomplete:email placeholder "votre@email.fr"]</label></p>

<p><label>Structure (facultatif)<br />
[text your-organization placeholder "Association, collectif, structure…"]</label></p>

<p><label>Votre message<br />
[textarea* your-message placeholder "Dites-nous en quelques mots votre projet, votre besoin ou votre question…"]</label></p>

<p>[acceptance gdpr] J'accepte que mes données soient utilisées pour traiter ma demande, conformément à la <a href="{$privacy_url}">politique de confidentialité</a> (RGPD).[/acceptance]</p>

<p>[submit "Envoyer le message"]</p>
HTML;
}

/**
 * Updates the Contact Form 7 form via the CF7 API.
 *
 * @param int $form_id Contact Form 7 post ID.
 * @return void
 */
function cabane_seed_contact_form_markup( int $form_id ): void {
	if ( $form_id <= 0 || ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}

	$contact_form = WPCF7_ContactForm::get_instance( $form_id );

	if ( ! $contact_form instanceof WPCF7_ContactForm ) {
		return;
	}

	$markup     = cabane_seed_contact_form_template();
	$properties = $contact_form->get_properties();

	$properties['form']     = $markup;
	$properties['locale']   = 'fr_FR';
	$properties['mail']     = array(
		'active'             => true,
		'subject'            => '[Collective La Cabane] [your-subject]',
		'sender'             => '[your-name] <wordpress@collectivelacabane.local>',
		'recipient'          => 'contact@collectivelacabane.fr',
		'body'               => "Objet : [your-subject]\n\nDe : [your-name] <[your-email]>\nStructure : [your-organization]\n\nMessage :\n[your-message]",
		'additional_headers' => 'Reply-To: [your-email]',
		'attachments'        => '',
		'use_html'           => false,
		'exclude_blank'      => false,
	);
	$properties['messages'] = array(
		'mail_sent_ok'             => 'Merci pour votre message. Il a bien été envoyé.',
		'mail_sent_ng'             => 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer ou nous écrire directement par e-mail.',
		'validation_error'         => 'Certains champs sont invalides. Merci de vérifier le formulaire.',
		'spam'                     => 'Une erreur est survenue lors de l\'envoi. Veuillez réessayer ou nous écrire directement par e-mail.',
		'accept_terms'             => 'Vous devez accepter la politique de confidentialité pour envoyer le formulaire.',
		'invalid_required'         => 'Ce champ est obligatoire.',
		'invalid_too_long'         => 'Ce champ est trop long.',
		'invalid_too_short'        => 'Ce champ est trop court.',
		'upload_failed'            => 'Une erreur est survenue lors du téléversement du fichier.',
		'upload_file_type_invalid' => 'Ce type de fichier n\'est pas autorisé.',
		'upload_file_too_large'    => 'Le fichier est trop volumineux.',
		'upload_invalid_type'      => 'Ce type de fichier n\'est pas autorisé.',
		'captcha_verify'           => 'La vérification du captcha a échoué.',
		'captcha_match'            => 'La vérification du captcha a échoué.',
	);

	$contact_form->set_properties( $properties );
	$contact_form->save();
}

$page_id = cabane_seed_get_or_create_contact_page( $page_slug );

if ( $page_id <= 0 ) {
	return;
}

$form_id = cabane_seed_contact_form_id();
cabane_seed_contact_form_markup( $form_id );

wp_update_post(
	array(
		'ID'           => $page_id,
		'post_content' => '<p>Une demande d\'accompagnement, une prestation, un partenariat ou simplement une question ? Écrivez-nous, on vous répond.</p>',
	)
);

update_field(
	'page_header',
	array(
		'overline'  => 'Contact',
		'title'     => 'On vous <span style="color:#2E8AD6">écoute</span>',
		'show_star' => 1,
	),
	$page_id
);

if ( $form_id > 0 ) {
	update_field(
		'blocks',
		array(
			array(
				'acf_fc_layout' => 'contact',
				'content'       => array(
					'form'    => $form_id,
					'info'    => array(
						'title'    => 'Nous joindre',
						'email'    => 'contact@collectivelacabane.fr',
						'location' => 'Marseille & son territoire',
					),
					'discord' => array(
						'title' => 'Plutôt en direct ?',
						'text'  => 'Rejoignez la conversation sur notre serveur Discord.',
						'link'  => array(
							'title'  => 'Rejoindre le Discord',
							'url'    => '#',
							'target' => '_blank',
						),
					),
				),
			),
		),
		$page_id
	);
}

echo esc_html(
	sprintf(
		'Contact page seeded at %s (form ID: %d)',
		get_permalink( $page_id ),
		$form_id
	)
) . "\n";
