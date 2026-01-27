<header class="site-header" style="padding:20px; background:#f5f5f5;">
    <div class="site-branding">
        <?php if ( function_exists('the_custom_logo') ) the_custom_logo(); ?>
        <h1 class="site-title"><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
        <p class="site-description"><?php bloginfo('description'); ?></p>
    </div>

    <nav class="site-navigation">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id'        => 'primary-menu',
        ));
        ?>
    </nav>
</header>
