<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Template Library - AdminLTE
 * 
 * Library untuk handle rendering template AdminLTE dengan abstraction layer
 * Programmer tidak perlu tahu detail template engine di belakangnya
 */
class Template {
    
    protected $CI;
    protected $data = array();
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->config('template');
    }
    
    /**
     * Set data untuk template
     * 
     * @param mixed $key Array atau string key
     * @param mixed $value Value jika key adalah string
     * @return $this
     */
    public function set($key, $value = null) {
        if (is_array($key)) {
            $this->data = array_merge($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }
        return $this;
    }
    
    /**
     * Render view dengan layout
     * 
     * @param string $view Nama view (tanpa .php)
     * @param array $data Data tambahan untuk view
     * @param string $layout_type Layout type: 'admin' atau 'todo' (default: 'admin')
     * @return void
     */
    public function render($view, $data = array(), $layout_type = 'admin') {
        // Merge data
        $view_data = array_merge($this->data, $data);
        
        // Set default values jika belum ada
        if (!isset($view_data['title'])) {
            $view_data['title'] = $this->CI->config->item('default_title');
        }
        
        if (!isset($view_data['active_menu'])) {
            $view_data['active_menu'] = $this->CI->config->item('default_active_menu');
        }
        
        // Tambahkan data yang diperlukan untuk partial views
        $view_data['css_files'] = $this->CI->config->item('css_files');
        $view_data['assets_path'] = $this->CI->config->item('assets_path');
        $view_data['template_features'] = $this->CI->config->item('template_features');
        
        // Content
        $content_view = $this->CI->load->view($view, $view_data, TRUE);
        
        // JavaScript files
        $js_content = $this->_load_js_files();
        
        // Pilih layout berdasarkan type
        if ($layout_type === 'todo') {
            $this->_render_todo_layout($view_data, $content_view, $js_content);
        } else {
            $this->_render_admin_layout($view_data, $content_view, $js_content);
        }
    }
    
    /**
     * Render admin layout (sidebar-based)
     */
    private function _render_admin_layout($view_data, $content_view, $js_content) {
        // Header (HTML head)
        $header_content = $this->CI->load->view('inc/header', $view_data, TRUE);
        
        // Header Bar (AdminLTE)
        $header_bar_content = $this->CI->load->view('inc/header_bar', $view_data, TRUE);
        
        // Sidebar
        $sidebar_content = $this->CI->load->view('inc/sidebar', $view_data, TRUE);
        
        // Breadcrumb (AdminLTE)
        $content_header = $this->CI->load->view('inc/breadcrumb', $view_data, TRUE);
        
        // Footer
        $footer_content = $this->CI->load->view('inc/footer', $view_data, TRUE);
        
        // Load layout dengan semua content yang sudah di-render
        $layout_data = array(
            'header_content' => $header_content,
            'header_bar_content' => $header_bar_content,
            'sidebar_content' => $sidebar_content,
            'content_header' => $content_header,
            'content_view' => $content_view,
            'footer_content' => $footer_content,
            'js_content' => $js_content
        );
        
        $this->CI->load->view('inc/layout', $layout_data);
    }
    
    /**
     * Render todo layout (navbar-based)
     */
    private function _render_todo_layout($view_data, $content_view, $js_content) {
        // Header (HTML head) - modifikasi body class untuk todo
        $view_data['body_class'] = 'todo-layout';
        $header_content = $this->CI->load->view('inc/header', $view_data, TRUE);
        
        // Navbar
        $navbar_content = $this->CI->load->view('inc/navbar', $view_data, TRUE);
        
        // Footer
        $footer_content = $this->CI->load->view('inc/footer', $view_data, TRUE);
        
        // Tambahkan baseUrl script dan todo.js
        $assets_path = $this->CI->config->item('assets_path');
        $base_url_script = '<script>window.baseUrl = "' . base_url() . '";</script>' . "\n";
        $todo_js = '<script src="' . base_url($assets_path . 'js/todo.js') . '"></script>' . "\n";
        $js_content = $base_url_script . $todo_js . $js_content;
        
        // Load layout dengan semua content yang sudah di-render
        $layout_data = array(
            'header_content' => $header_content,
            'navbar_content' => $navbar_content,
            'content_view' => $content_view,
            'footer_content' => $footer_content,
            'js_content' => $js_content
        );
        
        $this->CI->load->view('inc/layout_todo', $layout_data);
    }
    
    /**
     * Load JavaScript files untuk AdminLTE
     * 
     * @return string
     */
    private function _load_js_files() {
        $js_files = $this->CI->config->item('js_files');
        $assets_path = $this->CI->config->item('assets_path');
        
        $js_html = '';
        
        // Bootstrap 5 JS (CDN - temporary)
        $js_html .= '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>' . "\n";
        
        if (is_array($js_files)) {
            foreach ($js_files as $js_file) {
                // Skip bootstrap file jika menggunakan CDN
                if (strpos($js_file, 'bootstrap') === false) {
                    $js_html .= '<script src="' . base_url($assets_path . $js_file) . '"></script>' . "\n";
                }
            }
        }
        
        return $js_html;
    }
    
    /**
     * Get data
     * 
     * @param string $key Key data
     * @return mixed
     */
    public function get($key = null) {
        if ($key === null) {
            return $this->data;
        }
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }
    
    /**
     * Clear all data
     * 
     * @return $this
     */
    public function clear() {
        $this->data = array();
        return $this;
    }
}

