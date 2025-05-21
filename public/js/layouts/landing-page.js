document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Add shadow and background opacity when scrolling down
        if (scrollTop > 50) {
            navbar.classList.add('bg-opacity-95', 'shadow-lg');
            navbar.classList.remove('bg-opacity-100');
        } else {
            navbar.classList.remove('bg-opacity-95', 'shadow-lg');
            navbar.classList.add('bg-opacity-100');
        }
        
        // Hide navbar when scrolling down, show when scrolling up
        if (scrollTop > lastScrollTop && scrollTop > 300) {
            navbar.style.top = '-80px'; // Hide navbar
        } else {
            navbar.style.top = '0'; // Show navbar
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                // Close mobile menu if open
                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                }
                
                // Smooth scroll to target
                window.scrollTo({
                    top: targetElement.offsetTop - 70, // Account for fixed navbar
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Testimonial slider functionality
    const testimonialSlider = document.getElementById('testimonial-slider');
    const testimonialDots = document.querySelectorAll('.testimonial-dot');
    let currentSlide = 0;
    
    if (testimonialSlider && testimonialDots.length > 0) {
        // Function to change slide
        function goToSlide(slideIndex) {
            if (window.innerWidth >= 1024) { // lg breakpoint
                // On large screens show 3 slides
                testimonialSlider.style.transform = `translateX(-${slideIndex * 33.333}%)`;
            } else if (window.innerWidth >= 768) { // md breakpoint
                // On medium screens show 2 slides
                testimonialSlider.style.transform = `translateX(-${slideIndex * 50}%)`;
            } else {
                // On small screens show 1 slide
                testimonialSlider.style.transform = `translateX(-${slideIndex * 100}%)`;
            }
            
            // Update active dot
            testimonialDots.forEach((dot, index) => {
                if (index === slideIndex) {
                    dot.classList.add('bg-amber-400');
                    dot.classList.remove('bg-gray-300');
                } else {
                    dot.classList.add('bg-gray-300');
                    dot.classList.remove('bg-amber-400');
                }
            });
            
            currentSlide = slideIndex;
        }
        
        // Click event for dots
        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                goToSlide(index);
            });
        });
        
        // Auto slide every 5 seconds
        setInterval(() => {
            let nextSlide = (currentSlide + 1) % testimonialDots.length;
            goToSlide(nextSlide);
        }, 5000);
        
        // Adjust on window resize
        window.addEventListener('resize', () => {
            goToSlide(currentSlide);
        });
    }
    
    // Animate on scroll - basic implementation
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    
    function checkInView() {
        animatedElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('active');
            }
        });
    }
    
    // Initial check and scroll event
    if (animatedElements.length > 0) {
        window.addEventListener('scroll', checkInView);
        checkInView();
    }
});
