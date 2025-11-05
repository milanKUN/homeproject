<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DND Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* 🌈 Background Animation */
body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #1a1a40, #003366, #007bff);
    background-size: 400% 400%;
    animation: gradientShift 8s ease infinite;
    font-family: 'Poppins', sans-serif;
}

/* ✨ Glassmorphism Card */
.card {
    width: 90%;
    max-width: 400px;
    padding: 35px 30px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    color: #fff;
    text-align: center;
    transition: all 0.3s ease-in-out;
    border: 1px solid rgba(255,255,255,0.2);
}

.card:hover {
    transform: scale(1.02);
}

/* 🧠 Title */
h4 {
    font-weight: 700;
    margin-bottom: 25px;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

/* 🔤 Inputs */
.input-group {
    margin-bottom: 18px;
}
.input-group-text {
    background-color: rgba(255,255,255,0.2);
    color: #fff;
    border: none;
    backdrop-filter: blur(5px);
}
.form-control {
    border: none;
    outline: none;
    background-color: rgba(255,255,255,0.15);
    color: #fff;
    font-size: 16px;
}
.form-control::placeholder {
    color: rgba(255,255,255,0.7);
}

/* 🎯 Buttons */
.btn-primary, .btn-success {
    border: none;
    padding: 12px;
    font-weight: 600;
    border-radius: 30px;
    transition: all 0.3s ease-in-out;
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn-primary::before, .btn-success::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 50%;
    width: 0;
    height: 0;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.4s ease, height 0.4s ease;
    z-index: -1;
}

.btn-primary:hover::before, .btn-success:hover::before {
    width: 300%;
    height: 300%;
}

.btn-primary:hover, .btn-success:hover {
    transform: translateY(-2px);
}

/* 🔄 Spinner */
.spinner-border {
    width: 1rem;
    height: 1rem;
    border-width: 0.15em;
    margin-right: 5px;
}

/* ⚠ Message */
#msg {
    min-height: 25px;
    font-weight: 500;
    margin-top: 10px;
    font-size: 15px;
}

/* 🌊 Floating Animation */
@keyframes gradientShift {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* 🌐 Responsive */
@media (max-width: 576px) {
    .card {
        padding: 25px 20px;
        border-radius: 15px;
    }
    h4 {
        font-size: 22px;
    }
    .btn-primary, .btn-success {
        font-size: 15px;
        padding: 10px;
    }
}
</style>
</head>
<body>

<!-- 💫 Login Card -->
<div class="card shadow-lg">
    <h4><i class="fa-solid fa-shield-halved me-2"></i> DND Secure Login</h4>

    <!-- Step 1 -->
    <div id="step1">
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" id="email" class="form-control" placeholder="Email Address">
        </div>
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" id="password" class="form-control" placeholder="Password">
        </div>
        <button id="loginBtn" class="btn btn-primary w-100">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
        </button>
    </div>

    <!-- Step 2 -->
    <div id="step2" style="display:none;">
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
            <input type="text" id="otp" class="form-control" placeholder="Enter OTP Code">
        </div>
        <button id="verifyBtn" class="btn btn-success w-100">
            <i class="fa-solid fa-check me-1"></i> Verify OTP
        </button>
    </div>

    <div id="msg" class="text-center text-warning mt-3"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#loginBtn').click(function(){
        let btn = $(this);
        btn.prop('disabled', true);
        let originalText = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm" role="status"></span> Sending OTP...');

        $.post('<?=site_url('admin/login/check_credentials')?>', {
            email: $('#email').val(),
            password: $('#password').val()
        }, function(res){
            btn.prop('disabled', false);
            btn.html(originalText);
            let data = JSON.parse(res);
            $('#msg').text(data.message)
                     .removeClass('text-success text-danger')
                     .addClass(data.status ? 'text-success' : 'text-danger');

            if(data.status){
                $('#step1').fadeOut(400, function(){
                    $('#step2').fadeIn(400);
                });
            }
        });
    });

    $('#verifyBtn').click(function(){
        let btn = $(this);
        btn.prop('disabled', true);
        let originalText = btn.html();
        btn.html('<span class="spinner-border spinner-border-sm" role="status"></span> Verifying...');

        $.post('<?=site_url('admin/login/verify_otp')?>', {
            otp: $('#otp').val()
        }, function(res){
            btn.prop('disabled', false);
            btn.html(originalText);
            let data = JSON.parse(res);
            $('#msg').text(data.message)
                     .removeClass('text-success text-danger')
                     .addClass(data.status ? 'text-success' : 'text-danger');

            if(data.status){
                window.location.href = data.redirect;
            }
        });
    });
});
</script>
</body>
</html>
