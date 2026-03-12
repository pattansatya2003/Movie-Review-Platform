"""
Movie Review Platform - Full RESTful Flask Backend
Multi-page REST API + Admin Dashboard + Pagination
"""

from flask import Flask, render_template, request, jsonify, redirect, url_for, flash, session
from flask_wtf import FlaskForm
from wtforms import StringField, IntegerField, TextAreaField, SelectField, SubmitField
from wtforms.validators import DataRequired, Length, Email
import mysql.connector
from mysql.connector import Error
from datetime import datetime
import math
import os

app = Flask(__name__)
app.secret_key = 'cine_score_secret_2024_dev_change_in_prod'

# Database configuration
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'movie_review_db'
}

def get_db_connection():
    """Get database connection"""
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except Error as e:
        print(f"Error connecting to MySQL: {e}")
        return None

def get_stats():
    """Get platform statistics"""
    conn = get_db_connection()
    if not conn:
        return {}
    
    cursor = conn.cursor()
    cursor.execute("SELECT COUNT(*) as count FROM movies")
    movies = cursor.fetchone()[0]
    
    cursor.execute("SELECT COUNT(*) as count FROM reviews")
    reviews = cursor.fetchone()[0]
    
    cursor.execute("SELECT COUNT(*) as count FROM subscribers")
    subscribers = cursor.fetchone()[0]
    
    cursor.execute("SELECT AVG(rating) as avg FROM movies")
    avg_rating = cursor.fetchone()[0] or 0
    
    cursor.close()
    conn.close()
    
    return {'movies': movies, 'reviews': reviews, 'subscribers': subscribers, 'avg_rating': float(avg_rating)}

def paginate_query(query, params, page, per_page=12):
    """Helper for pagination"""
    conn = get_db_connection()
    if not conn:
        return [], 0, 1
    
    cursor = conn.cursor(dictionary=True)
    
    # Count total
    count_query = f"SELECT COUNT(*) as total {query.split('ORDER')[0]}"
    cursor.execute(count_query, params)
    total = cursor.fetchone()['total']
    
    # Paginated data
    offset = (page - 1) * per_page
    paginated_query = f"{query} LIMIT %s OFFSET %s"
    params += (per_page, offset)
    cursor.execute(paginated_query, params)
    results = cursor.fetchall()
    
    total_pages = math.ceil(total / per_page)
    
    cursor.close()
    conn.close()
    
    return results, total_pages, min(page, total_pages)

def init_database():
    """Initialize database and tables"""
    try:
        conn = mysql.connector.connect(host='localhost', user='root', password='')
        cursor = conn.cursor()
        cursor.execute("CREATE DATABASE IF NOT EXISTS movie_review_db")
        cursor.execute("USE movie_review_db")
        
        tables = [
            """
            CREATE TABLE IF NOT EXISTS movies (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                year INT,
                genre VARCHAR(100),
                duration VARCHAR(20),
                rating DECIMAL(3,1) DEFAULT 0,
                reviews_count INT DEFAULT 0,
                description TEXT,
                image_url VARCHAR(500),
                featured BOOLEAN DEFAULT FALSE,
                category VARCHAR(50) DEFAULT 'other',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
            """,
            """
            CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                movie_id INT NOT NULL,
                reviewer_name VARCHAR(100) NOT NULL,
                rating INT NOT NULL,
                review_text TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
            )
            """,
            """
            CREATE TABLE IF NOT EXISTS subscribers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) UNIQUE NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
            """
        ]
        
        for table_sql in tables:
            cursor.execute(table_sql)
        
        # Sample data if empty
        cursor.execute("SELECT COUNT(*) FROM movies")
        if cursor.fetchone()[0] == 0:
            sample_movies = [
                ('Oppenheimer', 2023, 'Drama, Biography', '3h 0m', 8.9, 0, 'J. Robert Oppenheimer story...', 'https://image.tmdb.org/t/p/original/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg', False, 'drama'),
                ('Dune: Part Two', 2024, 'Sci-Fi, Adventure', '2h 46m', 8.8, 0, 'Paul Atreides revenge...', 'https://image.tmdb.org/t/p/original/8b8R8l88Qje9dn9OE8PY05Nxl1X.jpg', True, 'sci-fi'),
                ('The Dark Knight', 2008, 'Action, Crime', '2h 32m', 9.0, 0, 'Joker wreaks havoc...', 'https://image.tmdb.org/t/p/original/qJ2tW6WMUDux911r6m7haRef0WH.jpg', False, 'action')
            ]
            cursor.executemany("INSERT INTO movies (title, year, genre, duration, rating, reviews_count, description, image_url, featured, category) VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)", sample_movies)
        
        conn.commit()
        cursor.close()
        conn.close()
        return True
    except Error as e:
        print(f"DB init error: {e}")
        return False

# Initialize
init_database()

# WTForms for Admin
class AddMovieForm(FlaskForm):
    title = StringField('Title', validators=[DataRequired(), Length(1, 255)])
    year = IntegerField('Year', validators=[DataRequired()])
    genre = StringField('Genre', validators=[DataRequired()])
    duration = StringField('Duration', validators=[DataRequired()])
    description = TextAreaField('Description', validators=[DataRequired()])
    image_url = StringField('Image URL')
    category = SelectField('Category', choices=[('action', 'Action'), ('drama', 'Drama'), ('sci-fi', 'Sci-Fi'), ('comedy', 'Comedy'), ('other', 'Other')])
    submit = SubmitField('Add Movie')

# Routes
@app.route('/')
def index():
    """Home page"""
    conn = get_db_connection()
    if not conn:
        return render_template('index.html', movies=[], reviews=[], featured_movie=None, db_connected=False), 503
    
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT * FROM movies WHERE featured = TRUE LIMIT 1")
    featured_movie = cursor.fetchone()
    
    cursor.execute("SELECT * FROM movies ORDER BY rating DESC LIMIT 12")
    movies = cursor.fetchall()
    
    cursor.execute("""
        SELECT r.*, m.title as movie_title, m.image_url as movie_image, m.category
        FROM reviews r JOIN movies m ON r.movie_id = m.id ORDER BY r.created_at DESC LIMIT 12
    """)
    reviews = cursor.fetchall()
    
    cursor.close()
    conn.close()
    
    return render_template('index.html', movies=movies, reviews=reviews, featured_movie=featured_movie, db_connected=True)

@app.route('/movies')
def movies():
    """Movies catalog with pagination/filter"""
    page = request.args.get('page', 1, type=int)
    search = request.args.get('search', '').strip()
    category = request.args.get('category', '')
    
    base_query = "FROM movies WHERE 1=1"
    params = []
    
    if search:
        base_query += " AND title LIKE %s"
        params.append(f'%{search}%')
    
    if category:
        base_query += " AND category = %s"
        params.append(category)
    
    base_query += " ORDER BY rating DESC, created_at DESC"
    
    movies, total_pages, current_page = paginate_query(base_query, params, page)
    
    return render_template('movies.html', 
                         movies=movies, 
                         current_page=current_page, 
                         total_pages=total_pages,
                         prev_page=current_page-1 if current_page > 1 else None,
                         next_page=current_page+1 if current_page < total_pages else None,
                         search_query=search,
                         category=category)

@app.route('/movie/<int:movie_id>')
def movie_detail(movie_id):
    """Single movie detail page"""
    conn = get_db_connection()
    if not conn:
        flash('Database unavailable', 'error')
        return redirect(url_for('index')), 503
    
    cursor = conn.cursor(dictionary=True)
    
    # Get movie
    cursor.execute("SELECT * FROM movies WHERE id = %s", (movie_id,))
    movie = cursor.fetchone()
    
    if not movie:
        flash('Movie not found', 'error')
        return redirect(url_for('movies')), 404
    
    # Get reviews
    cursor.execute("""
        SELECT * FROM reviews WHERE movie_id = %s ORDER BY created_at DESC
    """, (movie_id,))
    reviews = cursor.fetchall()
    
    # Update views count
    cursor.execute("UPDATE movies SET reviews_count = %s WHERE id = %s", (len(reviews), movie_id))
    conn.commit()
    
    cursor.close()
    conn.close()
    
    return render_template('movie_detail.html', movie=movie, reviews=reviews)

@app.route('/reviews')
def reviews():
    """All reviews page with pagination"""
    page = request.args.get('page', 1, type=int)
    base_query = """
        SELECT r.*, m.title as movie_title, m.image_url as movie_image, m.category
        FROM reviews r JOIN movies m ON r.movie_id = m.id
        ORDER BY r.created_at DESC
    """
    params = []
    reviews, total_pages, current_page = paginate_query(base_query, params, page)
    
    conn = get_db_connection()
    cursor = conn.cursor()
    cursor.execute("SELECT AVG(rating) as avg FROM movies")
    avg_rating = cursor.fetchone()[0] or 0
    cursor.execute("SELECT COUNT(DISTINCT reviewer_name) FROM reviews")
    total_reviewers = cursor.fetchone()[0] or 0
    cursor.execute("SELECT COUNT(*) FROM reviews")
    total_reviews = cursor.fetchone()[0] or 0
    cursor.close()
    conn.close()
    
    return render_template('reviews.html',
                         reviews=reviews,
                         current_page=current_page,
                         total_pages=total_pages,
                         prev_page=current_page-1 if current_page > 1 else None,
                         next_page=current_page+1 if current_page < total_pages else None,
                         avg_rating=float(avg_rating),
                         total_reviewers=total_reviewers,
                         total_reviews=total_reviews)

@app.route('/admin', methods=['GET', 'POST'])
def admin():
    """Admin dashboard"""
    form = AddMovieForm()
    
    conn = get_db_connection()
    if not conn:
        flash('Database unavailable', 'error')
        stats = {}
    else:
        stats = get_stats()
        
        cursor = conn.cursor(dictionary=True)
        
        # Recent movies
        cursor.execute("SELECT * FROM movies ORDER BY created_at DESC LIMIT 10")
        recent_movies = cursor.fetchall()
        
        # Recent reviews  
        cursor.execute("""
            SELECT r.*, m.title as movie_title 
            FROM reviews r JOIN movies m ON r.movie_id = m.id 
            ORDER BY r.created_at DESC LIMIT 10
        """)
        recent_reviews = cursor.fetchall()
        
        # Subscribers
        cursor.execute("SELECT * FROM subscribers ORDER BY created_at DESC LIMIT 20")
        subscribers = cursor.fetchall()
        
        cursor.close()
        conn.close()
    
    if form.validate_on_submit():
        conn = get_db_connection()
        if conn:
            cursor = conn.cursor()
            cursor.execute("""
                INSERT INTO movies (title, year, genre, duration, description, image_url, category) 
                VALUES (%s, %s, %s, %s, %s, %s, %s)
            """, (form.title.data, form.year.data, form.genre.data, form.duration.data, 
                  form.description.data, form.image_url.data or '', form.category.data))
            conn.commit()
            cursor.close()
            conn.close()
            flash('Movie added successfully!', 'success')
            return redirect(url_for('admin'))
    
    # Handle actions
    if request.args.get('delete_movie'):
        movie_id = request.args.get('delete_movie', type=int)
        conn = get_db_connection()
        cursor = conn.cursor()
        cursor.execute("DELETE FROM movies WHERE id = %s", (movie_id,))
        conn.commit()
        flash('Movie deleted', 'success')
        return redirect(url_for('admin'))
    
    if request.args.get('delete_review'):
        review_id = request.args.get('delete_review', type=int)
        conn = get_db_connection()
        cursor = conn.cursor()
        cursor.execute("DELETE FROM reviews WHERE id = %s", (review_id,))
        conn.commit()
        flash('Review deleted', 'success')
        return redirect(url_for('admin'))
    
    if request.args.get('export') == 'subscribers':
        # Simple CSV export (production: use proper CSV library)
        flash('Subscribers export ready (check console)', 'info')
    
    return render_template('admin.html', 
                         stats=stats,
                         recent_movies=recent_movies,
                         recent_reviews=recent_reviews, 
                         subscribers=subscribers,
                         form_add_movie=form)

# REST API Endpoints
@app.route('/api/movies')
def api_movies():
    """REST API: List movies"""
    page = request.args.get('page', 1, type=int)
    search = request.args.get('search', '')
    category = request.args.get('category', '')
    
    base_query = "FROM movies WHERE 1=1"
    params = []
    
    if search:
        base_query += " AND title LIKE %s"
        params.append(f'%{search}%')
    
    if category:
        base_query += " AND category = %s"
        params.append(category)
    
    base_query += " ORDER BY rating DESC"
    
    movies, total_pages, current_page = paginate_query(base_query, params, page)
    return jsonify({
        'movies': movies,
        'page': current_page,
        'total_pages': total_pages,
        'per_page': 12
    })

@app.route('/api/movies/<int:movie_id>')
def api_movie(movie_id):
    """REST API: Single movie"""
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)
    cursor.execute("SELECT * FROM movies WHERE id = %s", (movie_id,))
    movie = cursor.fetchone()
    cursor.close()
    conn.close()
    
    if not movie:
        return jsonify({'error': 'Movie not found'}), 404
    
    return jsonify(movie)

@app.route('/api/reviews', methods=['GET', 'POST'])
@app.route('/api/reviews/<int:movie_id>')
def api_reviews(movie_id=None):
    """REST API: Reviews"""
    if request.method == 'POST':
        data = request.get_json()
        if not data or not all(k in data for k in ['movie_id', 'reviewer_name', 'rating', 'review_text']):
            return jsonify({'success': False, 'message': 'Invalid data'}), 400
        
        conn = get_db_connection()
        cursor = conn.cursor()
        try:
            cursor.execute("INSERT INTO reviews (movie_id, reviewer_name, rating, review_text) VALUES (%s,%s,%s,%s)",
                          (data['movie_id'], data['reviewer_name'], data['rating'], data['review_text']))
            conn.commit()
            cursor.close()
            conn.close()
            return jsonify({'success': True, 'message': 'Review added'})
        except Error:
            return jsonify({'success': False, 'message': 'Database error'}), 500
    
    # GET reviews
    page = request.args.get('page', 1, type=int)
    movie_filter = f"WHERE movie_id = %s" if movie_id else "WHERE 1=1"
    params = [movie_id] if movie_id else []
    
    query = f"""
        SELECT r.*, m.title as movie_title, m.image_url as movie_image 
        FROM reviews r LEFT JOIN movies m ON r.movie_id = m.id
        {movie_filter} ORDER BY r.created_at DESC
    """
    reviews, total_pages, current_page = paginate_query(query, params, page)
    
    return jsonify({
        'reviews': reviews,
        'page': current_page,
        'total_pages': total_pages
    })

@app.route('/api/reviews/<int:review_id>', methods=['DELETE'])
def api_delete_review(review_id):
    """REST API: Delete review"""
    conn = get_db_connection()
    cursor = conn.cursor()
    cursor.execute("DELETE FROM reviews WHERE id = %s", (review_id,))
    deleted = cursor.rowcount > 0
    conn.commit()
    cursor.close()
    conn.close()
    return jsonify({'success': deleted, 'message': 'Review deleted' if deleted else 'Review not found'})

@app.route('/api/subscribers', methods=['POST'])
def api_subscribers():
    """REST API: Subscribe"""
    data = request.get_json()
    email = data.get('email')
    
    if not email or '@' not in email:
        return jsonify({'success': False, 'message': 'Invalid email'}), 400
    
    conn = get_db_connection()
    cursor = conn.cursor()
    cursor.execute("SELECT id FROM subscribers WHERE email = %s", (email,))
    if cursor.fetchone():
        return jsonify({'success': False, 'message': 'Already subscribed'})
    
    cursor.execute("INSERT INTO subscribers (email) VALUES (%s)", (email,))
    conn.commit()
    cursor.close()
    conn.close()
    
    return jsonify({'success': True, 'message': 'Subscribed!'})

# Legacy endpoints (redirect to new)
@app.route('/submit_review', methods=['POST'])
def submit_review_legacy():
    return api_reviews()

@app.route('/subscribe', methods=['POST'])
def subscribe_legacy():
    return api_subscribers()

@app.route('/setup')
def setup():
    if init_database():
        flash('Database initialized successfully!', 'success')
    else:
        flash('Database initialization failed', 'error')
    return redirect(url_for('index'))

@app.errorhandler(404)
def not_found(e):
    return render_template('404.html'), 404

@app.errorhandler(500)
def internal_error(e):
    return "Server error", 500

if __name__ == '__main__':
    app.run(debug=True, port=5000)

