"""
Social Media Scheduler for Facebook & Instagram
Handles post scheduling and publishing automation
"""

import sqlite3
from datetime import datetime, timedelta
from typing import Dict, List, Optional
import json
import facebook
from apscheduler.schedulers.background import BackgroundScheduler
from apscheduler.triggers.date import DateTrigger
import pytz


class SocialMediaScheduler:
    """Schedule and manage social media posts"""
    
    def __init__(self, db_path: str = "catrack_social_media.db", timezone: str = "Africa/Johannesburg"):
        self.db_path = db_path
        self.timezone = pytz.timezone(timezone)
        self.scheduler = BackgroundScheduler(timezone=self.timezone)
        self.scheduler.start()
        self._init_database()
    
    def _init_database(self):
        """Initialize SQLite database for storing scheduled posts"""
        conn = sqlite3.connect(self.db_path)
        cursor = conn.cursor()
        
        # Create posts table
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS scheduled_posts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                platform TEXT NOT NULL,
                content_type TEXT NOT NULL,
                caption TEXT NOT NULL,
                hashtags TEXT,
                media_path TEXT,
                scheduled_time TIMESTAMP NOT NULL,
                status TEXT DEFAULT 'scheduled',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                posted_at TIMESTAMP,
                post_id TEXT,
                error_message TEXT,
                engagement_data TEXT
            )
        """)
        
        # Create analytics table
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS post_analytics (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                post_id INTEGER,
                platform TEXT NOT NULL,
                likes INTEGER DEFAULT 0,
                comments INTEGER DEFAULT 0,
                shares INTEGER DEFAULT 0,
                reach INTEGER DEFAULT 0,
                engagement_rate REAL DEFAULT 0.0,
                recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (post_id) REFERENCES scheduled_posts (id)
            )
        """)
        
        conn.commit()
        conn.close()
    
    def schedule_post(
        self,
        platform: str,
        content_type: str,
        caption: str,
        hashtags: str,
        scheduled_time: datetime,
        media_path: Optional[str] = None,
        auto_post: bool = False
    ) -> Dict[str, any]:
        """
        Schedule a post for future publishing
        
        Args:
            platform: 'facebook' or 'instagram'
            content_type: Type of content
            caption: Post caption/text
            hashtags: Hashtags string
            scheduled_time: When to post
            media_path: Path to media file (image/video)
            auto_post: Whether to automatically post or require approval
        
        Returns:
            Dictionary with post_id and status
        """
        
        conn = sqlite3.connect(self.db_path)
        cursor = conn.cursor()
        
        cursor.execute("""
            INSERT INTO scheduled_posts 
            (platform, content_type, caption, hashtags, media_path, scheduled_time, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        """, (
            platform,
            content_type,
            caption,
            hashtags,
            media_path,
            scheduled_time,
            'pending_approval' if not auto_post else 'scheduled'
        ))
        
        post_id = cursor.lastrowid
        conn.commit()
        conn.close()
        
        # Schedule the job if auto_post is enabled
        if auto_post:
            self._schedule_job(post_id, scheduled_time)
        
        return {
            "post_id": post_id,
            "status": "scheduled" if auto_post else "pending_approval",
            "scheduled_time": scheduled_time.isoformat()
        }
    
    def _schedule_job(self, post_id: int, scheduled_time: datetime):
        """Schedule a background job to publish the post"""
        
        job_id = f"post_{post_id}"
        
        self.scheduler.add_job(
            func=self._publish_post,
            trigger=DateTrigger(run_date=scheduled_time),
            id=job_id,
            args=[post_id],
            replace_existing=True
        )
        
        print(f"✅ Scheduled post {post_id} for {scheduled_time}")
    
    def _publish_post(self, post_id: int):
        """Publish a scheduled post"""
        
        # Get post details
        post = self.get_post(post_id)
        
        if not post:
            print(f"❌ Post {post_id} not found")
            return
        
        try:
            platform = post['platform']
            
            if platform == 'facebook':
                result = self._publish_to_facebook(post)
            elif platform == 'instagram':
                result = self._publish_to_instagram(post)
            else:
                raise ValueError(f"Unknown platform: {platform}")
            
            # Update post status
            self._update_post_status(
                post_id=post_id,
                status='published',
                post_id_external=result.get('id'),
                posted_at=datetime.now(self.timezone)
            )
            
            print(f"✅ Published post {post_id} to {platform}")
            
        except Exception as e:
            print(f"❌ Failed to publish post {post_id}: {e}")
            self._update_post_status(
                post_id=post_id,
                status='failed',
                error_message=str(e)
            )
    
    def _publish_to_facebook(self, post: Dict) -> Dict:
        """Publish post to Facebook"""
        # This is a placeholder - implement with actual Facebook SDK
        # You'll need to configure Facebook Graph API credentials
        
        print(f"📘 Publishing to Facebook...")
        print(f"Caption: {post['caption'][:50]}...")
        
        # Example implementation:
        # graph = facebook.GraphAPI(access_token=FB_ACCESS_TOKEN)
        # if post['media_path']:
        #     result = graph.put_photo(image=open(post['media_path'], 'rb'),
        #                            message=post['caption'] + '\n\n' + post['hashtags'])
        # else:
        #     result = graph.put_object(parent_object='me', connection_name='feed',
        #                              message=post['caption'] + '\n\n' + post['hashtags'])
        # return result
        
        return {"id": f"fb_mock_{post['id']}", "status": "success"}
    
    def _publish_to_instagram(self, post: Dict) -> Dict:
        """Publish post to Instagram"""
        # This is a placeholder - implement with Instagram Graph API
        
        print(f"📷 Publishing to Instagram...")
        print(f"Caption: {post['caption'][:50]}...")
        
        # Example implementation using Instagram Graph API:
        # Note: Instagram requires business account and Facebook page connection
        
        return {"id": f"ig_mock_{post['id']}", "status": "success"}
    
    def _update_post_status(
        self,
        post_id: int,
        status: str,
        post_id_external: Optional[str] = None,
        posted_at: Optional[datetime] = None,
        error_message: Optional[str] = None
    ):
        """Update post status in database"""
        
        conn = sqlite3.connect(self.db_path)
        cursor = conn.cursor()
        
        cursor.execute("""
            UPDATE scheduled_posts 
            SET status = ?, post_id = ?, posted_at = ?, error_message = ?
            WHERE id = ?
        """, (status, post_id_external, posted_at, error_message, post_id))
        
        conn.commit()
        conn.close()
    
    def get_post(self, post_id: int) -> Optional[Dict]:
        """Get post details by ID"""
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        cursor.execute("SELECT * FROM scheduled_posts WHERE id = ?", (post_id,))
        row = cursor.fetchone()
        conn.close()
        
        if row:
            return dict(row)
        return None
    
    def get_scheduled_posts(
        self,
        platform: Optional[str] = None,
        status: Optional[str] = None,
        start_date: Optional[datetime] = None,
        end_date: Optional[datetime] = None
    ) -> List[Dict]:
        """Get list of scheduled posts with optional filters"""
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        query = "SELECT * FROM scheduled_posts WHERE 1=1"
        params = []
        
        if platform:
            query += " AND platform = ?"
            params.append(platform)
        
        if status:
            query += " AND status = ?"
            params.append(status)
        
        if start_date:
            query += " AND scheduled_time >= ?"
            params.append(start_date)
        
        if end_date:
            query += " AND scheduled_time <= ?"
            params.append(end_date)
        
        query += " ORDER BY scheduled_time ASC"
        
        cursor.execute(query, params)
        rows = cursor.fetchall()
        conn.close()
        
        return [dict(row) for row in rows]
    
    def approve_post(self, post_id: int) -> bool:
        """Approve a pending post and schedule it"""
        
        post = self.get_post(post_id)
        
        if not post or post['status'] != 'pending_approval':
            return False
        
        # Update status and schedule
        scheduled_time = datetime.fromisoformat(post['scheduled_time'])
        self._update_post_status(post_id, 'scheduled')
        self._schedule_job(post_id, scheduled_time)
        
        return True
    
    def cancel_post(self, post_id: int) -> bool:
        """Cancel a scheduled post"""
        
        post = self.get_post(post_id)
        
        if not post:
            return False
        
        # Remove from scheduler
        job_id = f"post_{post_id}"
        try:
            self.scheduler.remove_job(job_id)
        except:
            pass
        
        # Update status
        self._update_post_status(post_id, 'cancelled')
        
        return True
    
    def get_calendar_view(self, year: int, month: int) -> Dict[str, List[Dict]]:
        """Get calendar view of scheduled posts for a specific month"""
        
        start_date = datetime(year, month, 1, tzinfo=self.timezone)
        if month == 12:
            end_date = datetime(year + 1, 1, 1, tzinfo=self.timezone)
        else:
            end_date = datetime(year, month + 1, 1, tzinfo=self.timezone)
        
        posts = self.get_scheduled_posts(start_date=start_date, end_date=end_date)
        
        # Group by date
        calendar = {}
        for post in posts:
            date_key = post['scheduled_time'][:10]  # YYYY-MM-DD
            if date_key not in calendar:
                calendar[date_key] = []
            calendar[date_key].append(post)
        
        return calendar
    
    def shutdown(self):
        """Shutdown the scheduler"""
        self.scheduler.shutdown()


# Quick test
if __name__ == "__main__":
    print("📅 Social Media Scheduler for Catrack Entertainment\n")
    
    scheduler = SocialMediaScheduler()
    
    # Example: Schedule a test post
    # scheduled_time = datetime.now(pytz.timezone("Africa/Johannesburg")) + timedelta(minutes=5)
    # result = scheduler.schedule_post(
    #     platform="instagram",
    #     content_type="music_release",
    #     caption="New music dropping soon! 🎵",
    #     hashtags="#CatrackEntertainment #NewMusic",
    #     scheduled_time=scheduled_time,
    #     auto_post=False
    # )
    # print(f"Scheduled post: {result}")
    
    print("✅ Scheduler module ready!")
    print("Use SocialMediaScheduler class to manage your posts.")
