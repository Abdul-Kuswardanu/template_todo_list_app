<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Todo Model
 * 
 * Model untuk operasi database tasks
 */
class Todo_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Get all tasks dengan filters
     * 
     * @param array $filters Filter options (task_type, status, priority, category_id)
     * @return array
     */
    public function get_all($filters = array()) {
        $this->db->select('t.*');
        $this->db->from('tasks t');
        $this->db->where('t.status !=', 'deleted');
        
        // Filter by task_type
        if (isset($filters['task_type']) && !empty($filters['task_type'])) {
            $this->db->where('t.task_type', $filters['task_type']);
        }
        
        // Filter by status
        if (isset($filters['status']) && !empty($filters['status'])) {
            $this->db->where('t.status', $filters['status']);
        }
        
        // Filter by priority
        if (isset($filters['priority']) && !empty($filters['priority'])) {
            $this->db->where('t.priority', $filters['priority']);
        }
        
        // Filter by category (melalui task_categories)
        if (isset($filters['category_id']) && !empty($filters['category_id'])) {
            $this->db->join('task_categories tc', 'tc.task_id = t.id', 'inner');
            $this->db->where('tc.category_id', $filters['category_id']);
            $this->db->group_by('t.id');
        }
        
        // Filter by date (completed_at untuk completed tasks)
        if (isset($filters['date_from']) && !empty($filters['date_from'])) {
            $this->db->where('DATE(completed_at) >=', $filters['date_from']);
        }
        if (isset($filters['date_to']) && !empty($filters['date_to'])) {
            $this->db->where('DATE(completed_at) <=', $filters['date_to']);
        }
        if (isset($filters['date']) && !empty($filters['date'])) {
            $this->db->where('DATE(completed_at)', $filters['date']);
        }
        
        // Order by
        $order_by = isset($filters['order_by']) ? $filters['order_by'] : 'created_at';
        $order_dir = isset($filters['order_dir']) ? $filters['order_dir'] : 'DESC';
        $this->db->order_by($order_by, $order_dir);
        
        $query = $this->db->get();
        $tasks = $query->result_array();
        
        // Get categories for each task
        foreach ($tasks as &$task) {
            $task['categories'] = $this->get_task_categories($task['id']);
            // Set first category for backward compatibility
            if (!empty($task['categories'])) {
                $task['category_name'] = $task['categories'][0]['name'];
                $task['category_color'] = $task['categories'][0]['color'];
                $task['category_icon'] = $task['categories'][0]['icon'];
            }
        }
        
        return $tasks;
    }
    
    /**
     * Get categories for a task
     * 
     * @param int $task_id
     * @return array
     */
    public function get_task_categories($task_id) {
        $this->db->select('c.*');
        $this->db->from('task_categories tc');
        $this->db->join('categories c', 'c.id = tc.category_id', 'inner');
        $this->db->where('tc.task_id', $task_id);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    /**
     * Get tasks by type
     * 
     * @param string $type daily|weekly|monthly
     * @param string $status pending|completed
     * @return array
     */
    public function get_by_type($type, $status = 'pending') {
        return $this->get_all(array(
            'task_type' => $type,
            'status' => $status
        ));
    }
    
    /**
     * Get task by ID
     * 
     * @param int $id
     * @return array|null
     */
    public function get_by_id($id) {
        $this->db->select('t.*');
        $this->db->from('tasks t');
        $this->db->where('t.id', $id);
        $this->db->where('t.status !=', 'deleted');
        
        $query = $this->db->get();
        $task = $query->row_array();
        
        if ($task) {
            // Get categories for this task
            $task['categories'] = $this->get_task_categories($id);
            // Set first category for backward compatibility
            if (!empty($task['categories'])) {
                $task['category_name'] = $task['categories'][0]['name'];
                $task['category_color'] = $task['categories'][0]['color'];
                $task['category_icon'] = $task['categories'][0]['icon'];
                $task['category_id'] = $task['categories'][0]['id']; // For form compatibility
            }
        }
        
        return $task;
    }
    
    /**
     * Get statistics
     * 
     * @param string $type Task type (optional)
     * @return array
     */
    public function get_statistics($type = null) {
        $this->db->select('
            COUNT(*) as total,
            SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed
        ');
        $this->db->from('tasks');
        $this->db->where('status !=', 'deleted');
        
        if ($type) {
            $this->db->where('task_type', $type);
        }
        
        $query = $this->db->get();
        $result = $query->row_array();
        
        return array(
            'total' => (int)$result['total'],
            'pending' => (int)$result['pending'],
            'completed' => (int)$result['completed']
        );
    }
    
    /**
     * Create new task
     * 
     * @param array $data Task data (category_ids akan di-extract)
     * @return int Insert ID
     */
    public function create($data) {
        // Extract category_ids if exists
        $category_ids = array();
        if (isset($data['category_ids']) && is_array($data['category_ids'])) {
            $category_ids = $data['category_ids'];
            unset($data['category_ids']);
        } elseif (isset($data['category_id']) && !empty($data['category_id'])) {
            // Support single category_id for backward compatibility
            $category_ids = array($data['category_id']);
            unset($data['category_id']);
        }
        
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tasks', $data);
        $task_id = $this->db->insert_id();
        
        // Insert task categories
        if (!empty($category_ids) && $task_id) {
            $this->set_task_categories($task_id, $category_ids);
        }
        
        return $task_id;
    }
    
    /**
     * Set categories for a task
     * 
     * @param int $task_id
     * @param array $category_ids
     * @return bool
     */
    public function set_task_categories($task_id, $category_ids) {
        // Delete existing categories
        $this->db->where('task_id', $task_id);
        $this->db->delete('task_categories');
        
        // Insert new categories
        if (!empty($category_ids)) {
            foreach ($category_ids as $category_id) {
                $this->db->insert('task_categories', array(
                    'task_id' => $task_id,
                    'category_id' => $category_id
                ));
            }
        }
        
        return true;
    }
    
    /**
     * Update task
     * 
     * @param int $id
     * @param array $data Task data (category_ids akan di-extract)
     * @return bool
     */
    public function update($id, $data) {
        // Extract category_ids if exists
        $category_ids = array();
        if (isset($data['category_ids']) && is_array($data['category_ids'])) {
            $category_ids = $data['category_ids'];
            unset($data['category_ids']);
        } elseif (isset($data['category_id']) && !empty($data['category_id'])) {
            // Support single category_id for backward compatibility
            $category_ids = array($data['category_id']);
            unset($data['category_id']);
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        $this->db->where('status !=', 'deleted');
        $result = $this->db->update('tasks', $data);
        
        // Update task categories if provided
        if (!empty($category_ids) || isset($data['category_ids'])) {
            $this->set_task_categories($id, $category_ids);
        }
        
        return $result;
    }
    
    /**
     * Toggle task status (pending <-> completed)
     * 
     * @param int $id
     * @return bool
     */
    public function toggle_status($id) {
        $task = $this->get_by_id($id);
        
        if (!$task) {
            return false;
        }
        
        $new_status = ($task['status'] == 'completed') ? 'pending' : 'completed';
        $data = array(
            'status' => $new_status,
            'updated_at' => date('Y-m-d H:i:s')
        );
        
        if ($new_status == 'completed') {
            $data['completed_at'] = date('Y-m-d H:i:s');
        } else {
            $data['completed_at'] = null;
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Delete task (soft delete)
     * 
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $data = array(
            'status' => 'deleted',
            'updated_at' => date('Y-m-d H:i:s')
        );
        return $this->update($id, $data);
    }
}

