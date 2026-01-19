<?php 
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

?>
<div class="spiderwares_page spiderwares_settings_page wrap">
    <div class="card">
    <!-- Display the plugin title and version -->
        <h1 class="title">
            <?php 
            echo esc_html__( 'Subscribe and Save', 'subscribe-and-save-for-woocommerce-subscription' ) . ' ' . esc_html( SASWS_VERSION ) . ' ' . 
            ( defined( 'SASWS_PREMIUM' ) 
                ? '<span class="premium" style="display: none">' . esc_html__( 'Premium', 'subscribe-and-save-for-woocommerce-subscription' ) . '</span>' 
                : '' 
            ); 
            ?>
        </h1>

        <!-- Plugin description and external links -->
        <div class="spiderwares_settings_page_desc about-text">
            <p>
                <?php 
                printf( 
                    // translators: %s: five-star rating in HTML format
                    esc_html__( 'Thank you for choosing our plugin! If you’re happy with its performance, we’d be grateful if you could give us a five-star %s rating. Your support helps us improve and deliver even better features.', 'subscribe-and-save-for-woocommerce-subscription' ), 
                    '<span style="color:#ff0000">&#9733;&#9733;&#9733;&#9733;&#9733;</span>' 
                ); 
                ?>
                <br/>
                <!-- Add links to reviews, changelog, and discussion pages -->
                <a href="<?php echo esc_url( SASWS_REVIEWS ); ?>" target="_blank"><?php esc_html_e( 'Reviews', 'subscribe-and-save-for-woocommerce-subscription' ); ?></a> |
                <a href="<?php echo esc_url( SASWS_CHANGELOG ); ?>" target="_blank"><?php esc_html_e( 'Changelog', 'subscribe-and-save-for-woocommerce-subscription' ); ?></a> |
                <a href="<?php echo esc_url( SASWS_DISCUSSION ); ?>" target="_blank"><?php esc_html_e( 'Discussion', 'subscribe-and-save-for-woocommerce-subscription' ); ?></a>
            </p>
        </div>
    </div>

    <!-- Navigation tabs for plugin settings -->
    <div class="spiderwares_settings_page_nav">
        <h2 class="nav-tab-wrapper">
            <!-- General settings tab -->
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=spiderwares-sasws&tab=general' ) ); ?>" 
                class="<?php echo esc_attr( $active_tab === 'general' ? 'nav-tab nav-tab-active sasws-tab' : 'nav-tab sasws-tab' ); ?>">
                <span class="sasws-tab-inner">
                    <img src="<?php echo esc_url( SASWS_URL . 'assets/img/general.svg'); ?>" alt="General Icon" class="sasws-tab-icon"/>
                    <span class="sasws-tab-label">
                        <?php echo esc_html__( 'General', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                    </span>
                </span>
            </a>
            
            <!-- Localization settings tab -->
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=spiderwares-sasws&tab=localization' ) ); ?>" 
                class="<?php echo esc_attr( $active_tab === 'localization' ? 'nav-tab nav-tab-active sasws-tab' : 'nav-tab sasws-tab' ); ?>">
                <span class="sasws-tab-inner">
                    <img src="<?php echo esc_url( SASWS_URL . 'assets/img/localization.svg'); ?>" alt="Localization Icon" class="sasws-tab-icon"/>
                    <span class="sasws-tab-label">
                        <?php esc_html_e( 'Localization', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                    </span>
                </span>
            </a>

            <!-- Plans & Rules settings tab -->
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=spiderwares-sasws&tab=plans-and-rules-setting' ) ); ?>" 
                class="<?php echo esc_attr( $active_tab === 'plans-and-rules-setting' ? 'nav-tab nav-tab-active sasws-tab' : 'nav-tab sasws-tab' ); ?>">
                <span class="sasws-tab-inner">
                    <img src="<?php echo esc_url( SASWS_URL . 'assets/img/plans-rules.svg'); ?>" alt="Plans & Rules Setting Icon" class="sasws-tab-icon"/>
                    <span class="sasws-tab-label">
                        <?php esc_html_e( 'Plans & Rules Setting', 'subscribe-and-save-for-woocommerce-subscription' ); ?>
                    </span>
                </span>
            </a>
        </h2>
    </div>

    <div class="spiderwares_settings_page_content">
        <?php
            $fields = [];

            if ( $active_tab === 'general' ) :
                $fields = SASWS_Data_Fields::general_Options();
            elseif ( $active_tab === 'localization' ) :
                $fields = SASWS_Data_Fields::label_Options();
            endif;

            // Load the content for the currently active tab dynamically.
            require_once SASWS_PATH . 'includes/admin/views/' . $active_tab . '.php';
        ?>
    </div>

</div>