<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->library('grocery_CRUD');
		$this->load->library('session');

		// Check if user is logged in
		if (!$this->session->userdata('user_email')) {
			redirect('admin/login');
		}
	}

	public function index()
	{
		$crud = new grocery_CRUD();

		$crud->set_table('settings');
		$crud->set_subject('Settings');

		// Fields
		$crud->fields('company_name', 'email', 'phone', 'address', 'logo','favicon','map','facebook','linkedin','instagram','twitter','company_slogan');

		$crud->columns('company_name', 'email', 'phone', 'address', 'logo','favicon');

		$crud->set_field_upload('logo', 'uploads/settings');
		$crud->set_field_upload('favicon', 'uploads/settings');


		// Only allow 1 row
		$count = $this->db->count_all('settings');
		if ($count >= 1) {
			$crud->unset_add();
		} else {
			$crud->unset_edit();
		}
		$crud->unset_delete();

		$output = $crud->render();
		$this->_example_output($output);
	}

	private function _example_output($output = null)
	{
		$this->load->view('admin/common/header',(array)$output);
        $this->load->view('admin/dashboard', (array)$output);
		$this->load->view('admin/common/footer',(array)$output);
	}
}
