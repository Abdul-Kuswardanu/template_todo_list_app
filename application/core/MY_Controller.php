<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller
 * 
 * Extend CI_Controller dengan Template library
 * Semua controller admin extend dari ini
 */
class MY_Controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('template');
    }
}

