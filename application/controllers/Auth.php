<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Student_model');
		$this->load->library('session');
		$this->load->library('email'); // CI3 email library
	}

	// Send OTP
	public function send_otp()
	{
		$email = $this->input->post('email');
		$otp = rand(1000, 9999);

		// Save OTP in session
		$this->session->set_userdata('email_otp', $otp);
		$this->session->set_userdata('email_address', $email);

		// Configure email
		$this->email->from('kundumilankundu2003@gmail.com', 'Robozonix');
		$this->email->to($email);
		$this->email->subject('Robozonix - Email Verification Code');

		// HTML template
		$message = '
        <html>
        <head>
            <style>
                .mail-box {
                    font-family: Arial, sans-serif;
                    background: #f9f9f9;
                    padding: 20px;
                    border-radius: 8px;
                    max-width: 500px;
                    margin: auto;
                    border: 1px solid #ddd;
                }
                .header {
                    text-align: center;
                    background: #0d6efd;
                    padding: 10px;
                    border-radius: 8px 8px 0 0;
                    color: #fff;
                }
                .otp {
                    font-size: 28px;
                    color: #0d6efd;
                    font-weight: bold;
                    margin: 20px 0;
                    text-align: center;
                }
                .footer {
                    font-size: 12px;
                    color: #777;
                    text-align: center;
                    margin-top: 20px;
                }
            </style>
        </head>
        <body>
            <div class="mail-box">
                <div class="header">
                    <h2>Robozonix</h2>
                </div>
                <p>Hello,</p>
                <p>We received a request to verify your email for Robozonix.</p>
                <p class="otp">' . $otp . '</p>
                <p>Please enter this code in the verification form. This code is valid for 10 minutes.</p>
                <p>If you didn’t request this, please ignore this email.</p>
                <div class="footer">
                    &copy; ' . date("Y") . ' Robozonix. All Rights Reserved.
                </div>
            </div>
        </body>
        </html>
        ';

		$this->email->set_mailtype("html");
		$this->email->message($message);

		if ($this->email->send()) {
			echo "OTP sent to your email";
		} else {
			echo "Failed to send OTP";
		}
	}

	// Register Student
	// Register Student
	public function register()
	{
		$name = $this->input->post('name');
		$phone = $this->input->post('phone');
		$email = $this->input->post('email');
		$otp = $this->input->post('otp');
		$password = $this->input->post('password');

		// Check if email already registered
		$existing = $this->Student_model->get_student_by_email($email);
		if ($existing) {
			echo "You have already registered with this email.";
			return;
		}

		// Check OTP
		if ($otp != $this->session->userdata('email_otp') || $email != $this->session->userdata('email_address')) {
			echo "Invalid OTP";
			return;
		}

		// Get last student ID
		$last_id = $this->Student_model->get_last_id();
		$next_id = $last_id + 1;

		// Generate unique user ID
		$prefix = "ROBO";
		$name_part = strtolower(substr($name, 0, 2)); // first 2 letters of name
		$date_part = date("Ymd");
		$random_part = rand(10, 99);
		$user_id = $prefix . $name_part . $date_part . $next_id . $random_part;

		// Initial wallet balance
		$initial_wallet = 1000; // 1000 Robo Coins

		// Save student
		$data = [
			'user_id' => $user_id,
			'name' => $name,
			'phone' => $phone,
			'email' => $email,
			'password' => password_hash($password, PASSWORD_BCRYPT),
			'wallet' => $initial_wallet, // Save initial balance
			'created_at' => date('Y-m-d H:i:s')
		];

		$this->Student_model->insert_student($data);

		// Log wallet transaction
		$transaction = [
			'user_id' => $user_id,
			'amount' => $initial_wallet,
			'type' => 'credit',
			'description' => 'Signup Bonus',
			'created_at' => date('Y-m-d H:i:s')
		];
		$this->Student_model->insert_transaction($transaction);

		// Clear OTP after success
		$this->session->unset_userdata('email_otp');
		$this->session->unset_userdata('email_address');

		echo "Registration successful. Your User ID is: " . $user_id . " and Wallet Balance: " . $initial_wallet . " Robo Coins.";
	}


	public function login()
	{
		$email = $this->input->post('email');
		$password = $this->input->post('password');

		$user = $this->Student_model->get_by_email($email);

		// Force JSON header
		header('Content-Type: application/json');

		if (!$user) {
			echo json_encode(["status" => "error", "message" => "Email not found"]);
			return;
		}

		if (password_verify($password, $user->password)) {
			// Save session
			$this->session->set_userdata([
				'user_id' => $user->user_id,
				'user_email' => $user->email,
				'user_name' => $user->name
			]);

			echo json_encode(["status" => "success", "message" => "Login successful"]);
		} else {
			echo json_encode(["status" => "error", "message" => "Invalid password"]);
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}
}
