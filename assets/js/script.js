// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // Load dynamic content based on page
    const page = document.body.dataset.page || '';
    
    switch(page) {
        case 'index':
            loadAnnouncements();
            loadUpcomingEvents();
            break;
        case 'announcements':
            loadAnnouncements();
            initCRUD();
            break;
        case 'events':
            loadAllEvents();
            initEventCRUD();
            break;
        case 'leaders':
            loadLeaders();
            break;
        case 'gallery':
            loadGallery();
            initGallerySlider();
            break;
        case 'contact':
            initContactForm();
            initRegistrationForm();
            break;
        case 'services':
            loadServices();
            break;
        default:
            // Load announcements if present on any page
            if (document.getElementById('announcements-container')) {
                loadAnnouncements();
            }
            break;
    }
    
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
});

// =============================================
// API Base URL
// =============================================
const API_URL = 'http://localhost/eastcso-portal/php/';

// =============================================
// ANNOUNCEMENTS FUNCTIONS
// =============================================
function loadAnnouncements() {
    const container = document.getElementById('announcements-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading announcements...</div>';
    
    fetch(`${API_URL}fetch.php?action=announcements`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No announcements available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                const priorityClass = item.priority.toLowerCase();
                const date = new Date(item.created_at).toLocaleDateString();
                html += `
                    <div class="announcement-card priority-${priorityClass}">
                        <div class="announcement-header">
                            <h3>${escapeHtml(item.title)}</h3>
                            <span class="priority-badge ${priorityClass}">${item.priority}</span>
                        </div>
                        <p>${escapeHtml(item.content)}</p>
                        <div class="announcement-footer">
                            <span class="announcement-date">${date}</span>
                            ${item.expiry_date ? `<span class="expiry-date">Expires: ${new Date(item.expiry_date).toLocaleDateString()}</span>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading announcements: ${error.message}</div>`;
        });
}

// =============================================
// EVENTS FUNCTIONS
// =============================================
function loadUpcomingEvents() {
    const container = document.getElementById('upcoming-events');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading events...</div>';
    
    fetch(`${API_URL}fetch.php?action=events&type=upcoming`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No upcoming events.</div>';
                return;
            }
            
            let html = '';
            data.slice(0, 3).forEach(item => {
                const eventDate = new Date(item.event_date).toLocaleDateString('en-US', {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
                html += `
                    <div class="event-card">
                        <div class="event-date-badge">
                            <span class="event-day">${new Date(item.event_date).getDate()}</span>
                            <span class="event-month">${new Date(item.event_date).toLocaleString('default', { month: 'short' })}</span>
                        </div>
                        <div class="event-info">
                            <h4>${escapeHtml(item.event_title)}</h4>
                            <p><i class="fas fa-map-marker-alt"></i> ${escapeHtml(item.location)}</p>
                            ${item.event_time ? `<p><i class="fas fa-clock"></i> ${item.event_time}</p>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading events: ${error.message}</div>`;
        });
}

function loadAllEvents() {
    const container = document.getElementById('all-events');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading events...</div>';
    
    fetch(`${API_URL}fetch.php?action=events&type=all`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No events available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                const eventDate = new Date(item.event_date).toLocaleDateString('en-US', {
                    weekday: 'long',
                    month: 'long',
                    day: 'numeric',
                    year: 'numeric'
                });
                const isUpcoming = item.event_type === 'upcoming' || new Date(item.event_date) >= new Date();
                html += `
                    <div class="event-item ${isUpcoming ? 'upcoming' : 'past'}">
                        <div class="event-item-date">
                            <span>${eventDate}</span>
                            <span class="event-type-badge ${item.event_type}">${item.event_type}</span>
                        </div>
                        <h3>${escapeHtml(item.event_title)}</h3>
                        <p>${escapeHtml(item.event_description || '')}</p>
                        <div class="event-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${escapeHtml(item.location)}</span>
                            ${item.event_time ? `<span><i class="fas fa-clock"></i> ${item.event_time}</span>` : ''}
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading events: ${error.message}</div>`;
        });
}

// =============================================
// LEADERS FUNCTIONS
// =============================================
function loadLeaders() {
    const container = document.getElementById('leaders-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading leaders...</div>';
    
    fetch(`${API_URL}fetch.php?action=leaders`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No leaders available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="leader-card">
                        <div class="leader-image">
                            <img src="${item.profile_image || 'images/default-avatar.png'}" alt="${escapeHtml(item.full_name)}">
                        </div>
                        <div class="leader-info">
                            <h3>${escapeHtml(item.full_name)}</h3>
                            <h4>${escapeHtml(item.position)}</h4>
                            <p>${escapeHtml(item.bio || '')}</p>
                            <div class="leader-contact">
                                ${item.email ? `<a href="mailto:${item.email}"><i class="fas fa-envelope"></i></a>` : ''}
                                ${item.phone ? `<a href="tel:${item.phone}"><i class="fas fa-phone"></i></a>` : ''}
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading leaders: ${error.message}</div>`;
        });
}

// =============================================
// GALLERY FUNCTIONS (Member 7 - Salma Maulidi Saidi)
// =============================================
function loadGallery() {
    const container = document.getElementById('gallery-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading gallery...</div>';
    
    fetch(`${API_URL}fetch.php?action=gallery`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No gallery images available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="gallery-item" data-category="${escapeHtml(item.category)}">
                        <img src="${escapeHtml(item.image_path)}" alt="${escapeHtml(item.alt_text || item.image_title)}">
                        <div class="gallery-overlay">
                            <h4>${escapeHtml(item.image_title)}</h4>
                            <span class="gallery-category">${escapeHtml(item.category || 'General')}</span>
                            <button class="view-btn" onclick="openLightbox('${escapeHtml(item.image_path)}', '${escapeHtml(item.image_title)}')">
                                <i class="fas fa-search-plus"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading gallery: ${error.message}</div>`;
        });
}

// Lightbox functionality
function openLightbox(imagePath, title) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    
    if (lightbox && lightboxImage) {
        lightboxImage.src = imagePath;
        if (lightboxTitle) lightboxTitle.textContent = title;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Gallery slider functionality
function initGallerySlider() {
    // This can be expanded for a full slider
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.addEventListener('click', function() {
            const img = this.querySelector('img');
            const title = this.querySelector('.gallery-overlay h4');
            if (img && title) {
                openLightbox(img.src, title.textContent);
            }
        });
    });
}

// =============================================
// SERVICES FUNCTIONS
// =============================================
function loadServices() {
    const container = document.getElementById('services-container');
    if (!container) return;
    
    container.innerHTML = '<div class="loading">Loading services...</div>';
    
    fetch(`${API_URL}fetch.php?action=services`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<div class="error">${data.error}</div>`;
                return;
            }
            
            if (data.length === 0) {
                container.innerHTML = '<div class="no-data">No services available.</div>';
                return;
            }
            
            let html = '';
            data.forEach(item => {
                html += `
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas ${item.icon_class || 'fa-star'}"></i>
                        </div>
                        <h3>${escapeHtml(item.service_name)}</h3>
                        <p>${escapeHtml(item.service_description)}</p>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = `<div class="error">Error loading services: ${error.message}</div>`;
        });
}

// =============================================
// CRUD OPERATIONS (Member 5 - Ibrahimu Shaibu Atengwike)
// =============================================
function initCRUD() {
    const addForm = document.getElementById('add-announcement-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addAnnouncement(this);
        });
    }
    
    const deleteButtons = document.querySelectorAll('.delete-announcement');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Are you sure you want to delete this announcement?')) {
                deleteAnnouncement(id);
            }
        });
    });
}

function addAnnouncement(form) {
    const formData = new FormData(form);
    formData.append('action', 'announcement');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            loadAnnouncements();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function deleteAnnouncement(id) {
    const formData = new FormData();
    formData.append('action', 'announcement');
    formData.append('id', id);
    
    fetch(`${API_URL}delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            loadAnnouncements();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

function initEventCRUD() {
    const addForm = document.getElementById('add-event-form');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addEvent(this);
        });
    }
}

function addEvent(form) {
    const formData = new FormData(form);
    formData.append('action', 'event');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            loadAllEvents();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// =============================================
// FORM HANDLING (Member 6 - Daud Mustafa Daud)
// =============================================
function initContactForm() {
    const form = document.getElementById('contact-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateContactForm(this)) {
                submitContactForm(this);
            }
        });
    }
}

function validateContactForm(form) {
    const fullName = form.querySelector('[name="full_name"]');
    const email = form.querySelector('[name="email"]');
    const subject = form.querySelector('[name="subject"]');
    const message = form.querySelector('[name="message"]');
    
    let isValid = true;
    let errorMessages = [];
    
    // Reset error states
    form.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    form.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    
    // Validate full name
    if (!fullName.value.trim()) {
        errorMessages.push('Full name is required');
        fullName.classList.add('error');
        const errorEl = fullName.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Full name is required';
        isValid = false;
    }
    
    // Validate email
    if (!email.value.trim() || !isValidEmail(email.value)) {
        errorMessages.push('Valid email is required');
        email.classList.add('error');
        const errorEl = email.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Valid email is required';
        isValid = false;
    }
    
    // Validate subject
    if (!subject.value.trim()) {
        errorMessages.push('Subject is required');
        subject.classList.add('error');
        const errorEl = subject.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Subject is required';
        isValid = false;
    }
    
    // Validate message
    if (!message.value.trim()) {
        errorMessages.push('Message is required');
        message.classList.add('error');
        const errorEl = message.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Message is required';
        isValid = false;
    }
    
    if (!isValid) {
        const errorContainer = form.querySelector('.form-errors');
        if (errorContainer) {
            errorContainer.innerHTML = errorMessages.map(msg => `<div class="error-message">${msg}</div>`).join('');
            errorContainer.style.display = 'block';
        }
    }
    
    return isValid;
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function submitContactForm(form) {
    const formData = new FormData(form);
    
    fetch(`${API_URL}contact.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
            const successEl = form.querySelector('.form-success');
            if (successEl) successEl.style.display = 'block';
            const errorContainer = form.querySelector('.form-errors');
            if (errorContainer) errorContainer.style.display = 'none';
        } else {
            const errorContainer = form.querySelector('.form-errors');
            if (errorContainer) {
                const errors = data.errors || [data.error || 'An error occurred'];
                errorContainer.innerHTML = errors.map(msg => `<div class="error-message">${msg}</div>`).join('');
                errorContainer.style.display = 'block';
            }
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// Event Registration Form
function initRegistrationForm() {
    const form = document.getElementById('registration-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateRegistrationForm(this)) {
                submitRegistrationForm(this);
            }
        });
    }
}

function validateRegistrationForm(form) {
    const fullName = form.querySelector('[name="full_name"]');
    const email = form.querySelector('[name="email"]');
    const phone = form.querySelector('[name="phone"]');
    
    let isValid = true;
    
    // Reset errors
    form.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    form.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    
    if (!fullName.value.trim()) {
        fullName.classList.add('error');
        const errorEl = fullName.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Full name is required';
        isValid = false;
    }
    
    if (!email.value.trim() || !isValidEmail(email.value)) {
        email.classList.add('error');
        const errorEl = email.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Valid email is required';
        isValid = false;
    }
    
    if (phone.value.trim() && !isValidPhone(phone.value)) {
        phone.classList.add('error');
        const errorEl = phone.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.textContent = 'Invalid phone number';
        isValid = false;
    }
    
    return isValid;
}

function isValidPhone(phone) {
    const re = /^[\+\d\s\-()]{10,15}$/;
    return re.test(phone);
}

function submitRegistrationForm(form) {
    const formData = new FormData(form);
    formData.append('action', 'registration');
    
    fetch(`${API_URL}insert.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            form.reset();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// =============================================
// UTILITY FUNCTIONS
// =============================================
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close lightbox on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Close lightbox on background click
document.addEventListener('click', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (lightbox && e.target === lightbox) {
        closeLightbox();
    }
});

// =============================================
// COUNTDOWN TIMER (Member 3 - Restuter Emmanuel Makidika)
// =============================================
function startCountdown(targetDate, elementId) {
    const target = new Date(targetDate).getTime();
    const element = document.getElementById(elementId);
    
    if (!element) return;
    
    function updateTimer() {
        const now = new Date().getTime();
        const distance = target - now;
        
        if (distance < 0) {
            element.innerHTML = 'Event has started!';
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        element.innerHTML = `
            <div class="countdown">
                <div class="countdown-item"><span>${days}</span><label>Days</label></div>
                <div class="countdown-item"><span>${hours}</span><label>Hours</label></div>
                <div class="countdown-item"><span>${minutes}</span><label>Minutes</label></div>
                <div class="countdown-item"><span>${seconds}</span><label>Seconds</label></div>
            </div>
        `;
    }
    
    updateTimer();
    setInterval(updateTimer, 1000);
}