
/*document.addEventListener('DOMContentLoaded', function() {
  const slides = document.querySelectorAll('.slide');
  const prevBtn = document.querySelector('.slide-arrow.prev');
  const nextBtn = document.querySelector('.slide-arrow.next');
  let currentSlide = 0;
  let slideInterval;

  function showSlide(n) {
    // Hide all slides
    slides.forEach(slide => {
      slide.classList.remove('active');
      slide.style.opacity = 0;
    });
    
    // Update current slide index
    currentSlide = (n + slides.length) % slides.length;
    
    // Show new active slide with smooth transition
    slides[currentSlide].classList.add('active');
    slides[currentSlide].style.opacity = 1;
  }

  function startSlider() {
    slideInterval = setInterval(() => {
      showSlide(currentSlide + 1);
    }, 5000);
  }

  // Initialize first slide
  showSlide(0);
  startSlider();

  // Navigation events
  nextBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    showSlide(currentSlide + 1);
    startSlider();
  });

  prevBtn.addEventListener('click', () => {
    clearInterval(slideInterval);
    showSlide(currentSlide - 1);
    startSlider();
  });

  // Pause on hover
  const slider = document.querySelector('.hero-slider');
  slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
  slider.addEventListener('mouseleave', startSlider);
});

*/



// auth-navbar.js
function updateNavbarAuthState() {
  // Check if user is logged in
  const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
  const navRight = document.querySelector('.nav-right');
  const signUpBtn = document.querySelector('.signup-btn');
  const existingProfileIcon = document.querySelector('.profile-icon');

  // If already processed or no navRight found, exit
  if (existingProfileIcon || !navRight) return;

  if (isLoggedIn) {
      // Remove the Sign Up button if exists
      if (signUpBtn) signUpBtn.remove();
      
      // Create profile icon if not exists
      const profileIcon = document.createElement('a');
      profileIcon.href = 'profile.html';
      profileIcon.className = 'profile-icon';
      profileIcon.innerHTML = '<i class="fas fa-user-circle"></i>';
      
      // Add profile icon to navbar
      const langSwitch = navRight.querySelector('.lang-switch');
      if (langSwitch) {
          navRight.insertBefore(profileIcon, langSwitch.nextSibling);
      } else {
          navRight.appendChild(profileIcon);
      }
  }

  // Fix signup button navigation if exists
  if (signUpBtn && !isLoggedIn) {
      signUpBtn.onclick = function(e) {
          e.preventDefault();
          window.location.href = 'signup.html';
      };
  }
}

// Run on page load
document.addEventListener('DOMContentLoaded', updateNavbarAuthState);

// Optional: Also run when login state changes
window.addEventListener('storage', function(e) {
  if (e.key === 'isLoggedIn') {
      updateNavbarAuthState();
  }
});


class DestinationCard {
  constructor(data) {
      this.data = data;
  }

  render() {
      return `
      <div class="destination-card">
          <a href="${this.data.link}" class="destination-link">
              <img src="${this.data.image}" alt="${this.data.altText}" class="destination-image">
              <div class="destination-overlay">
                  <h3 class="destination-title">${this.data.title}</h3>
                  <p class="destination-description">${this.data.description}</p>
                  <span class="more-details">EXPLORE NOW</span>
              </div>
          </a>
      </div>
      `;
  }
}

function renderDestinationGrid(containerId, destinations) {
  const container = document.getElementById(containerId);
  if (!container) return;
  
  let html = '';
  destinations.forEach(dest => {
      const card = new DestinationCard(dest);
      html += card.render();
  });
  
  container.innerHTML = html;
}