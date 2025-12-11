// Section Navigation - Show/Hide Sections
function showSection(sectionId) {
    // Hide ALL sections first
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.classList.remove('active');
        section.style.display = 'none'; // Force hide
    });
    
    // Show only the target section
    const targetSection = document.querySelector(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
        targetSection.style.display = 'block'; // Force show
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Show home section by default
    showSection('#home');
    
    // Get navigation links
    const navLinks = document.querySelectorAll('.nav-menu a');
    
    // Setup click handlers
    navLinks.forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const href = link.getAttribute('href');
            showSection(href);
            
            // Close mobile menu
            const navMenu = document.querySelector('.nav-menu');
            if (navMenu) {
                navMenu.classList.remove('active');
            }
        });
    });
});

// Typing Effect
document.addEventListener('DOMContentLoaded', function() {
    const typingText = document.getElementById('typing');
    const textsToType = [
        "Hello! I'm Jecel Escabusa,",
        "A 4th year BSIS (Bachelor of Science in Information Systems) student with a passion for technology and innovation."
    ];
    let currentTextIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    let typingSpeed = 100;
    let deleteSpeed = 50;
    let pauseBetweenTexts = 2000;

    if (typingText) {
        function typeText() {
            const currentText = textsToType[currentTextIndex];
            
            if (isDeleting) {
                typingText.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = deleteSpeed;
            } else {
                typingText.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && charIndex === currentText.length) {
                typingSpeed = pauseBetweenTexts;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                currentTextIndex = (currentTextIndex + 1) % textsToType.length;
                typingSpeed = 500;
            }
            
            setTimeout(typeText, typingSpeed);
        }
        
        setTimeout(typeText, 500);
    }
});

// Copy Image Address Functionality
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.copy-image-btn').forEach(button => {
        button.addEventListener('click', (e) => {
            e.stopPropagation();
            const imageUrl = button.getAttribute('data-image');
            
            navigator.clipboard.writeText(imageUrl).then(() => {
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.style.background = '#10b981';
                button.style.color = 'white';
                
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.style.background = '';
                    button.style.color = '';
                }, 2000);
            }).catch(err => {
                console.error('Failed to copy:', err);
                alert('Failed to copy image address. Image URL: ' + imageUrl);
            });
        });
    });
});

// Mobile Navigation Toggle
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            if (navMenu) {
                navMenu.classList.toggle('active');
            }
        });
    }
});
