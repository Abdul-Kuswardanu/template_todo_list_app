<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * UI Helper Functions
 * 
 * Helper functions untuk memudahkan penggunaan components
 */

if (!function_exists('render_card')) {
    /**
     * Render card component
     * 
     * @param array $data Card data (title, value, icon, color, link)
     * @return string
     */
    function render_card($data) {
        $CI =& get_instance();
        return $CI->load->view('inc/components/card', $data, TRUE);
    }
}

if (!function_exists('render_table')) {
    /**
     * Render table component
     * 
     * @param array $data Table data (headers, data, id, class)
     * @return string
     */
    function render_table($data) {
        $CI =& get_instance();
        return $CI->load->view('inc/components/table', $data, TRUE);
    }
}

if (!function_exists('render_form')) {
    /**
     * Render form component
     * 
     * @param array $data Form data (action, method, fields, submit_text, csrf_token)
     * @return string
     */
    function render_form($data) {
        $CI =& get_instance();
        
        // Auto-add CSRF token if not provided
        if (!isset($data['csrf_token']) && $data['method'] === 'post') {
            $data['csrf_token'] = $CI->security->get_csrf_hash();
        }
        
        return $CI->load->view('inc/components/form', $data, TRUE);
    }
}

if (!function_exists('render_button')) {
    /**
     * Render button component
     * 
     * @param array $data Button data (text, type, class, icon, url, onclick)
     * @return string
     */
    function render_button($data) {
        $CI =& get_instance();
        return $CI->load->view('inc/components/button', $data, TRUE);
    }
}

if (!function_exists('render_modal')) {
    /**
     * Render modal component
     * 
     * @param array $data Modal data (id, title, content, footer, size)
     * @return string
     */
    function render_modal($data) {
        $CI =& get_instance();
        return $CI->load->view('inc/components/modal', $data, TRUE);
    }
}

if (!function_exists('render_alert')) {
    /**
     * Render alert component
     * 
     * @param array $data Alert data (type, message, dismissible, icon)
     * @return string
     */
    function render_alert($data) {
        $CI =& get_instance();
        return $CI->load->view('inc/components/alert', $data, TRUE);
    }
}

