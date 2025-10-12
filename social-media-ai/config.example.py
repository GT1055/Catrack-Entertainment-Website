"""
Configuration file for Catrack Entertainment AI Social Media Manager
Copy this file to config.py and fill in your actual credentials
"""

import os
from datetime import time

# ========================================
# AI CONFIGURATION
# ========================================

# OpenAI Configuration (for content generation)
OPENAI_API_KEY = "sk-your-openai-api-key-here"
OPENAI_MODEL = "gpt-4-turbo-preview"  # or "gpt-3.5-turbo" for cost savings

# Alternative: Anthropic Claude (optional)
ANTHROPIC_API_KEY = "sk-ant-your-anthropic-key-here"
ANTHROPIC_MODEL = "claude-3-opus-20240229"

# Preferred AI Provider
AI_PROVIDER = "openai"  # Options: "openai" or "anthropic"

# ========================================
# FACEBOOK CONFIGURATION
# ========================================

FACEBOOK_CONFIG = {
    "app_id": "your-facebook-app-id",
    "app_secret": "your-facebook-app-secret",
    "access_token": "your-facebook-page-access-token",
    "page_id": "your-facebook-page-id",
}

# ========================================
# INSTAGRAM CONFIGURATION
# ========================================

INSTAGRAM_CONFIG = {
    "username": "catrack_entertainment",
    "password": "your-instagram-password",
    "account_id": "your-instagram-business-account-id",
    # Note: Instagram requires Business account connected to Facebook
}

# ========================================
# BRAND CONFIGURATION
# ========================================

BRAND_INFO = {
    "name": "Catrack Entertainment",
    "industry": "Entertainment & Digital Media",
    "voice": "Professional, engaging, creative, family-friendly",
    "focus_areas": [
        "Music Production",
        "Video Content",
        "Kids Entertainment",
        "OTT Platform (Heeroz TV)",
        "Digital Media"
    ],
    "target_audience": "Entertainment enthusiasts, families, music lovers, content creators",
    "hashtag_strategy": "Mix of trending and branded hashtags",
    "brand_hashtags": ["#CatrackEntertainment", "#HeeroזTV", "#EntertainmentForAll"]
}

# ========================================
# CONTENT SETTINGS
# ========================================

# Content generation parameters
CONTENT_SETTINGS = {
    "default_tone": "engaging",  # Options: professional, casual, engaging, inspiring
    "emoji_usage": True,
    "hashtag_count_fb": 3,  # Fewer hashtags for Facebook
    "hashtag_count_ig": 15,  # More hashtags for Instagram
    "max_caption_length_fb": 500,
    "max_caption_length_ig": 2200,
    "cta_enabled": True,  # Include call-to-action
}

# ========================================
# SCHEDULING SETTINGS
# ========================================

# Optimal posting times (based on entertainment industry standards)
OPTIMAL_POSTING_TIMES = {
    "facebook": [
        time(9, 0),   # 9:00 AM
        time(13, 0),  # 1:00 PM
        time(19, 0),  # 7:00 PM
    ],
    "instagram": [
        time(11, 0),  # 11:00 AM
        time(14, 0),  # 2:00 PM
        time(20, 0),  # 8:00 PM
    ]
}

# Timezone
TIMEZONE = "Africa/Johannesburg"  # Adjust to your timezone

# Auto-post settings
AUTO_POST_ENABLED = False  # Set to True for automatic posting
REQUIRE_APPROVAL = True    # Require manual approval before posting

# ========================================
# ANALYTICS SETTINGS
# ========================================

ANALYTICS_CONFIG = {
    "refresh_interval_hours": 6,  # How often to fetch new analytics
    "metrics_to_track": [
        "likes",
        "comments",
        "shares",
        "reach",
        "engagement_rate",
        "follower_growth"
    ],
    "report_frequency": "weekly",  # Options: daily, weekly, monthly
}

# ========================================
# DATABASE SETTINGS
# ========================================

DATABASE_URL = "sqlite:///catrack_social_media.db"
# For production, consider PostgreSQL:
# DATABASE_URL = "postgresql://user:password@localhost/catrack_social"

# ========================================
# SECURITY SETTINGS
# ========================================

# Flask secret key (generate a random string)
SECRET_KEY = "your-super-secret-key-here-change-this"

# Admin credentials
ADMIN_USERNAME = "admin"
ADMIN_PASSWORD = "change-this-password"  # Use strong password in production

# Enable authentication
REQUIRE_AUTH = True

# ========================================
# APPLICATION SETTINGS
# ========================================

# Flask app settings
DEBUG_MODE = False
HOST = "0.0.0.0"
PORT = 5000

# File upload settings
UPLOAD_FOLDER = "uploads/"
ALLOWED_EXTENSIONS = {"png", "jpg", "jpeg", "gif", "mp4", "mov"}
MAX_FILE_SIZE_MB = 50

# ========================================
# LOGGING
# ========================================

LOGGING_CONFIG = {
    "level": "INFO",  # Options: DEBUG, INFO, WARNING, ERROR
    "log_file": "logs/social_media_manager.log",
    "log_format": "%(asctime)s - %(name)s - %(levelname)s - %(message)s"
}

# ========================================
# FEATURE FLAGS
# ========================================

FEATURES = {
    "ai_content_generation": True,
    "auto_scheduling": True,
    "analytics_dashboard": True,
    "content_library": True,
    "multi_account": False,  # Set True if managing multiple brands
    "image_generation": False,  # AI image generation (requires additional setup)
}
