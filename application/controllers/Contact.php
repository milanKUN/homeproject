<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->library('email');
		$this->load->helper('url');
	}

	// AJAX handler
	public function send_message()
	{
		// Only accept AJAX
		if (!$this->input->is_ajax_request()) {
			show_error('No direct script access allowed');
		}

		// Form validation
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('phone', 'Phone', 'required|trim|numeric');
		$this->form_validation->set_rules('subject', 'Subject', 'required|trim');
		$this->form_validation->set_rules('message', 'Message', 'required|trim');

		if ($this->form_validation->run() == FALSE) {
			// Validation failed
			$errors = validation_errors();
			echo json_encode(['status' => 0, 'msg' => $errors]);
			return;
		}

		// Save to database
		$data = [
			'name' => $this->input->post('name', true),
			'email' => $this->input->post('email', true),
			'phone' => $this->input->post('phone', true),
			'subject' => $this->input->post('subject', true),
			'message' => $this->input->post('message', true),
			'created_at' => date('Y-m-d H:i:s')
		];

		$this->db->insert('contact_messages', $data);

		// Send email
		// Send email
		$this->email->from($data['email'], $data['name']);
		$this->email->to('milankundu2003@gmail.com');
		$this->email->subject($data['subject']);

		// Use HTML template
		$html_message = '
<html>
<head>
    <title>New Contact Message</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { color: #333; }
        p { line-height: 1.5; color: #555; }
        .details { margin-top: 20px; }
        .details strong { display: inline-block; width: 100px; }
        .footer { margin-top: 30px; font-size: 12px; color: #999; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>New Contact Message</h2>
        <p>You have received a new message from your website contact form.</p>
        <div class="details">
            <p><strong>Name:</strong> ' . htmlspecialchars($data['name']) . '</p>
            <p><strong>Email:</strong> ' . htmlspecialchars($data['email']) . '</p>
            <p><strong>Phone:</strong> ' . htmlspecialchars($data['phone']) . '</p>
            <p><strong>Subject:</strong> ' . htmlspecialchars($data['subject']) . '</p>
            <p><strong>Message:</strong><br>' . nl2br(htmlspecialchars($data['message'])) . '</p>
        </div>
        <div class="footer">
            This message was sent from your website contact form.
        </div>
    </div>
</body>
</html>
';

		$this->email->set_mailtype('html'); // Important for HTML email
		$this->email->message($html_message);


		$sent = $this->email->send();

		echo json_encode(['status' => 1, 'msg' => 'Your message was sent successfully.']);
	}
}
