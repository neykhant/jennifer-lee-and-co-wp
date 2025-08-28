<?php
/**
 * We use WordPress's init hook to make sure
 * our blocks are registered early in the loading
 * process.
 *
 * @link https://developer.wordpress.org/reference/hooks/init/
 */

function register_acf_blocks() {
    /**
     * We register our block's with WordPress's handy
     * register_block_type();
     *
     * @link https://developer.wordpress.org/reference/functions/register_block_type/
     */
    register_block_type( dirname(__FILE__) . '/base' );
    register_block_type( dirname(__FILE__) . '/home-page' );
    register_block_type( dirname(__FILE__) . '/home-page-banner' );
    register_block_type( dirname(__FILE__) . '/home-page-gallery' );
    register_block_type( dirname(__FILE__) . '/home-page-about-us' );
    register_block_type( dirname(__FILE__) . '/home-advantage-card' );
    register_block_type( dirname(__FILE__) . '/home-service-professional' );
    register_block_type( dirname(__FILE__) . '/home-contact-us' );
    register_block_type( dirname(__FILE__) . '/about-us-banner' );
    register_block_type( dirname(__FILE__) . '/about-law-section' );
    register_block_type( dirname(__FILE__) . '/about-corporate' );
    register_block_type( dirname(__FILE__) . '/our-team-banner' );
    register_block_type( dirname(__FILE__) . '/our-team-card-list' );
    register_block_type( dirname(__FILE__) . '/about-recruitment-banner' );
    register_block_type( dirname(__FILE__) . '/about-services' );
    register_block_type( dirname(__FILE__) . '/about-welfare' );
    register_block_type( dirname(__FILE__) . '/about-recruiting-section' );
    register_block_type( dirname(__FILE__) . '/about-recruiting-lawyer-card-list' );
    register_block_type( dirname(__FILE__) . '/useful-links-banner' );
    register_block_type( dirname(__FILE__) . '/floating-button' );
    register_block_type( dirname(__FILE__) . '/useful-link-list' );
    register_block_type( dirname(__FILE__) . '/employee-compensation' );
    register_block_type( dirname(__FILE__) . '/not-found' );
    register_block_type( dirname(__FILE__) . '/copyright-section' );
    register_block_type( dirname(__FILE__) . '/copyright-statement' );
    register_block_type( dirname(__FILE__) . '/term-of-use-section' );
    register_block_type( dirname(__FILE__) . '/privacy-policy-section' );
    register_block_type( dirname(__FILE__) . '/content-list-common' );
    register_block_type( dirname(__FILE__) . '/civil-litigation' );
    register_block_type( dirname(__FILE__) . '/drafting-legal-document' );
    register_block_type( dirname(__FILE__) . '/divorce-proceeding' );
    register_block_type( dirname(__FILE__) . '/estate-management' );
    register_block_type( dirname(__FILE__) . '/sales-related-services' );
    register_block_type( dirname(__FILE__) . '/bankruptcy-petition-services' );
    register_block_type( dirname(__FILE__) . '/celebration-marriage' );
    register_block_type( dirname(__FILE__) . '/general-legal-advice' );
    register_block_type( dirname(__FILE__) . '/criminal-proceeding' );
    register_block_type( dirname(__FILE__) . '/contact-us-section' );
}

// Here we call our register_acf_block() function on init.
add_action( 'init', 'register_acf_blocks' );

function allowed_blocks_type($allowed_block_types, $editor_context ) {
    // In case, you need to find out all existing block, turn on DEBUG Mode and set memory limit to 2024mb and enable this code, it will show in the error log
    // $registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
    // $all_registered_blocks_key = array_keys($registered_blocks);
    // error_log(print_r($all_registered_blocks_key, true));

    return array(
        'vo-custom-blocks/base',        
        'vo-custom-blocks/home-page',        
        'vo-custom-blocks/home-page-banner',        
        'vo-custom-blocks/home-page-gallery',        
        'vo-custom-blocks/home-page-about-us',        
        'vo-custom-blocks/home-advantage-card',        
        'vo-custom-blocks/home-service-professional',        
        'vo-custom-blocks/home-contact-us',        
        'vo-custom-blocks/about-us-banner',        
        'vo-custom-blocks/about-law-section',        
        'vo-custom-blocks/about-corporate',        
        'vo-custom-blocks/our-team-card-list',        
        'vo-custom-blocks/about-recruitment-banner',        
        'vo-custom-blocks/about-services',        
        'vo-custom-blocks/useful-link-list',        
        'vo-custom-blocks/employee-compensation',        
        'vo-custom-blocks/not-found',        
        'vo-custom-blocks/copyright-section',        
        'vo-custom-blocks/copyright-statement',        
        'vo-custom-blocks/term-of-use-section',        
        'vo-custom-blocks/privacy-policy-section',        
        'vo-custom-blocks/content-list-common',        
        'vo-custom-blocks/civil-litigation',        
        'vo-custom-blocks/drafting-legal-document',        
        'vo-custom-blocks/divorce-proceeding',        
        'vo-custom-blocks/estate-management',        
        'vo-custom-blocks/bankruptcy-petition-services',        
        'vo-custom-blocks/celebration-marriage',        
        'vo-custom-blocks/general-legal-advice',        
        'vo-custom-blocks/criminal-proceeding',        
        'vo-custom-blocks/contact-us-section',        
    );
}

// add_filter('allowed_block_types_all', 'allowed_blocks_type', 10, 2);