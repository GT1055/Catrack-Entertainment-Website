"""
Analytics Module for Facebook & Instagram
Track performance metrics and generate insights
"""

import sqlite3
from datetime import datetime, timedelta
from typing import Dict, List, Optional
import json


class SocialMediaAnalytics:
    """Track and analyze social media performance"""
    
    def __init__(self, db_path: str = "catrack_social_media.db"):
        self.db_path = db_path
    
    def record_post_performance(
        self,
        post_id: int,
        platform: str,
        likes: int = 0,
        comments: int = 0,
        shares: int = 0,
        reach: int = 0
    ) -> bool:
        """Record performance metrics for a post"""
        
        engagement_rate = self._calculate_engagement_rate(
            likes=likes,
            comments=comments,
            shares=shares,
            reach=reach
        )
        
        conn = sqlite3.connect(self.db_path)
        cursor = conn.cursor()
        
        cursor.execute("""
            INSERT INTO post_analytics 
            (post_id, platform, likes, comments, shares, reach, engagement_rate)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        """, (post_id, platform, likes, comments, shares, reach, engagement_rate))
        
        conn.commit()
        conn.close()
        
        return True
    
    def _calculate_engagement_rate(
        self,
        likes: int,
        comments: int,
        shares: int,
        reach: int
    ) -> float:
        """Calculate engagement rate percentage"""
        
        if reach == 0:
            return 0.0
        
        total_engagements = likes + (comments * 2) + (shares * 3)  # Weighted
        engagement_rate = (total_engagements / reach) * 100
        
        return round(engagement_rate, 2)
    
    def get_post_performance(self, post_id: int) -> Optional[Dict]:
        """Get performance metrics for a specific post"""
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        cursor.execute("""
            SELECT pa.*, sp.content_type, sp.caption, sp.posted_at
            FROM post_analytics pa
            JOIN scheduled_posts sp ON pa.post_id = sp.id
            WHERE pa.post_id = ?
            ORDER BY pa.recorded_at DESC
            LIMIT 1
        """, (post_id,))
        
        row = cursor.fetchone()
        conn.close()
        
        if row:
            return dict(row)
        return None
    
    def get_platform_overview(
        self,
        platform: str,
        days: int = 30
    ) -> Dict[str, any]:
        """Get overview statistics for a platform"""
        
        start_date = datetime.now() - timedelta(days=days)
        
        conn = sqlite3.connect(self.db_path)
        cursor = conn.cursor()
        
        # Get aggregate metrics
        cursor.execute("""
            SELECT 
                COUNT(DISTINCT pa.post_id) as total_posts,
                SUM(pa.likes) as total_likes,
                SUM(pa.comments) as total_comments,
                SUM(pa.shares) as total_shares,
                SUM(pa.reach) as total_reach,
                AVG(pa.engagement_rate) as avg_engagement_rate
            FROM post_analytics pa
            JOIN scheduled_posts sp ON pa.post_id = sp.id
            WHERE sp.platform = ? 
            AND sp.posted_at >= ?
        """, (platform, start_date))
        
        row = cursor.fetchone()
        
        overview = {
            "platform": platform,
            "period_days": days,
            "total_posts": row[0] or 0,
            "total_likes": row[1] or 0,
            "total_comments": row[2] or 0,
            "total_shares": row[3] or 0,
            "total_reach": row[4] or 0,
            "avg_engagement_rate": round(row[5] or 0, 2)
        }
        
        conn.close()
        
        return overview
    
    def get_top_performing_posts(
        self,
        platform: Optional[str] = None,
        limit: int = 10,
        metric: str = "engagement_rate"
    ) -> List[Dict]:
        """Get top performing posts"""
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        query = """
            SELECT 
                sp.id,
                sp.platform,
                sp.content_type,
                sp.caption,
                sp.posted_at,
                pa.likes,
                pa.comments,
                pa.shares,
                pa.reach,
                pa.engagement_rate
            FROM post_analytics pa
            JOIN scheduled_posts sp ON pa.post_id = sp.id
            WHERE sp.status = 'published'
        """
        
        params = []
        if platform:
            query += " AND sp.platform = ?"
            params.append(platform)
        
        query += f" ORDER BY pa.{metric} DESC LIMIT ?"
        params.append(limit)
        
        cursor.execute(query, params)
        rows = cursor.fetchall()
        conn.close()
        
        return [dict(row) for row in rows]
    
    def get_content_type_performance(
        self,
        platform: Optional[str] = None,
        days: int = 30
    ) -> List[Dict]:
        """Analyze performance by content type"""
        
        start_date = datetime.now() - timedelta(days=days)
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        query = """
            SELECT 
                sp.content_type,
                COUNT(DISTINCT pa.post_id) as post_count,
                AVG(pa.likes) as avg_likes,
                AVG(pa.comments) as avg_comments,
                AVG(pa.shares) as avg_shares,
                AVG(pa.reach) as avg_reach,
                AVG(pa.engagement_rate) as avg_engagement_rate
            FROM post_analytics pa
            JOIN scheduled_posts sp ON pa.post_id = sp.id
            WHERE sp.posted_at >= ?
        """
        
        params = [start_date]
        
        if platform:
            query += " AND sp.platform = ?"
            params.append(platform)
        
        query += " GROUP BY sp.content_type ORDER BY avg_engagement_rate DESC"
        
        cursor.execute(query, params)
        rows = cursor.fetchall()
        conn.close()
        
        results = []
        for row in rows:
            results.append({
                "content_type": row['content_type'],
                "post_count": row['post_count'],
                "avg_likes": round(row['avg_likes'] or 0, 1),
                "avg_comments": round(row['avg_comments'] or 0, 1),
                "avg_shares": round(row['avg_shares'] or 0, 1),
                "avg_reach": round(row['avg_reach'] or 0, 1),
                "avg_engagement_rate": round(row['avg_engagement_rate'] or 0, 2)
            })
        
        return results
    
    def get_posting_time_analysis(
        self,
        platform: str,
        days: int = 30
    ) -> Dict[int, Dict]:
        """Analyze best performing posting times"""
        
        start_date = datetime.now() - timedelta(days=days)
        
        conn = sqlite3.connect(self.db_path)
        conn.row_factory = sqlite3.Row
        cursor = conn.cursor()
        
        cursor.execute("""
            SELECT 
                strftime('%H', sp.posted_at) as hour,
                COUNT(DISTINCT pa.post_id) as post_count,
                AVG(pa.engagement_rate) as avg_engagement_rate,
                AVG(pa.reach) as avg_reach
            FROM post_analytics pa
            JOIN scheduled_posts sp ON pa.post_id = sp.id
            WHERE sp.platform = ?
            AND sp.posted_at >= ?
            GROUP BY hour
            ORDER BY avg_engagement_rate DESC
        """, (platform, start_date))
        
        rows = cursor.fetchall()
        conn.close()
        
        time_analysis = {}
        for row in rows:
            hour = int(row['hour'])
            time_analysis[hour] = {
                "hour": f"{hour:02d}:00",
                "post_count": row['post_count'],
                "avg_engagement_rate": round(row['avg_engagement_rate'] or 0, 2),
                "avg_reach": round(row['avg_reach'] or 0, 1)
            }
        
        return time_analysis
    
    def generate_weekly_report(self) -> Dict[str, any]:
        """Generate weekly performance report"""
        
        start_date = datetime.now() - timedelta(days=7)
        
        report = {
            "period": "Last 7 Days",
            "start_date": start_date.strftime("%Y-%m-%d"),
            "end_date": datetime.now().strftime("%Y-%m-%d"),
            "facebook": self.get_platform_overview("facebook", days=7),
            "instagram": self.get_platform_overview("instagram", days=7),
            "top_posts": self.get_top_performing_posts(limit=5),
            "content_performance": {
                "facebook": self.get_content_type_performance("facebook", days=7),
                "instagram": self.get_content_type_performance("instagram", days=7)
            }
        }
        
        # Calculate insights
        report["insights"] = self._generate_insights(report)
        
        return report
    
    def _generate_insights(self, report: Dict) -> List[str]:
        """Generate actionable insights from report data"""
        
        insights = []
        
        # Compare platform performance
        fb_engagement = report["facebook"]["avg_engagement_rate"]
        ig_engagement = report["instagram"]["avg_engagement_rate"]
        
        if fb_engagement > ig_engagement * 1.2:
            insights.append(f"📘 Facebook posts are performing {((fb_engagement/ig_engagement - 1) * 100):.0f}% better than Instagram. Consider increasing Facebook content.")
        elif ig_engagement > fb_engagement * 1.2:
            insights.append(f"📷 Instagram posts are performing {((ig_engagement/fb_engagement - 1) * 100):.0f}% better than Facebook. Focus more on Instagram content.")
        
        # Content type recommendations
        for platform, content_data in report["content_performance"].items():
            if content_data:
                best_content = max(content_data, key=lambda x: x["avg_engagement_rate"])
                insights.append(
                    f"🎯 On {platform.title()}, '{best_content['content_type']}' posts perform best "
                    f"({best_content['avg_engagement_rate']:.1f}% engagement rate)"
                )
        
        # Posting frequency
        total_posts = report["facebook"]["total_posts"] + report["instagram"]["total_posts"]
        if total_posts < 7:
            insights.append(f"📅 Only {total_posts} posts this week. Consider posting more consistently (aim for 3-5 posts/week per platform).")
        
        return insights
    
    def export_report_json(self, report: Dict, filename: str = "weekly_report.json"):
        """Export report to JSON file"""
        
        with open(filename, 'w') as f:
            json.dump(report, f, indent=2, default=str)
        
        return filename


# Quick test
if __name__ == "__main__":
    print("📊 Social Media Analytics for Catrack Entertainment\n")
    
    analytics = SocialMediaAnalytics()
    
    # Example: Generate a report
    # report = analytics.generate_weekly_report()
    # print(json.dumps(report, indent=2, default=str))
    
    print("✅ Analytics module ready!")
    print("Use SocialMediaAnalytics class to track your performance.")
