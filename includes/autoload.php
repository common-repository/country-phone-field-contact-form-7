<?php 
/*
check contact form 7 plugin is active.
*/
if(class_exists('WPCF7')){
	require NB_CPF_PATH. 'includes/settings.php';
	require NB_CPF_PATH. 'includes/country-text.php';
	require NB_CPF_PATH. 'includes/phone-text.php';
	require NB_CPF_PATH. 'includes/include-js-css.php';
}

/**
 * Fix for Contact Form 7 parsing shortcodes inside HTML comments.
 *
 * This function hooks into the form properties before they are parsed and
 * "neutralizes" any shortcode-like text found within <!-- ... --> comments
 * by changing `[` to `[--`. This prevents CF7 from creating "ghost"
 * fields that can cause validation and JavaScript conflicts with this addon.
 *
 * @param array $properties The properties of the contact form.
 * @return array The properties with neutralized shortcodes in comments.
 */
function nb_cpf_neutralize_shortcodes_in_comments( $properties ) {
    if ( isset( $properties['form'] ) ) {
        $properties['form'] = preg_replace_callback(
            '/<!--(.*?)-->/s',
            function( $matches ) {
                // $matches[1] contains the text inside the comment
                $comment_content = $matches[1];
                // Replace any string that looks like a shortcode with an inert version
                // e.g., `[tel*` becomes `[--tel*`
                $sanitized_content = preg_replace( '/\[(\w+\*?)/', '[--$1', $comment_content );
                // Return the full comment with the neutralized content
                return '<!--' . $sanitized_content . '-->';
            },
            $properties['form']
        );
    }
    return $properties;
}
add_filter( 'wpcf7_contact_form_properties', 'nb_cpf_neutralize_shortcodes_in_comments', 1 );