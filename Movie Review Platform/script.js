// =====================================================
// Movie Review Platform - JavaScript
// =====================================================

// Movie Data
const moviesData = [{
        id: 1,
        title: "Oppenheimer",
        year: 2023,
        genre: "Drama",
        rating: 8.9,
        reviews: 89234,
        image: "https://image.tmdb.org/t/p/original/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg",
        category: "drama"
    },
    {
        id: 2,
        title: "Barbie",
        year: 2023,
        genre: "Comedy",
        rating: 7.8,
        reviews: 112345,
        image: "https://image.tmdb.org/t/p/original/iuFNMS8U5cb6xfzi51Dbkovj7vM.jpg",
        category: "comedy"
    },
    {
        id: 3,
        title: "The Batman",
        year: 2022,
        genre: "Action",
        rating: 8.2,
        reviews: 78234,
        image: "https://image.tmdb.org/t/p/original/74xTEgt7R36Fvber9r3jtvyqZaC.jpg",
        category: "action"
    },
    {
        id: 4,
        title: "Interstellar",
        year: 2014,
        genre: "Sci-Fi",
        rating: 8.7,
        reviews: 234567,
        image: "https://image.tmdb.org/t/p/original/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg",
        category: "sci-fi"
    },
    {
        id: 5,
        title: "Inception",
        year: 2010,
        genre: "Sci-Fi",
        rating: 8.8,
        reviews: 312456,
        image: "https://image.tmdb.org/t/p/original/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg",
        category: "sci-fi"
    },
    {
        id: 6,
        title: "The Dark Knight",
        year: 2008,
        genre: "Action",
        rating: 9.0,
        reviews: 456789,
        image: "https://image.tmdb.org/t/p/original/qJ2tW6WMUDux911r6m7haRef0WH.jpg",
        category: "action"
    },
    {
        id: 7,
        title: "Parasite",
        year: 2019,
        genre: "Drama",
        rating: 8.5,
        reviews: 167890,
        image: "https://image.tmdb.org/t/p/original/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg",
        category: "drama"
    },
    {
        id: 8,
        title: "Everything Everywhere All at Once",
        year: 2022,
        genre: "Action",
        rating: 8.9,
        reviews: 145678,
        image: "https://image.tmdb.org/t/p/original/w3LxiVYdWWRvEVdn5RYq6jIqkb1.jpg",
        category: "action"
    }
];

// Reviews Data
const reviewsData = [{
        id: 1,
        reviewer: "Sarah Mitchell",
        date: "2 days ago",
        movie: "Oppenheimer",
        movieImage: "https://image.tmdb.org/t/p/original/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg",
        rating: 5,
        text: "A masterpiece of cinema! Cillian Murphy's transformation into Oppenheimer is nothing short of extraordinary. Nolan's direction keeps you on the edge of your seat for the entire 3-hour runtime. The ensemble cast delivers phenomenal performances."
    },
    {
        id: 2,
        reviewer: "James Chen",
        date: "5 days ago",
        movie: "Barbie",
        movieImage: "https://image.tmdb.org/t/p/original/iuFNMS8U5cb6xfzi51Dbkovj7vM.jpg",
        rating: 4,
        text: "Surprisingly deep and thoughtful. Gerwig balances humor with genuine social commentary. Margot Robbie is perfect as Barbie. It's both fun and meaningful - a rare combination in a blockbuster."
    },
    {
        id: 3,
        reviewer: "Emily Rodriguez",
        date: "1 week ago",
        movie: "The Batman",
        movieImage: "https://image.tmdb.org/t/p/original/74xTEgt7R36Fvber9r3jtvyqZaC.jpg",
        rating: 5,
        text: "The most atmospheric Batman film ever made. Pattinson brings a brooding intensity that feels fresh. The mystery elements keep you guessing, and the action sequences are breathtaking."
    }
];

// Recommendations Data
const recommendationsData = [{
        id: 1,
        title: "Blade Runner 2049",
        year: 2017,
        genre: "Sci-Fi",
        rating: 8.0,
        match: 95,
        image: "https://image.tmdb.org/t/p/original/gajva2L0rPYkEWjzgFlBXCAVBE5.jpg"
    },
    {
        id: 2,
        title: "Dune",
        year: 2021,
        genre: "Sci-Fi",
        rating: 8.6,
        match: 92,
        image: "https://image.tmdb.org/t/p/original/d5NXSklXo0qyIYkgV94XAgMIckC.jpg"
    },
    {
        id: 3,
        title: "Tenet",
        year: 2020,
        genre: "Action",
        rating: 7.3,
        match: 88,
        image: "https://image.tmdb.org/t/p/original/k68nPLbISTUAPCcNgrO5y864n0r.jpg"
    },
    {
        id: 4,
        title: "Mad Max: Fury Road",
        year: 2015,
        genre: "Action",
        rating: 8.1,
        match: 85,
        image: "https://image.tmdb.org/t/p/original/8tZYtuWezp8JbcsvHYO0O46tFbo.jpg"
    }
];

// DOM Elements
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initNavbar();
    initMoviesGrid();
    initReviewsGrid();
    initRecommendations();
    initFilterButtons();
    initSearch();
    initReviewForm();
    initStarRating();
});

// =====================================================
// Navbar
// =====================================================
function initNavbar() {
    const navbar = document.querySelector('.navbar');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Smooth scroll for nav links
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href.startsWith('#')) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }

                // Update active state
                document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
}

// =====================================================
// Movies Grid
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
                    <i class="fas fa-star"></i>
                    <span>${movie.rating}</span>
                </div>
            </div>
            <div class="movie-info">
                <h3>${movie.title}</h3>
                <div class="movie-meta">
                    <span class="movie-genre">${movie.genre}</span>
                    <span>${movie.year}</span>
                </div>
                <div class="movie-reviews-count">
                    <i class="fas fa-comment"></i>
                    <span>${formatNumber(movie.reviews)} reviews</span>
                </div>
            </div>
        </div>
    `;
}

// =====================================================
// Reviews Grid
// =====================================================
function initReviewsGrid() {
    const grid = document.getElementById('reviewsGrid');
    if (!grid) return;

    grid.innerHTML = reviewsData.map(review => createReviewCard(review)).join('');
}

function createReviewCard(review) {
    const stars = Array(5).fill(0).map((_, i) =>
        `<i class="fas fa-star ${i < review.rating ? 'active' : ''}"></i>`
    ).join('');

    return `
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar">${review.reviewer.charAt(0)}</div>
                <div class="reviewer-info">
                    <h4>${review.reviewer}</h4>
                    <span>${review.date}</span>
                </div>
                <div class="review-rating">
                    ${stars}
                </div>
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

// =====================================================
// Recommendations
// =====================================================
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
                        <i class="fas fa-star"></i>
                        <span>${rec.rating}</span>
                    </div>
                </div>
            </div>
            <div class="recommendation-info">
                <h3>${rec.title}</h3>
                <div class="recommendation-meta">
                    <span>${rec.year}</span>
                    <span>${rec.genre}</span>
                </div>
                <span class="recommendation-match">${rec.match}% Match</span>
            </div>
        </div>
    `;
}

// =====================================================
// Filter Buttons
// =====================================================
function initFilterButtons() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const movieCards = document.querySelectorAll('.movie-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active state
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            // Filter movies
            movieCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeInUp 0.5s ease-out';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// =====================================================
// Search Functionality
// =====================================================
function initSearch() {
    const searchInput = document.getElementById('searchInput');

    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            const movieCards = document.querySelectorAll('.movie-card');

            movieCards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                const genre = card.querySelector('.movie-genre').textContent.toLowerCase();

                if (title.includes(query) || genre.includes(query)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
}

// =====================================================
// Review Form
// =====================================================
function initReviewForm() {
    const form = document.getElementById('reviewForm');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const movieTitle = document.getElementById('movieTitle').value;
            const reviewerName = document.getElementById('reviewerName').value;
            const rating = document.getElementById('ratingValue').value;
            const reviewText = document.getElementById('reviewText').value;

            if (rating === '0') {
                alert('Please select a rating');
                return;
            }

            // Show success message (in a real app, this would send data to a server)
            alert(`Thank you, ${reviewerName}! Your review for "${movieTitle}" has been submitted.\n\nRating: ${rating}/5 stars`);

            // Reset form
            form.reset();
            document.querySelectorAll('#starRating i').forEach(star => {
                star.classList.remove('active');
                star.classList.remove('fas');
                star.classList.add('far');
            });
        });
    }
}

// =====================================================
// Star Rating (Interactive)
// =====================================================
function initStarRating() {
    const stars = document.querySelectorAll('#starRating i');
    const ratingInput = document.getElementById('ratingValue');

    if (stars.length && ratingInput) {
        stars.forEach(star => {
            star.addEventListener('mouseenter', function() {
                const rating = parseInt(this.dataset.rating);
                highlightStars(rating);
            });

            star.addEventListener('click', function() {
                const rating = parseInt(this.dataset.rating);
                ratingInput.value = rating;
                highlightStars(rating);
            });
        });

        const starRating = document.getElementById('starRating');
        starRating.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value) || 0;
            highlightStars(currentRating);
        });
    }
}

function highlightStars(rating) {
    const stars = document.querySelectorAll('#starRating i');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('far');
            star.classList.add('fas', 'active');
            z
        } else {
            star.classList.remove('fas', 'active');
            star.classList.add('far');
        }
    });
}

// =====================================================
// Utility Functions
// =====================================================
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    } else if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num.toString();
}

// =====================================================
// Intersection Observer for Animations
// =====================================================
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
        }
    });
}, observerOptions);

// Observe elements with animations
document.querySelectorAll('.movie-card, .review-card, .recommendation-card').forEach(el => {
    el.style.animationPlayState = 'paused';
    observer.observe(el);
});

// =====================================================
// Newsletter Form
// =====================================================
document.querySelector('.newsletter-form') ? addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input').value;
        if (email) {
            alert(`Thank you for subscribing with ${email}! You'll receive our latest updates.`);
            this.reset();
        }
    }) :

    // =====================================================
    // Like/Dislike Buttons (Interactive)
    // =====================================================
    document.addEventListener('click', function(e) {
        if (e.target.closest('.review-likes button')) {
            const btn = e.target.closest('.review-likes button');
            const icon = btn.querySelector('i');

            if (icon.classList.contains('fa-thumbs-up')) {
                btn.classList.toggle('active');
                const span = btn.querySelector('span');
                let count = parseInt(span.textContent);
                span.textContent = btn.classList.contains('active') ? count + 1 : count - 1;
            }
        }
    });

// Add CSS for active like button
const style = document.createElement('style');
style.textContent = `
    .review-likes button.active {
        color: var(--primary-color) !important;
    }
`;
document.head.appendChild(style);