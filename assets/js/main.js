// BlockNova Main JavaScript
// Smooth scrolling and interactive elements

document.addEventListener('DOMContentLoaded', function() {
  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // Add animation to cards on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.animation = 'fadeIn 0.6s ease-out forwards';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  document.querySelectorAll('.card').forEach(card => {
    card.style.opacity = '0';
    observer.observe(card);
  });

  // Add CSS animation for fade-in
  if (!document.querySelector('style[data-animation]')) {
    const style = document.createElement('style');
    style.setAttribute('data-animation', 'true');
    style.textContent = `
      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Form handling (if using formspree or similar)
  const form = document.querySelector('form');
  if (form) {
    form.addEventListener('submit', function(e) {
      // Allow default submission for formspree
      // Add custom validation if needed
      const email = form.querySelector('input[name="email"]');
      const project = form.querySelector('input[name="project"]');
      const message = form.querySelector('textarea[name="message"]');

      if (!email.value || !project.value || !message.value) {
        e.preventDefault();
        alert('Please fill in all required fields.');
      }
    });
  }

  // Mobile menu toggle (if you add a mobile menu button)
  const menuButton = document.querySelector('[data-menu-button]');
  const nav = document.querySelector('nav');
  
  if (menuButton) {
    menuButton.addEventListener('click', function() {
      nav.classList.toggle('open');
    });
  }

  // Close nav when clicking a link (mobile)
  document.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', function() {
      if (nav.classList.contains('open')) {
        nav.classList.remove('open');
      }
    });
  });

  // Add hover effects to stat cards
  document.querySelectorAll('.stat').forEach(stat => {
    stat.addEventListener('mouseenter', function() {
      this.style.borderColor = 'rgba(122, 77, 255, 0.5)';
      this.style.backgroundColor = 'rgba(13, 19, 48, 0.8)';
    });
    stat.addEventListener('mouseleave', function() {
      this.style.borderColor = 'rgba(121, 135, 166, 0.17)';
      this.style.backgroundColor = '#0d1330';
    });
  });

  // Simple analytics: track page views (optional)
  trackPageView();
});

// Track page views (optional analytics integration)
function trackPageView() {
  // You can integrate with Google Analytics, Mixpanel, or similar
  // Example:
  // gtag('event', 'page_view', {
  //   'page_path': window.location.pathname
  // });
}

// Utility function to get URL parameters
function getUrlParameter(name) {
  name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
  var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
  var results = regex.exec(location.search);
  return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// Handle focus on form for CTA clicks
function focusFormField(fieldName) {
  const field = document.querySelector(`input[name="${fieldName}"], textarea[name="${fieldName}"]`);
  if (field) {
    field.focus();
    field.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
}

// Add to window for external use
window.focusFormField = focusFormField;
