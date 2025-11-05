<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('grocery_CRUD');
    }

    public function index()
    {
        $crud = new grocery_CRUD();
        $crud->set_theme('bootstrap');
        $crud->set_table('slider');
        $crud->set_subject('Slider');

        // Show only specific columns
        $crud->columns('slider', 'status');
        
        // User can only edit the "status" field
        $crud->fields('status');
        $crud->edit_fields('status');
        $crud->required_fields('status');

        // Disable add and delete functionality
        $crud->unset_add();
        $crud->unset_delete();

        // Optional: prevent changing the slider name
        $crud->unset_edit_fields('slider'); // ensures only 'status' is editable
        
        // Optional: make 'slider' field read-only on edit form
        $crud->field_type('slider', 'readonly');

        $output = $crud->render();
        $this->_example_output($output);
    }

    public function _example_output($output = null)
    {
        $this->load->view('admin/common/header', (array)$output);
        $this->load->view('admin/dashboard', (array)$output);
        $this->load->view('admin/common/footer', (array)$output);
    }
}
