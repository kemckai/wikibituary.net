// assets/js/signup-modal.js - Simple working version
console.log('Signup modal loaded!');

document.addEventListener('DOMContentLoaded', function() {
    console.log('Website loaded - signup modal ready!');
    
    // Make modal open when signup buttons are clicked
    document.addEventListener('click', function(e) {
        if (e.target.matches('[data-action="open-signup"]') || 
            e.target.closest('[data-action="open-signup"]')) {
            e.preventDefault();
            console.log('Signup button clicked!');
            openSignupModal();
        }
    });
    
    // Close modal when X is clicked
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('close-modal')) {
            closeSignupModal();
        }
    });
    
    // Handle form submission
    const signupForm = document.getElementById('signupForm');
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted!');
            handleSignup(this);
        });
    }
});

function openSignupModal() {
    const modal = document.getElementById('signupModal');
    if (modal) {
        modal.style.display = 'block';
        console.log('Modal opened!');
    } else {
        console.error('Modal not found!');
    }
}

function closeSignupModal() {
    const modal = document.getElementById('signupModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function handleSignup(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    console.log('Sending signup data:', data);
    
    // Show loading
    const submitBtn = form.querySelector('.submit-btn');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Creating Account...';
    }
    
    // Send to server
    fetch('api/signup.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        console.log('Server response:', result);
        
        if (result.success) {
            alert('Account created successfully!');
            if (result.redirect_url) {
                window.location.href = result.redirect_url;
            }
        } else {
            alert('Error: ' + JSON.stringify(result.errors));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error: ' + error.message);
    })
    .finally(() => {
        // Reset button
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Account';
        }
    });
}