// Mobile Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('navMenu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Enable submit button when form fields are filled
    const form = document.getElementById('estimateForm');
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    const submitBtn = form.querySelector('.submit-btn');
    
    if (form && inputs.length > 0 && submitBtn) {
        function checkForm() {
            let isFilled = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isFilled = false;
                }
            });
            submitBtn.disabled = !isFilled;
        }
        
        inputs.forEach(input => {
            input.addEventListener('input', checkForm);
        });
        
        // Initial check
        checkForm();
    }
    
    // Portfolio modal functionality
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalDesc = document.getElementById('modalDesc');
    const modalFullDesc = document.getElementById('modalFullDesc');
    const closeModal = document.querySelector('.close-modal');
    
    if (portfolioItems.length > 0 && modal && modalImg && modalTitle && modalDesc && modalFullDesc && closeModal) {
        portfolioItems.forEach(item => {
            item.addEventListener('click', function() {
                const img = this.querySelector('img');
                const title = this.querySelector('h3').textContent;
                const desc = this.querySelector('p').textContent;
                const fullDesc = this.getAttribute('data-full-desc');
                
                modalImg.src = img.src;
                modalImg.alt = img.alt;
                modalTitle.textContent = title;
                modalDesc.textContent = desc;
                modalFullDesc.textContent = fullDesc;
                
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            });
        });
        
        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });
        
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    }
    
    // Form submission handler
    const contactForm = document.getElementById('estimateForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Check honeypot field
            const honeypot = document.getElementById('website');
            if (honeypot.value) {
                console.log('Spam detected');
                return;
            }
            
            // Get form data
            const formData = new FormData(contactForm);
            const data = Object.fromEntries(formData);
            
            // Here you would normally send the data to your server
            // For now, we'll just show an alert
            alert('Thank you for your request. We will contact you soon!');
            
            // Reset the form
            contactForm.reset();
            submitBtn.disabled = true;
        });
    }
    
    // Set current year in footer
    const yearSpan = document.querySelector('footer .footer-bottom p');
    if (yearSpan) {
        const currentYear = new Date().getFullYear();
        yearSpan.innerHTML = `&copy; ${currentYear} ${yearSpan.textContent.substring(6)}`;
    }
    
    // Handle email link (replacing the JavaScript required placeholder)
    const contactEmail = document.getElementById('contactEmail');
    if (contactEmail) {
        contactEmail.textContent = 'contact@qualitycustomdisplays.com';
        contactEmail.href = 'mailto:contact@qualitycustomdisplays.com';
    }
});