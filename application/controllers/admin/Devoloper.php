<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Devoloper extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('grocery_CRUD');
        $this->load->database();

        // Check if user is logged in
        if (!$this->session->userdata('user_email')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $crud = new grocery_CRUD();
        $crud->set_theme('bootstrap');
        $crud->set_table('devoloper_properties');
        $crud->set_subject('Devoloper Property');

        // Display these fields in the list
        $crud->columns('title', 'image', 'prise', 'status');

        // Enable file upload
        $crud->set_field_upload('image', 'uploads/properties');

        // ✅ Show actual image thumbnail in list view
        $crud->callback_column('image', function ($value) {
            if (!empty($value) && file_exists(FCPATH . 'uploads/properties/' . $value)) {
                return '<img src="' . base_url('uploads/properties/' . $value) . '" style="width:80px; height:auto; border-radius:5px;">';
            }
            return '<span style="color:#999;">No Image</span>';
        });

        // ✅ Show image in view/read mode (instead of filename)
        $crud->callback_read_field('image', function ($value) {
            if (!empty($value) && file_exists(FCPATH . 'uploads/properties/' . $value)) {
                return '<img src="' . base_url('uploads/properties/' . $value) . '" style="max-width:225px; height:auto; border-radius:6px; box-shadow:0 2px 8px rgba(0,0,0,0.15);">';
            }
            return '<span style="color:#999;">No Image</span>';
        });

        // ✅ Only allow editing status
        $crud->fields('status');
        $crud->edit_fields('status');
        $crud->required_fields('status');

        // Disable add/delete
        $crud->unset_add();
        $crud->unset_delete();
        $crud->unset_clone();
        $crud->unset_export();
        $crud->unset_print();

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
