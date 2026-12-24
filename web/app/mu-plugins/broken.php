<?php
/**
 * Plugin Name: Broken on purpose
 * Description: Crashes the home page, so a deploy of this branch fails its smoke test.
 */

add_action('template_redirect', function () {
    if (is_front_page()) {
        this_function_does_not_exist();
    }
});
