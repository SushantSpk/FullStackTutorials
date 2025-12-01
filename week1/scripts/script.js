// Mobile Menu Toggle
const menuButton = document.getElementById('menu-button');
const navLinks = document.querySelector('.nav-links');

function toggleMenu() {
  navLinks.classList.toggle('open');
  const isExpanded = navLinks.classList.contains('open');
  menuButton.setAttribute('aria-expanded', isExpanded);
  menuButton.innerHTML = isExpanded ? '✕' : '☰';
}

menuButton.addEventListener('click', toggleMenu);

// Close menu when a link is clicked
navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    if (navLinks.classList.contains('open')) {
      toggleMenu();
    }
  });
});

// Contact Form Handling
const contactForm = document.getElementById('contact-form');
const messageDiv = document.getElementById('form-message');

if (contactForm && messageDiv) {
  contactForm.addEventListener('submit', function(event) {
    event.preventDefault();
    
    const nameInput = document.getElementById('name').value;
    const emailInput = document.getElementById('email').value;
    const messageInput = document.getElementById('message').value;
    
    if (nameInput === '' || emailInput === '' || messageInput === '') {
      messageDiv.textContent = 'Please fill out all required fields.';
      messageDiv.classList.add('show', 'error');
      messageDiv.classList.remove('success');
    } else {
      messageDiv.textContent = 'Thank you for your message! I will be in touch shortly.';
      messageDiv.classList.add('show', 'success');
      messageDiv.classList.remove('error');
      contactForm.reset();
    }
    
    setTimeout(() => {
      messageDiv.classList.remove('show');
    }, 5000);
  });
}