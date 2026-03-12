# Full RESTful Movie Review Platform - Development Tracker

## Current Status: Backend Expansion ✅ | Multi-Page REST App 🔄

## REST API Endpoints Planned
```
GET    /api/movies              # All movies (paginated)
GET    /api/movies/<id>          # Single movie + reviews  
GET    /api/movies?category=...  # Filtered
GET    /api/reviews?movie_id=    # Reviews by movie
POST   /api/reviews              # Submit review
DELETE /api/reviews/<id>         # Delete review
POST   /api/subscribers          # Subscribe
POST   /api/auth/login           # User login
GET    /admin                    # Admin dashboard
```

## Pages Under Development
```
✅ /                 # Home
⏳ /movies          # Catalog
⏳ /movie/<id>      # Movie detail
⏳ /reviews         # All reviews
⏳ /admin           # Admin panel
```

## Implementation Steps

### Phase 1: Core REST API & Layout [IN PROGRESS]
- [x] Update TODO.md with REST plan
- [ ] Create `templates/base.html` (shared layout)
- [ ] Expand `app.py` (REST routes + pages)
- [ ] Update `static/script.js` (universal API client)

### Phase 2: Multi-Page Frontend
- [ ] `templates/movies.html` (catalog)
- [ ] `templates/movie_detail.html` (detail + reviews)
- [ ] `templates/reviews.html` (reviews list)
- [ ] `templates/admin.html` (management)

### Phase 3: Features & Auth
- [ ] User authentication (Flask-Login)
- [ ] Pagination & search
- [ ] Real-time updates (optional)
- [ ] Admin CRUD (add/edit/delete)

### Phase 4: Production
- [ ] `.env` config
- [ ] Procfile/Deployment
- [ ] Remove PHP redundancy
- [ ] Comprehensive testing

## Quick Test Commands
```bash
pip install -r requirements.txt
python app.py
# Visit: http://localhost:5000
```

**Next**: Create base layout → Expand app.py with REST endpoints.

