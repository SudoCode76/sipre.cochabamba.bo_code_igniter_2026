<?php

// application/helpers/auth_helper.php
function check_login() {
    $CI =& get_instance();
    if (!$CI->session->userdata('is_logged_in')) {
        redirect('login');
    }
}
 