<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Category Model
 * 
 * Model untuk operasi database categories
 */
class Category_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Get all categories
     * 
     * @return array
     */
    public function get_all() {
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get('categories');
        return $query->result_array();
    }
    
    /**
     * Get category by ID
     * 
     * @param int $id
     * @return array|null
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get('categories');
        return $query->row_array();
    }
    
    /**
     * Create category
     * 
     * @param array $data
     * @return int Insert ID
     */
    public function create($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('categories', $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update category
     * 
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('categories', $data);
    }
    
    /**
     * Delete category
     * 
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('categories');
    }
}

