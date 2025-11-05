<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom Base Controller for PHP 8.2+
 * Prevents "Creation of dynamic property" deprecation warnings
 */

#[\AllowDynamicProperties]
class MY_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Common global setup can go here if needed
    }
}
