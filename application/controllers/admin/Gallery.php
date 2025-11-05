<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Gallery extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->database();
		$this->load->helper(['form', 'url', 'file']);

		if (!$this->session->userdata('user_email')) {
			redirect('admin/login');
		}
	}

	public function index()
	{
		// Fetch all active services for dropdown
		$data['services'] = $this->db
			->where('status', 'Active')
			->order_by('service_title', 'ASC')
			->get('service')
			->result();

		// Get selected service id from URL (GET)
		$service_id = $this->input->get('id');

		// If service selected, fetch related gallery images
		if ($service_id) {
			$this->db->where('service_id', $service_id);
		}

		// Fetch last 20 images (latest first)
		$data['images'] = $this->db
			->order_by('id', 'DESC')
			->limit(20)
			->get('gallery')
			->result();

		// Load view files
		$this->load->view('admin/common/header');
		$this->load->view('admin/gallery_form', $data);
		$this->load->view('admin/common/footer');
	}

	public function upload_images()
	{
		$service_id = $this->input->post('service_id');
		$count = count($_FILES['images']['name']);

		for ($i = 0; $i < $count; $i++) {
			if (!empty($_FILES['images']['name'][$i])) {

				$_FILES['file']['name'] = $_FILES['images']['name'][$i];
				$_FILES['file']['type'] = $_FILES['images']['type'][$i];
				$_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name'][$i];
				$_FILES['file']['error'] = $_FILES['images']['error'][$i];
				$_FILES['file']['size'] = $_FILES['images']['size'][$i];

				$config['upload_path'] = './uploads/gallery/';
				$config['allowed_types'] = 'jpg|jpeg|png|gif';
				$config['file_name'] = time() . '_' . $_FILES['file']['name'];

				$this->load->library('upload', $config);

				if ($this->upload->do_upload('file')) {
					$uploadData = $this->upload->data();
					$filename = $uploadData['file_name'];

					$data = [
						'image' => $filename,
						'service_id' => $service_id,
						'created_at' => date('Y-m-d H:i:s')
					];

					$this->db->insert('gallery', $data);
				}
			}
		}

		$this->session->set_flashdata('success', 'Images uploaded successfully!');
		redirect('admin/gallery?service_id=' . $service_id);
	}

	public function delete_image($id)
	{
		$query = $this->db->get_where('gallery', ['id' => $id]);
		$image = $query->row();

		if ($image) {
			$file_path = './uploads/gallery/' . $image->image;
			if (file_exists($file_path)) unlink($file_path);
			$this->db->delete('gallery', ['id' => $id]);
			echo json_encode(['status' => true, 'message' => 'Image deleted successfully']);
		} else {
			echo json_encode(['status' => false, 'message' => 'Image not found']);
		}
	}
}
