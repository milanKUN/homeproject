<?php
ob_start();
defined('BASEPATH') or exit('No direct script access allowed');
class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Generalmodel');
		$this->load->library('upload');
	}

	public function index()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		$data['banner'] = $this->Generalmodel->show_data_id('banner', 1, 'id', 'get', '');

		$data['service'] = $this->Generalmodel->show_data_id('service', 'Active', 'status', 'get', '');

		$data['news'] = $this->Generalmodel->show_data_id('blog', 'Active', 'status', 'get', '');

		$data['slider1'] = $this->Generalmodel->show_data_id('slider', 13, 'id', 'get', '');
		$data['slider2'] = $this->Generalmodel->show_data_id('slider', 14, 'id', 'get', '');
		$data['slider3'] = $this->Generalmodel->show_data_id('slider', 15, 'id', 'get', '');
		$data['slider4'] = $this->Generalmodel->show_data_id('slider', 16, 'id', 'get', '');
		$data['slider5'] = $this->Generalmodel->show_data_id('slider', 17, 'id', 'get', '');
		$data['slider6'] = $this->Generalmodel->show_data_id('slider', 18, 'id', 'get', '');
		$data['slider7'] = $this->Generalmodel->show_data_id('slider', 19, 'id', 'get', '');
		$data['slider8'] = $this->Generalmodel->show_data_id('slider', 20, 'id', 'get', '');
		$data['slider9'] = $this->Generalmodel->show_data_id('slider', 21, 'id', 'get', '');
		$data['slider10'] = $this->Generalmodel->show_data_id('slider', 22, 'id', 'get', '');
		$data['slider11'] = $this->Generalmodel->show_data_id('slider', 23, 'id', 'get', '');








		$data['images'] = $this->Generalmodel->get_latest_images(20);




		$data['cms2'] = $this->Generalmodel->show_data_id('cms', 2, 'id', 'get', '');
		$data['cms1'] = $this->Generalmodel->show_data_id('cms', 1, 'id', 'get', '');


		$data['title'] = "Home";



		$this->load->view('common/header', $data);
		$this->load->view('home');
		$this->load->view('common/footer');
	}


	public function about()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');
		$data['cms1'] = $this->Generalmodel->show_data_id('cms', 1, 'id', 'get', '');

		$data['review'] = $this->Generalmodel->show_data_id('client_review', 'Active', 'status', 'get', '');

		$data['our_team'] = $this->Generalmodel->show_data_id('our_team', 'Active', 'status', 'get', '');



		$data['title'] = "About Us";


		$this->load->view('common/header', $data);
		$this->load->view('about_us');
		$this->load->view('common/footer');
	}




	public function service()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');
		// $last_segment = $this->uri->segment($this->uri->total_segments());

		$data['service'] = $this->Generalmodel->show_data_id('service', 'Active', 'status', 'get', '');


		// $course_category = $this->Generalmodel->show_data_id('course_category', $last_segment, 'course_slug', 'get', '');
		// $category_id = $course_category[0]->id;

		// $data['course_name'] = $course_category[0]->course_name;

		// Load first 6 courses only
		// $this->db->limit(6, 0);
		// $data['course_vedeo'] = $this->db->get_where('course_vedeo', ['category_name' => $category_id])->result();
		$data['title'] = "Services";

		$this->load->view('common/header', $data);
		$this->load->view('service');
		$this->load->view('common/footer');
	}




	public function service_details()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');



		$last_segment = $this->uri->segment($this->uri->total_segments());

		$data['service_details'] = $this->Generalmodel->show_data_id('service', $last_segment, 'service_slug', 'get', '');

		$serviec_id = $data['service_details'][0]->id;

		$data['images'] = $this->Generalmodel->get_last_images_by_service($serviec_id, 10);






		$data['title'] = $last_segment;

		$this->load->view('common/header', $data);
		$this->load->view('service_details');
		$this->load->view('common/footer');
	}


	public function gallery($last_id = 0)
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		$data['cms2'] = $this->Generalmodel->show_data_id('cms', 2, 'id', 'get', '');


		// Load 10 images at a time
		$limit = 10;

		$this->db->order_by('id', 'DESC');
		if ($last_id) {
			$this->db->where('id <', $last_id); // older images
		}
		$this->db->limit($limit);
		$query = $this->db->get('gallery');
		$data['images'] = $query->result();

		// Pass last image ID to view
		$data['last_id'] = !empty($data['images']) ? end($data['images'])->id : 0;

		$data['title'] = "Gallery";

		$this->load->view('common/header', $data);
		$this->load->view('gallery', $data);
		$this->load->view('common/footer');
	}




	public function contuct_us()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		$data['title'] = "Contuct Us";


		$this->load->view('common/header', $data);
		$this->load->view('contuct_us');
		$this->load->view('common/footer');
	}

	public function vedeo()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');


		$this->load->view('common/header', $data);
		$this->load->view('vedeo');
		$this->load->view('common/footer');
	}

	public function blog()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		// Load first 4 blogs initially
		$data['blogs'] = $this->Generalmodel->get_blog_posts([], 0, 4);

		$data['title'] = "Our Blog";

		$this->load->view('common/header', $data);
		$this->load->view('blog', $data);
		$this->load->view('common/footer');
	}

	// AJAX function to load more blogs
	public function load_more_blogs()
	{
		if (!$this->input->is_ajax_request()) {
			show_error('No direct script access allowed');
		}

		$last_id = $this->input->post('last_id');
		$limit = 4; // number of blogs per load

		$blogs = $this->Generalmodel->get_blog_posts([], $last_id, $limit);

		echo json_encode($blogs);
	}


	public function blog_details()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		$last_segment = $this->uri->segment($this->uri->total_segments());

		// Get blog details
		$data['blog_details'] = $this->Generalmodel->show_data_id('blog', $last_segment, 'blog_slug', 'get', '');

		
		$data['blog'] = $this->Generalmodel->show_data_id('blog', 'Active', 'status', 'get', '');

		$data['title'] = $data['blog_details'][0]->blog_title;


		$this->load->view('common/header', $data);
		$this->load->view('blog_details');
		$this->load->view('common/footer');
	}



	public function test()
	{
		$data['settings'] = $this->Generalmodel->show_data_id('settings', 1, 'id', 'get', '');

		$data['page'] = $this->Generalmodel->show_data_id('page', 3, 'id', 'get', '');

		$data['title'] = "Payment Method";


		$this->load->view('common/header', $data);
		$this->load->view('test');
		$this->load->view('common/footer');
	}
}
