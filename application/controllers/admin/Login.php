<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    private $otp_expiry = 600; // 10 minutes in seconds
    private $allowed_emails = [
        'milankundu2003@gmail.com',
        'milan.kundu.fit.ece22@teamfuture.in'
    ];
    private $password = 'Milan@2003'; // Static password

    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'email']);
        $this->load->helper(['url', 'form']);
    }

    // Login page
    public function index()
    {
        if ($this->session->userdata('user_email')) {
            redirect('admin/dashboard');
        }
        $this->load->view('admin/login_view');
    }

    // Check email & password
    public function check_credentials()
    {
        $email = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        // Validate static credentials
        if (in_array($email, $this->allowed_emails) && $password === $this->password) {

            // generate OTP
            $otp = rand(100000, 999999);
            $this->session->set_userdata([
                'temp_email' => $email,
                'otp_code'   => $otp,
                'otp_time'   => time()
            ]);

            // send email
            $this->email->from('kundumilankundu2003@gmail.com', 'Login Verification');
            $this->email->to($email);
            $this->email->subject('Your Verification Code');
            $this->email->message("
<html>
<head>
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f4; margin:0; padding:0; }
    .email-container { max-width:600px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.1); text-align:center; }
    .header { font-size:26px; font-weight:bold; color:#001f3f; margin-bottom:15px; }
    .subheader { font-size:16px; color:#333; margin-bottom:25px; }
    .otp-code { display:inline-block; font-size:32px; font-weight:bold; letter-spacing:8px; padding:10px 25px; border-radius:8px; background:#001f3f; color:#fff; margin-bottom:20px; }
    .footer { font-size:12px; color:#888; margin-top:25px; }
  </style>
</head>
<body>
  <div class='email-container'>
    <div class='header'>Login Verification</div>
    <div class='subheader'>Use the following OTP to login to your account. It is valid for 10 minutes only.</div>
    <div class='otp-code'>$otp</div>
    <div class='footer'>If you did not request this code, please ignore this email.</div>
  </div>
</body>
</html>
");

            if ($this->email->send()) {
                echo json_encode(['status' => true, 'message' => 'OTP sent to your email']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to send OTP. Please try again.']);
            }

        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid email or password']);
        }
    }

    // Verify OTP
    public function verify_otp()
    {
        $otp_input = $this->input->post('otp', true);
        $session_otp = $this->session->userdata('otp_code');
        $email = $this->session->userdata('temp_email');
        $otp_time = $this->session->userdata('otp_time');

        if (!$session_otp || !$email) {
            echo json_encode(['status' => false, 'message' => 'Session expired. Please login again.']);
            return;
        }

        if (time() - $otp_time > $this->otp_expiry) {
            $this->session->unset_userdata(['otp_code', 'temp_email', 'otp_time']);
            echo json_encode(['status' => false, 'message' => 'OTP expired. Please login again.']);
            return;
        }

        if ($otp_input == $session_otp) {
            $this->session->set_userdata('user_email', $email);

            // remove temp session
            $this->session->unset_userdata(['otp_code', 'temp_email', 'otp_time']);

            echo json_encode(['status' => true, 'message' => 'Login successful', 'redirect' => site_url('admin/dashboard')]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Invalid OTP']);
        }
    }

    // Logout
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
