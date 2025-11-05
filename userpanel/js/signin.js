 const toggle = document.getElementById('toggleForm');
    const title = document.getElementById('formTitle');
    const submitBtn = document.getElementById('submitBtn');
    const signupExtra = document.getElementById('signupExtra');
    const formOptions = document.querySelector('.form-options');
    const authForm = document.getElementById('authForm');
    const agreeTerms = document.getElementById('agreeTerms');

    let isSignIn = true;

    toggle.addEventListener('click', () => {
      isSignIn = !isSignIn;

      if (isSignIn) {
        title.textContent = 'Sign In';
        submitBtn.textContent = 'Continue';
        toggle.textContent = 'Create your eProperty Guru account';
        signupExtra.classList.remove('active');
        formOptions.style.display = 'flex';
        if (agreeTerms) agreeTerms.checked = false;
        hideAllErrors();
      } else {
        title.textContent = 'Create Account';
        submitBtn.textContent = 'Register';
        toggle.textContent = 'Already have an account? Sign In';
        signupExtra.classList.add('active');
        formOptions.style.display = 'none';
      }

      document.querySelector('.login-container').style.animation = 'fadeIn 0.6s ease';
    });

    // Hide all error messages
    function hideAllErrors() {
      const errors = document.querySelectorAll('.error-msg');
      errors.forEach(err => err.style.display = 'none');
    }

    // Validation on submit
    authForm.addEventListener('submit', (e) => {
      hideAllErrors();
      let valid = true;

      if (!document.getElementById('email').value.trim()) {
        document.getElementById('emailError').style.display = 'block';
        valid = false;
      }

      if (!document.getElementById('password').value.trim()) {
        document.getElementById('passwordError').style.display = 'block';
        valid = false;
      }

      if (!isSignIn) {
        if (!document.getElementById('fullname').value.trim()) {
          document.getElementById('fullnameError').style.display = 'block';
          valid = false;
        }

        if (!document.getElementById('phone').value.trim()) {
          document.getElementById('phoneError').style.display = 'block';
          valid = false;
        }

        if (!document.getElementById('confirmPassword').value.trim()) {
          document.getElementById('confirmPasswordError').style.display = 'block';
          valid = false;
        }

        if (!document.getElementById('accountType').value) {
          document.getElementById('accountTypeError').style.display = 'block';
          valid = false;
        }

        if (!agreeTerms.checked) {
          alert("Please agree to the Terms and Privacy Policy to continue.");
          valid = false;
        }
      }

      if (!valid) e.preventDefault();    
    });

    