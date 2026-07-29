/**
 * Wingenics Pharmaceuticals LLP - Main JavaScript
 * Handlers: Sticky navbar, Mobile Nav Menu, Product Modal, WhatsApp URL Generator
 */

document.addEventListener('DOMContentLoaded', () => {
  // --- Header Sticky & Scroll Styling ---
  const header = document.querySelector('.header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 20) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });

  // --- Mobile Navigation Toggle ---
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');
  const navLinks = document.querySelectorAll('.nav-link');

  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      navMenu.classList.toggle('active');
      const icon = navToggle.querySelector('i');
      if (icon) {
        if (navMenu.classList.contains('active')) {
          icon.className = 'fas fa-times';
        } else {
          icon.className = 'fas fa-bars';
        }
      }
    });

    // Close menu when link is clicked
    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        const icon = navToggle.querySelector('i');
        if (icon) {
          icon.className = 'fas fa-bars';
        }
      });
    });
  }

  // --- Active Link Highlight & ScrollSpy ---
  const sections = document.querySelectorAll('section[id]');
  if (sections.length > 0) {
    function updateActiveLink() {
      const scrollY = window.scrollY + 120;
      let currentSectionId = '';

      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.offsetHeight;
        if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
          currentSectionId = section.getAttribute('id');
        }
      });

      if (currentSectionId) {
        navLinks.forEach(link => {
          const href = link.getAttribute('href');
          if (href && (href === `#${currentSectionId}` || href.endsWith(`#${currentSectionId}`))) {
            navLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
          }
        });
      }
    }

    window.addEventListener('scroll', updateActiveLink);
    updateActiveLink();
  }

  // --- Modal Popup Handling ---
  const productModal = document.getElementById('productModal');
  const modalCloseBtn = document.getElementById('modalCloseBtn');

  // Open Modal function
  window.openProductModal = function (productData) {
    if (!productModal) return;

    document.getElementById('modalImg').src = productData.image || '';
    document.getElementById('modalImg').alt = productData.name || 'Medicine Product';
    document.getElementById('modalCompany').textContent = productData.company || 'Wingenics Pharmaceuticals LLP';
    document.getElementById('modalTitle').textContent = productData.name || '';
    document.getElementById('modalComposition').textContent = 'Composition: ' + (productData.composition || 'N/A');
    document.getElementById('modalDescription').textContent = productData.description || '';
    document.getElementById('modalUses').textContent = productData.uses || '';
    document.getElementById('modalBenefits').textContent = productData.benefits || '';
    document.getElementById('modalStorage').textContent = productData.storage || '';
    document.getElementById('modalPacking').textContent = productData.packing || '';
    document.getElementById('modalAvailability').textContent = productData.availability || 'In Stock';

    // Set WhatsApp Button inside modal
    const modalWaBtn = document.getElementById('modalWhatsAppBtn');
    if (modalWaBtn) {
      modalWaBtn.href = getWhatsAppUrl(productData.name);
    }

    productModal.classList.add('active');
    document.body.style.overflow = 'hidden'; // Lock background scrolling
  };

  // Close Modal
  function closeModal() {
    if (!productModal) return;
    productModal.classList.remove('active');
    document.body.style.overflow = ''; // Restore background scrolling
  }

  if (modalCloseBtn) {
    modalCloseBtn.addEventListener('click', closeModal);
  }

  if (productModal) {
    productModal.addEventListener('click', (e) => {
      if (e.target === productModal) {
        closeModal();
      }
    });
  }

  // Close modal on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && productModal && productModal.classList.contains('active')) {
      closeModal();
    }
  });

  // --- Dark Mode Theme Toggle ---
  const themeToggle = document.getElementById('themeToggle');
  const savedTheme = localStorage.getItem('wingenics_theme');

  if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.body.classList.add('dark-theme');
    updateThemeIcon(true);
  }

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const isDark = document.body.classList.toggle('dark-theme');
      localStorage.setItem('wingenics_theme', isDark ? 'dark' : 'light');
      updateThemeIcon(isDark);
    });
  }

  function updateThemeIcon(isDark) {
    if (!themeToggle) return;
    const icon = themeToggle.querySelector('i');
    if (icon) {
      icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
      themeToggle.setAttribute('title', isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode');
    }
  }

  // --- Accordion Dropdown Handler ---
  document.addEventListener('click', (e) => {
    const header = e.target.closest('.accordion-header');
    if (header) {
      const item = header.parentElement;
      const isActive = item.classList.contains('active');

      if (isActive) {
        item.classList.remove('active');
      } else {
        item.classList.add('active');
      }
    }
  });

  // --- WhatsApp Inquiry Link Generator ---
  window.getWhatsAppUrl = function (medicineName) {
    const phoneNumber = '917478500583';
    const message = `Hello Wingenics Pharmaceuticals LLP,\n\nI would like to know more about this medicine.\n\nMedicine Name: ${medicineName}\n\nPlease share price and availability.\n\nThank you.`;
    return `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
  };

  // --- Direct Brochure Download Handler ---
  document.addEventListener('click', (e) => {
    const brochureBtn = e.target.closest('[data-download-brochure]');
    if (brochureBtn) {
      const fileUrl = brochureBtn.getAttribute('href');
      const fileName = brochureBtn.getAttribute('download') || 'Wingenics_Product_Brochure.png';
      
      const link = document.createElement('a');
      link.href = fileUrl;
      link.download = fileName;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    }
  });
});

