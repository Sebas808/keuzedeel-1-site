// Wait for DOM to load
document.addEventListener('DOMContentLoaded', () => {
  const sections = document.querySelectorAll('section');
  const navDots = document.querySelectorAll('.nav-dot');
  const body = document.body;

  // Intersection Observer for revealing elements on scroll and updating nav dots/backgrounds
  const observerOptions = {
    root: null, // viewport
    rootMargin: '0px',
    threshold: 0.4 // trigger when 40% of the section is visible
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const sectionId = entry.target.getAttribute('id');
        
        // Add reveal class for animations
        entry.target.classList.add('revealed');

        // Update active navigation dot
        updateActiveDot(sectionId);

        // Update body class for ambient blob color transitions
        updateBodyBackground(sectionId);
      }
    });
  }, observerOptions);

  // Observe all sections
  sections.forEach(section => {
    observer.observe(section);
  });

  // Function to update the active navigation dot
  function updateActiveDot(id) {
    navDots.forEach(dot => {
      const target = dot.getAttribute('data-target');
      dot.classList.remove('active', 'active-purple');
      
      if (target === id) {
        // Customize dot color based on section theme
        if (id === 'biography' || id === 'socials') {
          dot.classList.add('active-purple');
        } else {
          dot.classList.add('active');
        }
      }
    });
  }

  // Function to update the background color scheme
  function updateBodyBackground(id) {
    // Remove any existing active section classes
    const classesToRemove = Array.from(body.classList).filter(c => c.startsWith('active-'));
    classesToRemove.forEach(c => body.classList.remove(c));
    
    // Add current active section class
    body.classList.add(`active-${id}`);
  }

  // Click handlers for navigation dots
  navDots.forEach(dot => {
    dot.addEventListener('click', () => {
      const targetId = dot.getAttribute('data-target');
      scrollToSection(targetId);
    });
  });
});

// Smooth scroll to a specific section by ID
function scrollToSection(id) {
  const targetElement = document.getElementById(id);
  if (targetElement) {
    targetElement.scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });
  }
}
