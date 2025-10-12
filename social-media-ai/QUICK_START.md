# 🚀 Quick Start Guide - Catrack Entertainment Social Media Manager

## ⚡ 5-Minute Setup

### Step 1: Install Dependencies
```bash
cd social-media-ai
pip install -r requirements.txt
```

### Step 2: Set Up Configuration
```bash
# Copy the example config
cp config.example.py config.py

# Edit config.py and add your API keys:
# - OpenAI API key (for AI content generation)
# - Facebook credentials
# - Instagram credentials
```

### Step 3: Set Environment Variables (Alternative)
```bash
export OPENAI_API_KEY="sk-your-key-here"
export ADMIN_USERNAME="admin"
export ADMIN_PASSWORD="your-secure-password"
```

### Step 4: Start the Dashboard
```bash
python dashboard.py
```

Visit: `http://localhost:5000`

---

## 📱 Quick Usage Examples

### 1. Generate AI Content

**Using API:**
```bash
curl -X POST http://localhost:5000/api/generate-content \
  -H "Content-Type: application/json" \
  -d '{
    "content_type": "music_release",
    "topic": "New single Summer Vibes by DJ Sparkle",
    "platform": "instagram",
    "tone": "engaging"
  }'
```

**Using Python:**
```python
from ai_content_generator import AIContentGenerator

generator = AIContentGenerator(api_key="your-openai-key")

result = generator.generate_post(
    content_type="music_release",
    topic="New single Summer Vibes by DJ Sparkle",
    platform="instagram",
    tone="engaging"
)

print(result['caption'])
print(result['hashtags'])
```

### 2. Schedule a Post

**Using API:**
```bash
curl -X POST http://localhost:5000/api/schedule-post \
  -H "Content-Type: application/json" \
  -d '{
    "platform": "instagram",
    "content_type": "music_release",
    "caption": "🎵 New music alert! Check out Summer Vibes by DJ Sparkle",
    "hashtags": "#NewMusic #CatrackEntertainment #SummerVibes",
    "scheduled_time": "2024-10-15T14:00:00",
    "auto_post": false
  }'
```

**Using Python:**
```python
from scheduler import SocialMediaScheduler
from datetime import datetime, timedelta
import pytz

scheduler = SocialMediaScheduler()

scheduled_time = datetime.now(pytz.timezone("Africa/Johannesburg")) + timedelta(hours=2)

result = scheduler.schedule_post(
    platform="instagram",
    content_type="music_release",
    caption="🎵 New music alert! Check out Summer Vibes",
    hashtags="#NewMusic #CatrackEntertainment",
    scheduled_time=scheduled_time,
    auto_post=False  # Requires approval
)

print(f"Post scheduled with ID: {result['post_id']}")
```

### 3. View Analytics

**Using API:**
```bash
# Get weekly report
curl http://localhost:5000/api/analytics/weekly-report

# Get platform overview
curl http://localhost:5000/api/analytics/overview?days=30

# Get top posts
curl http://localhost:5000/api/analytics/top-posts?platform=instagram&limit=5
```

**Using Python:**
```python
from analytics import SocialMediaAnalytics

analytics = SocialMediaAnalytics()

# Generate weekly report
report = analytics.generate_weekly_report()
print(f"Total posts: {report['facebook']['total_posts'] + report['instagram']['total_posts']}")
print(f"Insights: {report['insights']}")

# Get top performing posts
top_posts = analytics.get_top_performing_posts(platform="instagram", limit=5)
for post in top_posts:
    print(f"Post: {post['caption'][:50]}... - Engagement: {post['engagement_rate']}%")
```

---

## 🎯 Common Workflows

### Workflow 1: Create & Schedule Music Release Announcement

```python
from ai_content_generator import AIContentGenerator
from scheduler import SocialMediaScheduler
from datetime import datetime, timedelta
import pytz

# Initialize
generator = AIContentGenerator(api_key="your-key")
scheduler = SocialMediaScheduler()

# 1. Generate content with AI
content = generator.generate_post(
    content_type="music_release",
    topic="New single 'Afro Beats Summer' by Artist X featuring Artist Y",
    platform="instagram",
    tone="engaging"
)

print("Generated Caption:", content['caption'])
print("Hashtags:", content['hashtags'])

# 2. Review and edit if needed
caption = content['caption']  # Edit as needed
hashtags = content['hashtags']

# 3. Schedule for optimal time
scheduled_time = datetime.now(pytz.timezone("Africa/Johannesburg")) + timedelta(hours=3)

result = scheduler.schedule_post(
    platform="instagram",
    content_type="music_release",
    caption=caption,
    hashtags=hashtags,
    scheduled_time=scheduled_time,
    auto_post=False
)

print(f"✅ Post scheduled for {scheduled_time} - Post ID: {result['post_id']}")

# 4. Also schedule for Facebook
fb_content = generator.generate_post(
    content_type="music_release",
    topic="New single 'Afro Beats Summer' by Artist X featuring Artist Y",
    platform="facebook",  # Facebook version
    tone="engaging"
)

scheduler.schedule_post(
    platform="facebook",
    content_type="music_release",
    caption=fb_content['caption'],
    hashtags=fb_content['hashtags'],
    scheduled_time=scheduled_time,
    auto_post=False
)

print("✅ Also scheduled for Facebook!")
```

### Workflow 2: Weekly Content Planning

```python
from ai_content_generator import AIContentGenerator
from scheduler import SocialMediaScheduler
from datetime import datetime, timedelta
import pytz

generator = AIContentGenerator(api_key="your-key")
scheduler = SocialMediaScheduler()
tz = pytz.timezone("Africa/Johannesburg")

# Plan content for the week
content_plan = [
    {"day": 1, "time": "11:00", "type": "music_release", "topic": "New single announcement"},
    {"day": 3, "time": "14:00", "type": "behind_scenes", "topic": "Studio session with Artist X"},
    {"day": 5, "time": "20:00", "type": "artist_spotlight", "topic": "Meet our featured artist"},
]

for plan in content_plan:
    # Calculate scheduled time
    base_time = datetime.now(tz)
    scheduled_time = base_time + timedelta(days=plan['day'])
    hour, minute = map(int, plan['time'].split(':'))
    scheduled_time = scheduled_time.replace(hour=hour, minute=minute, second=0)
    
    # Generate content for both platforms
    for platform in ['instagram', 'facebook']:
        content = generator.generate_post(
            content_type=plan['type'],
            topic=plan['topic'],
            platform=platform,
            tone="engaging"
        )
        
        scheduler.schedule_post(
            platform=platform,
            content_type=plan['type'],
            caption=content['caption'],
            hashtags=content['hashtags'],
            scheduled_time=scheduled_time,
            auto_post=False
        )
        
        print(f"✅ Scheduled {platform} post for {scheduled_time.strftime('%A, %H:%M')}")
```

### Workflow 3: Analyze Performance & Optimize

```python
from analytics import SocialMediaAnalytics

analytics = SocialMediaAnalytics()

# 1. Get weekly report
report = analytics.generate_weekly_report()

print("📊 WEEKLY PERFORMANCE REPORT")
print("=" * 50)
print(f"Facebook: {report['facebook']['total_posts']} posts | Avg Engagement: {report['facebook']['avg_engagement_rate']}%")
print(f"Instagram: {report['instagram']['total_posts']} posts | Avg Engagement: {report['instagram']['avg_engagement_rate']}%")

# 2. Review insights
print("\n💡 INSIGHTS:")
for insight in report['insights']:
    print(f"  • {insight}")

# 3. Check best performing content types
print("\n🎯 TOP CONTENT TYPES:")
for content_type_data in report['content_performance']['instagram']:
    print(f"  • {content_type_data['content_type']}: {content_type_data['avg_engagement_rate']}% engagement")

# 4. Find best posting times
time_analysis = analytics.get_posting_time_analysis('instagram', days=30)
best_times = sorted(time_analysis.items(), key=lambda x: x[1]['avg_engagement_rate'], reverse=True)[:3]

print("\n⏰ BEST POSTING TIMES FOR INSTAGRAM:")
for hour, data in best_times:
    print(f"  • {data['hour']} - {data['avg_engagement_rate']}% engagement rate")
```

---

## 🔧 Troubleshooting

### Issue: "AI generator not configured"
**Solution:** Make sure you've set your OpenAI API key:
```bash
export OPENAI_API_KEY="sk-your-key-here"
```

### Issue: "Database locked"
**Solution:** Only one instance should access the database at a time. Close other instances.

### Issue: Posts not auto-posting
**Solution:** 
1. Check if `auto_post=True` when scheduling
2. Verify Facebook/Instagram credentials in config
3. Check logs for error messages

### Issue: "Invalid credentials"
**Solution:** Update your admin credentials:
```bash
export ADMIN_USERNAME="your-username"
export ADMIN_PASSWORD="your-password"
```

---

## 📈 Best Practices

### Content Creation
- ✅ Use AI to generate initial drafts, then customize
- ✅ Generate variations and pick the best one
- ✅ Keep brand voice consistent across platforms
- ✅ Include strong call-to-actions

### Scheduling
- ✅ Schedule 3-5 posts per week per platform
- ✅ Post at optimal times (11am, 2pm, 8pm)
- ✅ Mix content types (music, video, behind-scenes)
- ✅ Review before auto-posting (set `auto_post=False`)

### Analytics
- ✅ Review weekly reports every Monday
- ✅ Track top performing content types
- ✅ Adjust strategy based on insights
- ✅ Monitor engagement rates over time

---

## 🆘 Need Help?

- 📧 Technical Support: web-support@catrack.com
- 📖 Full Documentation: See README.md
- 💬 Questions: Contact your IT team

---

**Built with ❤️ for Catrack Entertainment** 🎵🎬✨
