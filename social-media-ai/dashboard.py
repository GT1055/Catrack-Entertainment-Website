"""
Flask Dashboard for Catrack Entertainment Social Media Manager
Simple web interface for content creation, scheduling, and analytics
"""

from flask import Flask, render_template, request, jsonify, redirect, url_for, session
from datetime import datetime, timedelta
import pytz
import os
from functools import wraps

# Import our modules
from ai_content_generator import AIContentGenerator
from scheduler import SocialMediaScheduler
from analytics import SocialMediaAnalytics

# Initialize Flask app
app = Flask(__name__)
app.secret_key = os.environ.get('SECRET_KEY', 'change-this-in-production')

# Initialize components
try:
    openai_key = os.environ.get('OPENAI_API_KEY', '')
    if openai_key:
        ai_generator = AIContentGenerator(api_key=openai_key)
    else:
        ai_generator = None
        print("⚠️  Warning: OPENAI_API_KEY not set. AI features will be disabled.")
except Exception as e:
    print(f"⚠️  Warning: Could not initialize AI generator: {e}")
    ai_generator = None

scheduler = SocialMediaScheduler()
analytics = SocialMediaAnalytics()

# Simple authentication decorator
def login_required(f):
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if 'logged_in' not in session:
            return redirect(url_for('login'))
        return f(*args, **kwargs)
    return decorated_function


# ========================================
# ROUTES
# ========================================

@app.route('/')
@login_required
def index():
    """Dashboard home page"""
    
    # Get recent posts
    recent_posts = scheduler.get_scheduled_posts()[:5]
    
    # Get quick stats
    fb_stats = analytics.get_platform_overview('facebook', days=7)
    ig_stats = analytics.get_platform_overview('instagram', days=7)
    
    return jsonify({
        "status": "success",
        "dashboard": "Catrack Entertainment Social Media Manager",
        "recent_posts": recent_posts,
        "stats": {
            "facebook": fb_stats,
            "instagram": ig_stats
        }
    })


@app.route('/login', methods=['GET', 'POST'])
def login():
    """Simple login page"""
    
    if request.method == 'POST':
        username = request.json.get('username')
        password = request.json.get('password')
        
        # Simple auth (replace with proper authentication)
        admin_user = os.environ.get('ADMIN_USERNAME', 'admin')
        admin_pass = os.environ.get('ADMIN_PASSWORD', 'catrack2024')
        
        if username == admin_user and password == admin_pass:
            session['logged_in'] = True
            session['username'] = username
            return jsonify({"status": "success", "message": "Logged in successfully"})
        else:
            return jsonify({"status": "error", "message": "Invalid credentials"}), 401
    
    return jsonify({"message": "Please login", "method": "POST", "fields": ["username", "password"]})


@app.route('/logout')
def logout():
    """Logout"""
    session.clear()
    return jsonify({"status": "success", "message": "Logged out successfully"})


@app.route('/api/generate-content', methods=['POST'])
@login_required
def generate_content():
    """Generate AI content for a post"""
    
    if not ai_generator:
        return jsonify({"error": "AI generator not configured. Please set OPENAI_API_KEY"}), 500
    
    data = request.json
    
    content_type = data.get('content_type', 'general')
    topic = data.get('topic', '')
    platform = data.get('platform', 'instagram')
    tone = data.get('tone', 'engaging')
    
    if not topic:
        return jsonify({"error": "Topic is required"}), 400
    
    try:
        result = ai_generator.generate_post(
            content_type=content_type,
            topic=topic,
            platform=platform,
            tone=tone
        )
        
        return jsonify({
            "status": "success",
            "content": result
        })
    
    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route('/api/schedule-post', methods=['POST'])
@login_required
def schedule_post():
    """Schedule a post"""
    
    data = request.json
    
    platform = data.get('platform')
    content_type = data.get('content_type', 'general')
    caption = data.get('caption')
    hashtags = data.get('hashtags', '')
    scheduled_time_str = data.get('scheduled_time')
    auto_post = data.get('auto_post', False)
    
    if not all([platform, caption, scheduled_time_str]):
        return jsonify({"error": "Missing required fields"}), 400
    
    try:
        # Parse scheduled time
        scheduled_time = datetime.fromisoformat(scheduled_time_str.replace('Z', '+00:00'))
        
        result = scheduler.schedule_post(
            platform=platform,
            content_type=content_type,
            caption=caption,
            hashtags=hashtags,
            scheduled_time=scheduled_time,
            auto_post=auto_post
        )
        
        return jsonify({
            "status": "success",
            "post": result
        })
    
    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route('/api/posts', methods=['GET'])
@login_required
def get_posts():
    """Get list of posts"""
    
    platform = request.args.get('platform')
    status = request.args.get('status')
    
    posts = scheduler.get_scheduled_posts(platform=platform, status=status)
    
    return jsonify({
        "status": "success",
        "posts": posts,
        "count": len(posts)
    })


@app.route('/api/posts/<int:post_id>', methods=['GET'])
@login_required
def get_post(post_id):
    """Get specific post details"""
    
    post = scheduler.get_post(post_id)
    
    if not post:
        return jsonify({"error": "Post not found"}), 404
    
    # Get analytics if published
    if post['status'] == 'published':
        performance = analytics.get_post_performance(post_id)
        post['performance'] = performance
    
    return jsonify({
        "status": "success",
        "post": post
    })


@app.route('/api/posts/<int:post_id>/approve', methods=['POST'])
@login_required
def approve_post(post_id):
    """Approve a pending post"""
    
    success = scheduler.approve_post(post_id)
    
    if success:
        return jsonify({"status": "success", "message": "Post approved and scheduled"})
    else:
        return jsonify({"error": "Could not approve post"}), 400


@app.route('/api/posts/<int:post_id>/cancel', methods=['POST'])
@login_required
def cancel_post(post_id):
    """Cancel a scheduled post"""
    
    success = scheduler.cancel_post(post_id)
    
    if success:
        return jsonify({"status": "success", "message": "Post cancelled"})
    else:
        return jsonify({"error": "Could not cancel post"}), 400


@app.route('/api/calendar/<int:year>/<int:month>', methods=['GET'])
@login_required
def get_calendar(year, month):
    """Get calendar view of posts"""
    
    calendar = scheduler.get_calendar_view(year, month)
    
    return jsonify({
        "status": "success",
        "year": year,
        "month": month,
        "calendar": calendar
    })


@app.route('/api/analytics/overview', methods=['GET'])
@login_required
def analytics_overview():
    """Get analytics overview"""
    
    days = int(request.args.get('days', 30))
    
    fb_overview = analytics.get_platform_overview('facebook', days=days)
    ig_overview = analytics.get_platform_overview('instagram', days=days)
    
    return jsonify({
        "status": "success",
        "period_days": days,
        "facebook": fb_overview,
        "instagram": ig_overview
    })


@app.route('/api/analytics/top-posts', methods=['GET'])
@login_required
def top_posts():
    """Get top performing posts"""
    
    platform = request.args.get('platform')
    limit = int(request.args.get('limit', 10))
    metric = request.args.get('metric', 'engagement_rate')
    
    posts = analytics.get_top_performing_posts(
        platform=platform,
        limit=limit,
        metric=metric
    )
    
    return jsonify({
        "status": "success",
        "top_posts": posts
    })


@app.route('/api/analytics/content-performance', methods=['GET'])
@login_required
def content_performance():
    """Get content type performance"""
    
    platform = request.args.get('platform')
    days = int(request.args.get('days', 30))
    
    performance = analytics.get_content_type_performance(
        platform=platform,
        days=days
    )
    
    return jsonify({
        "status": "success",
        "content_performance": performance
    })


@app.route('/api/analytics/weekly-report', methods=['GET'])
@login_required
def weekly_report():
    """Generate weekly report"""
    
    report = analytics.generate_weekly_report()
    
    return jsonify({
        "status": "success",
        "report": report
    })


@app.route('/api/suggest-hashtags', methods=['POST'])
@login_required
def suggest_hashtags():
    """Suggest hashtags for a caption"""
    
    if not ai_generator:
        return jsonify({"error": "AI generator not configured"}), 500
    
    data = request.json
    caption = data.get('caption', '')
    platform = data.get('platform', 'instagram')
    count = int(data.get('count', 15))
    
    if not caption:
        return jsonify({"error": "Caption is required"}), 400
    
    try:
        hashtags = ai_generator.suggest_hashtags(
            caption=caption,
            platform=platform,
            count=count
        )
        
        return jsonify({
            "status": "success",
            "hashtags": hashtags
        })
    
    except Exception as e:
        return jsonify({"error": str(e)}), 500


@app.route('/health')
def health():
    """Health check endpoint"""
    return jsonify({
        "status": "healthy",
        "service": "Catrack Entertainment Social Media Manager",
        "ai_enabled": ai_generator is not None,
        "timestamp": datetime.now().isoformat()
    })


# ========================================
# ERROR HANDLERS
# ========================================

@app.errorhandler(404)
def not_found(error):
    return jsonify({"error": "Endpoint not found"}), 404


@app.errorhandler(500)
def internal_error(error):
    return jsonify({"error": "Internal server error"}), 500


# ========================================
# MAIN
# ========================================

if __name__ == '__main__':
    print("""
    
    🚀 Catrack Entertainment - AI Social Media Manager
    ================================================
    
    Dashboard starting at http://localhost:5000
    
    API Endpoints:
    - POST /login - Login
    - POST /api/generate-content - Generate AI content
    - POST /api/schedule-post - Schedule a post
    - GET  /api/posts - List all posts
    - GET  /api/posts/<id> - Get post details
    - POST /api/posts/<id>/approve - Approve post
    - POST /api/posts/<id>/cancel - Cancel post
    - GET  /api/calendar/<year>/<month> - Calendar view
    - GET  /api/analytics/overview - Analytics overview
    - GET  /api/analytics/top-posts - Top performing posts
    - GET  /api/analytics/weekly-report - Weekly report
    - POST /api/suggest-hashtags - Suggest hashtags
    
    Default Login:
    - Username: admin
    - Password: catrack2024
    
    ⚠️  Remember to set your environment variables:
    - OPENAI_API_KEY
    - FACEBOOK credentials
    - INSTAGRAM credentials
    
    """)
    
    app.run(debug=True, host='0.0.0.0', port=5000)
