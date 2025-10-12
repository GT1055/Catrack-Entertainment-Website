"""
Example Usage Script for Catrack Entertainment Social Media Manager
This script demonstrates the basic workflow
"""

import os
from datetime import datetime, timedelta
import pytz

# Import our modules
from ai_content_generator import AIContentGenerator
from scheduler import SocialMediaScheduler
from analytics import SocialMediaAnalytics


def main():
    """Main example workflow"""
    
    print("🎵 Catrack Entertainment - Social Media Manager")
    print("=" * 60)
    print()
    
    # Initialize components
    openai_key = os.environ.get('OPENAI_API_KEY', '')
    
    if not openai_key:
        print("⚠️  Warning: OPENAI_API_KEY not set.")
        print("   Set it with: export OPENAI_API_KEY='your-key-here'")
        print()
        print("   For now, running in demo mode...")
        ai_generator = None
    else:
        ai_generator = AIContentGenerator(api_key=openai_key)
        print("✅ AI Content Generator initialized")
    
    scheduler = SocialMediaScheduler()
    print("✅ Scheduler initialized")
    
    analytics = SocialMediaAnalytics()
    print("✅ Analytics initialized")
    
    print()
    print("-" * 60)
    
    # Example 1: Generate Content
    if ai_generator:
        print("\n📝 EXAMPLE 1: Generating AI Content")
        print("-" * 60)
        
        try:
            result = ai_generator.generate_post(
                content_type="music_release",
                topic="New single 'Afrobeat Vibes' by DJ Talent is out now on all streaming platforms",
                platform="instagram",
                tone="engaging"
            )
            
            print("\n✨ Generated Instagram Post:")
            print(f"Caption: {result['caption']}")
            print(f"Hashtags: {result['hashtags']}")
            
            if result.get('suggestions'):
                print(f"\nSuggestions:")
                for suggestion in result['suggestions']:
                    print(f"  • {suggestion}")
            
        except Exception as e:
            print(f"❌ Error generating content: {e}")
    
    # Example 2: Schedule Posts
    print("\n\n📅 EXAMPLE 2: Scheduling Posts")
    print("-" * 60)
    
    tz = pytz.timezone("Africa/Johannesburg")
    scheduled_time = datetime.now(tz) + timedelta(hours=2)
    
    try:
        result = scheduler.schedule_post(
            platform="instagram",
            content_type="music_release",
            caption="🎵 New music alert! Our latest single is live! Check it out and let us know what you think! 🔥",
            hashtags="#NewMusic #CatrackEntertainment #AfroBeats #MusicLovers",
            scheduled_time=scheduled_time,
            auto_post=False  # Requires manual approval
        )
        
        print(f"✅ Post scheduled successfully!")
        print(f"   Post ID: {result['post_id']}")
        print(f"   Scheduled for: {scheduled_time.strftime('%Y-%m-%d %H:%M %Z')}")
        print(f"   Status: {result['status']}")
        
    except Exception as e:
        print(f"❌ Error scheduling post: {e}")
    
    # Example 3: View Scheduled Posts
    print("\n\n📋 EXAMPLE 3: Viewing Scheduled Posts")
    print("-" * 60)
    
    try:
        posts = scheduler.get_scheduled_posts(status='pending_approval')
        
        print(f"Found {len(posts)} posts pending approval:\n")
        
        for post in posts[:3]:  # Show first 3
            print(f"Post #{post['id']} - {post['platform'].title()}")
            print(f"  Type: {post['content_type']}")
            print(f"  Caption: {post['caption'][:60]}...")
            print(f"  Scheduled: {post['scheduled_time']}")
            print()
        
    except Exception as e:
        print(f"❌ Error fetching posts: {e}")
    
    # Example 4: Analytics Overview
    print("\n📊 EXAMPLE 4: Analytics Overview")
    print("-" * 60)
    
    try:
        # Facebook overview
        fb_stats = analytics.get_platform_overview('facebook', days=7)
        print("\n📘 Facebook (Last 7 Days):")
        print(f"  Posts: {fb_stats['total_posts']}")
        print(f"  Likes: {fb_stats['total_likes']}")
        print(f"  Comments: {fb_stats['total_comments']}")
        print(f"  Engagement Rate: {fb_stats['avg_engagement_rate']}%")
        
        # Instagram overview
        ig_stats = analytics.get_platform_overview('instagram', days=7)
        print("\n📷 Instagram (Last 7 Days):")
        print(f"  Posts: {ig_stats['total_posts']}")
        print(f"  Likes: {ig_stats['total_likes']}")
        print(f"  Comments: {ig_stats['total_comments']}")
        print(f"  Engagement Rate: {ig_stats['avg_engagement_rate']}%")
        
    except Exception as e:
        print(f"❌ Error fetching analytics: {e}")
    
    # Example 5: Generate Weekly Report
    print("\n\n📈 EXAMPLE 5: Weekly Performance Report")
    print("-" * 60)
    
    try:
        report = analytics.generate_weekly_report()
        
        print(f"\nReport Period: {report['start_date']} to {report['end_date']}")
        print(f"\nTotal Activity:")
        print(f"  Facebook: {report['facebook']['total_posts']} posts")
        print(f"  Instagram: {report['instagram']['total_posts']} posts")
        
        if report.get('insights'):
            print(f"\n💡 Key Insights:")
            for insight in report['insights'][:3]:
                print(f"  • {insight}")
        
    except Exception as e:
        print(f"❌ Error generating report: {e}")
    
    # Example 6: Get Optimal Posting Times
    if ai_generator:
        print("\n\n⏰ EXAMPLE 6: Optimal Posting Times")
        print("-" * 60)
        
        try:
            optimal_times = ai_generator.optimize_posting_time(
                content_type="music_release",
                target_audience="general"
            )
            
            print("\nRecommended posting times:")
            print(f"  Facebook: {', '.join(optimal_times['facebook'])}")
            print(f"  Instagram: {', '.join(optimal_times['instagram'])}")
            print(f"\n  Reasoning: {optimal_times['reasoning']}")
            
        except Exception as e:
            print(f"❌ Error getting optimal times: {e}")
    
    # Summary
    print("\n\n" + "=" * 60)
    print("✨ Example workflow completed!")
    print("=" * 60)
    print("\n💡 Next Steps:")
    print("  1. Set up your API keys in config.py")
    print("  2. Start the dashboard: python dashboard.py")
    print("  3. Access at http://localhost:5000")
    print("  4. Begin creating and scheduling content!")
    print("\n📖 See QUICK_START.md for more examples")
    print()


if __name__ == "__main__":
    main()
