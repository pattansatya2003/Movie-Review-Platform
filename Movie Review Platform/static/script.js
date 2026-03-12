// =====================================================
// Movie Review Platform - JavaScript (Flask Backend Integration)
// =====================================================

// Static fallback data (used when DB unavailable)
const moviesData = [ /* existing data unchanged */ ]; // Keep as fallback
const reviewsData = [ /* existing data unchanged */ ];
const recommendationsData = [ /* existing data unchanged */ ];

// API Endpoints
const API_ENDPOINTS = {
    submitReview: '/submit_review',
    subscribe: '/subscribe'
};

// DOM Elements
document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initMoviesGrid();
    initReviewsGrid();
    initRecommendations();
    initFilterButtons();
    initSearch();
    initReviewForm();
    initStarRating();
    initNewsletterForm();
});

// =====================================================
// Navbar (unchanged)
// =====================================================
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (menuToggle) {
        menuToggle.addEventListener('click', () => navLinks.classList.toggle('active'));
    }
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
}

// =====================================================
// Movies Grid (use static fallback)
// =====================================================
function initMoviesGrid() {
    const grid = document.getElementById('moviesGrid');
    if (!grid) return;
    grid.innerHTML = moviesData.map(movie => createMovieCard(movie)).join('');
}

function createMovieCard(movie) {
    return `
        <div class="movie-card" data-category="${movie.category}">
            <div class="movie-poster">
                <img src="${movie.image}" alt="${movie.title}" loading="lazy">
                <div class="movie-rating-badge">
                    <i class="fas fa-star"></i> <span>${movie.rating}</span>
                </div>
            </div>
            <div class="movie-info">
                <h3>${movie.title}</h3>
                <div class="movie-meta">
                    <span class="movie-genre">${movie.genre}</span>
                    <span>${movie.year}</span>
                </div>
                <div class="movie-reviews-count">
                    <i class="fas fa-comment"></i> <span>${formatNumber(movie.reviews)} reviews</span>
                </div>
            </div>
        </div>
    `;
}

// =====================================================
// Reviews & Recommendations (unchanged fallback)
// =====================================================
function initReviewsGrid() {
    const grid = document.getElementById('reviewsGrid');
    if (!grid) return;
    grid.innerHTML = reviewsData.map(review => createReviewCard(review)).join('');
}

function createReviewCard(review) {
    const stars = Array(5).fill(0).map((_, i) => `<i class="fas fa-star ${i < review.rating ? 'active' : ''}"></i>`).join('');
    return `
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar">${review.reviewer.charAt(0)}</div>
                <div class="reviewer-info">
                    <h4>${review.reviewer}</h4>
                    <span>${review.date}</span>
                </div>
                <div class="review-rating">${stars}</div>
            </div>
            <div class="review-movie">
                <img src="${review.movieImage}" alt="${review.movie}">
                <h5>${review.movie}</h5>
            </div>
            <p class="review-text">${review.text}</p>
            <div class="review-footer">
                <div class="review-likes">
                    <button><i class="fas fa-thumbs-up"></i> <span>124</span></button>
                    <button><i class="fas fa-thumbs-down"></i> <span>8</span></button>
                </div>
                <button><i class="fas fa-reply"></i> Reply</button>
            </div>
        </div>
    `;
}

function initRecommendations() {
    const grid = document.getElementById('recommendationsGrid');
    if (!grid) return;
    grid.innerHTML = recommendationsData.map(rec => createRecommendationCard(rec)).join('');
}

function createRecommendationCard(rec) {
    return `
        <div class="recommendation-card">
            <span class="recommendation-badge">Recommended</span>
            <div class="recommendation-poster">
                <img src="${rec.image}" alt="${rec.title}" loading="lazy">
                <div class="recommendation-overlay">
                    <div class="recommendation-rating">
                        <i class="fas fa-star"></i> <span>${rec.rating}</span>
                    </div>
                </div>
            </div>
            <div class="recommendation-info">
                <h3>${rec.title}</h3>
                <div class="recommendation-meta">
                    <span>${rec.year}</span> <span>${rec.genre}</span>
                </div>
                <span class="recommendation-match">${rec.match}% Match</span>
            </div>
        </div>
    `;
}

// =====================================================
// Filter & Search (unchanged)
// =====================================================
function initFilterButtons() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const movieCards = document.querySelectorAll('.movie-card');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            movieCards.forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.category === filter) ? 'block' : 'none';
                if (card.style.display === 'block') card.style.animation = 'fadeInUp 0.5s ease-out';
            });
        });
    });
}

function initSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('.movie-card').forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const genre = card.querySelector('.movie-genre').textContent.toLowerCase();
                card.style.display = (title.includes(query) || genre.includes(query)) ? 'block' : 'none';
            });
        });
    }
}

// =====================================================
// Review Form - Backend Integration ✅ NEW
// =====================================================
function initReviewForm() {
    const form = document.getElementById('reviewForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const movieId = document.getElementById('movieTitle').value;
        const reviewerName = document.getElementById('reviewerName').value;
        const rating = document.getElementById('ratingValue').value;
        const reviewText = document.getElementById('reviewText').value;
        const submitBtn = form.querySelector('button[type=\"submit\"]');

        if (rating === '0') {
            showMessage('Please select a rating', 'error');
            return;
        }

        // Show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        showMessage('', 'clear');

        try {
            const response = await fetch(API_ENDPOINTS.submitReview, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    movie_id: parseInt(movieId),
                    reviewer_name: reviewerName,
                    rating: parseInt(rating),
                    review_text: reviewText
                })
            });

            const data = await response.json();

            if (data.success) {
                showMessage(data.message, 'success');
                form.reset();
                document.querySelectorAll('#starRating i').forEach(star => {
                    star.classList.remove('fas', 'active');
                    star.classList.add('far');
                });
                // Optional: Refresh reviews after 1s
                setTimeout(() => location.reload(), 1500);
            } else {
                showMessage(data.message || 'Submission failed', 'error');
            }
        } catch (error) {
            showMessage('Network error. Using demo mode.', 'warning');
            // Fallback to alert for demo
            alert(`Demo: Thank you, ${reviewerName}! Review submitted for movie ID ${movieId}.`);
            form.reset();
            document.querySelectorAll('#starRating i').forEach(star => {
                star.classList.remove('fas', 'active');
                star.classList.add('far');
            });
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Submit Review';
        }
    });
}

// =====================================================
// Newsletter Form - Backend Integration ✅ NEW
// =====================================================
function initNewsletterForm() {
    const form = document.querySelector('.newsletter-form');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const email = this.querySelector('input[name=\"email\"]').value;
        const submitBtn = this.querySelector('button');

        // Loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';

        try {
            const response = await fetch(API_ENDPOINTS.subscribe, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email })
            });

            const data = await response.json();

            if (data.success) {
                showMessage(data.message, 'success');
                this.reset();
            } else {
                showMessage(data.message || 'Subscription failed', 'error');
            }
        } catch (error) {
            showMessage('Subscription demo mode active.', 'warning');
            alert(`Demo: Thank you for subscribing with ${email}!`);
            this.reset();
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Subscribe';
        }
    });
}

// =====================================================
// Star Rating (unchanged)
// =====================================================
function initStarRating() {
    const stars = document.querySelectorAll('#starRating i');
    const ratingInput = document.getElementById('ratingValue');
    if (!stars.length || !ratingInput) return;

    stars.forEach(star => {
        star.addEventListener('mouseenter', function() { highlightStars(parseInt(this.dataset.rating)); });
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            ratingInput.value = rating;
            highlightStars(rating);
        });
    });

    document.getElementById('starRating').addEventListener('mouseleave', function() {
        highlightStars(parseInt(ratingInput.value) || 0);
    });
}

function highlightStars(rating) {
    document.querySelectorAll('#starRating i').forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('far');
            star.classList.add('fas', 'active');
        } else {
            star.classList.remove('fas', 'active');
            star.classList.add('far');
        }
    });
}

// =====================================================
// Message Helper (NEW)
// =====================================================
function showMessage(text, type = 'info') {
    // Remove existing message
    const existing = document.querySelector('.message-toast');
    if (existing) existing.remove();

    const message = document.createElement('div');
    message.className = `message-toast toast-${type}`;
    message.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
        ${text}
        <button class="close-toast">&times;</button>
    `;
    document.body.appendChild(message);

    // Auto remove after 5s
    setTimeout(() => message.remove(), 5000);

    // Close button
    message.querySelector('.close-toast').addEventListener('click', () => message.remove());
}

// Add toast CSS
const toastStyle = document.createElement('style');
toastStyle.textContent = `
    .message-toast {
        position: fixed; top: 20px; right: 20px; padding: 16px 20px; border-radius: 8px;
        color: white; font-weight: 500; z-index: 10000; max-width: 350px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        display: flex; align-items: center; gap: 12px; cursor: default;
    }
    .toast-success { background: #10b981; }
    .toast-error { background: #ef4444; }
    .toast-warning { background: #f59e0b; }
    .close-toast { background: none; border: none; color: inherit; font-size: 20px; cursor: pointer; margin-left: auto; }
    @keyframes toastIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .message-toast { animation: toastIn 0.3s ease-out; }
`;
document.head.appendChild(toastStyle);

// =====================================================
// Utilities (unchanged)
// =====================================================
function formatNumber(num) {
    if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
    return num.toString();
}

// Intersection Observer, Likes (unchanged from original)
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => entry.isIntersecting && (entry.target.style.animationPlayState = 'running'));
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.movie-card, .review-card, .recommendation-card').forEach(el => {
    el.style.animationPlayState = 'paused';
    observer.observe(el);
});

document.querySelector('.newsletter-form') ? addEventListener('submit', function(e) { /* handled in initNewsletterForm */ }) :

    document.addEventListener('click', function(e) {
        if (e.target.closest('.review-likes button')) {
            const btn = e.target.closest('.review-likes button');
            if (btn.querySelector('i').classList.contains('fa-thumbs-up')) {
                btn.classList.toggle('active');
                const span = btn.querySelector('span');
                let count = parseInt(span.textContent);
                span.textContent = btn.classList.contains('active') ? count + 1 : count - 1;
            }
        }
    });

const likeStyle = document.createElement('style');
likeStyle.textContent = '.review-likes button.active { color: var(--primary-color) !important; }';
document.head.appendChild(likeStyle);