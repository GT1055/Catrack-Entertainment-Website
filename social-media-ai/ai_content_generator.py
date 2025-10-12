"""
AI Content Generator for Catrack Entertainment
Generates engaging social media content for Facebook and Instagram
"""

import openai
from typing import Dict, List, Optional
import json


class AIContentGenerator:
    """Generate AI-powered social media content"""
    
    def __init__(self, api_key: str, model: str = "gpt-4-turbo-preview"):
        self.api_key = api_key
        self.model = model
        openai.api_key = api_key
        
        # Brand voice and guidelines for Catrack Entertainment
        self.brand_voice = """
        You are creating social media content for Catrack Entertainment, a digital media company 
        specializing in music production, video content, kids entertainment, and OTT platform services.
        
        Brand Guidelines:
        - Professional yet approachable tone
        - Family-friendly language (suitable for all ages)
        - Enthusiastic about entertainment and creativity
        - Highlight quality, innovation, and artistic excellence
        - Encourage audience engagement and interaction
        - Celebrate artists, creators, and content
        """
    
    def generate_post(
        self,
        content_type: str,
        topic: str,
        platform: str = "instagram",
        tone: str = "engaging",
        include_hashtags: bool = True,
        include_cta: bool = True,
        additional_context: Optional[str] = None
    ) -> Dict[str, str]:
        """
        Generate social media post content
        
        Args:
            content_type: Type of content (music_release, video_promo, artist_spotlight, etc.)
            topic: Main topic or description of the post
            platform: Target platform (facebook or instagram)
            tone: Desired tone (professional, casual, engaging, inspiring)
            include_hashtags: Whether to include hashtags
            include_cta: Whether to include call-to-action
            additional_context: Any additional context for the AI
        
        Returns:
            Dictionary with caption, hashtags, and suggestions
        """
        
        # Adjust parameters based on platform
        max_length = 2200 if platform == "instagram" else 500
        hashtag_count = 15 if platform == "instagram" else 5
        
        prompt = self._build_prompt(
            content_type=content_type,
            topic=topic,
            platform=platform,
            tone=tone,
            include_hashtags=include_hashtags,
            include_cta=include_cta,
            max_length=max_length,
            hashtag_count=hashtag_count,
            additional_context=additional_context
        )
        
        try:
            response = openai.chat.completions.create(
                model=self.model,
                messages=[
                    {"role": "system", "content": self.brand_voice},
                    {"role": "user", "content": prompt}
                ],
                temperature=0.8,  # Slightly creative
                max_tokens=1000
            )
            
            content = response.choices[0].message.content
            parsed_content = self._parse_response(content)
            
            return {
                "caption": parsed_content["caption"],
                "hashtags": parsed_content["hashtags"],
                "platform": platform,
                "content_type": content_type,
                "suggestions": parsed_content.get("suggestions", [])
            }
            
        except Exception as e:
            return {
                "error": f"Failed to generate content: {str(e)}",
                "caption": "",
                "hashtags": []
            }
    
    def _build_prompt(
        self,
        content_type: str,
        topic: str,
        platform: str,
        tone: str,
        include_hashtags: bool,
        include_cta: bool,
        max_length: int,
        hashtag_count: int,
        additional_context: Optional[str]
    ) -> str:
        """Build the prompt for AI generation"""
        
        content_type_guides = {
            "music_release": "Announce new music with excitement. Mention artist, track name, and where to listen.",
            "video_promo": "Promote video content with intrigue. Create curiosity and encourage viewing.",
            "artist_spotlight": "Highlight the artist's talent, achievements, and unique qualities.",
            "kids_content": "Use family-friendly language. Make it fun and engaging for parents and kids.",
            "event_announcement": "Create excitement about the event. Include key details (what, when, where).",
            "behind_scenes": "Share authentic moments. Make audience feel included in the creative process.",
            "company_update": "Professional yet warm. Celebrate milestones and thank the community.",
            "general": "Create engaging content that reflects the Catrack Entertainment brand."
        }
        
        guide = content_type_guides.get(content_type, content_type_guides["general"])
        
        prompt = f"""
Create a {platform} post for Catrack Entertainment.

Content Type: {content_type}
Topic: {topic}
Tone: {tone}
Maximum Length: {max_length} characters

Guidance: {guide}

{"Additional Context: " + additional_context if additional_context else ""}

Requirements:
1. Write an engaging caption (max {max_length} characters)
2. {"Include " + str(hashtag_count) + " relevant hashtags" if include_hashtags else "No hashtags"}
3. {"Add a call-to-action at the end" if include_cta else "No call-to-action needed"}
4. Use 2-3 relevant emojis naturally in the text
5. Make it authentic to Catrack Entertainment's voice

Format your response as:
CAPTION:
[Your caption here]

HASHTAGS:
[List hashtags separated by spaces]

SUGGESTIONS:
[Any additional suggestions for the post]
"""
        
        return prompt
    
    def _parse_response(self, content: str) -> Dict[str, any]:
        """Parse AI response into structured format"""
        
        result = {
            "caption": "",
            "hashtags": "",
            "suggestions": []
        }
        
        # Split by sections
        sections = content.split("\n\n")
        current_section = None
        
        for line in content.split("\n"):
            line = line.strip()
            
            if line.startswith("CAPTION:"):
                current_section = "caption"
                continue
            elif line.startswith("HASHTAGS:"):
                current_section = "hashtags"
                continue
            elif line.startswith("SUGGESTIONS:"):
                current_section = "suggestions"
                continue
            
            if current_section == "caption" and line:
                result["caption"] += line + " "
            elif current_section == "hashtags" and line:
                result["hashtags"] += line + " "
            elif current_section == "suggestions" and line:
                result["suggestions"].append(line)
        
        # Clean up
        result["caption"] = result["caption"].strip()
        result["hashtags"] = result["hashtags"].strip()
        
        return result
    
    def generate_variations(
        self,
        original_caption: str,
        num_variations: int = 3,
        platform: str = "instagram"
    ) -> List[str]:
        """Generate variations of an existing caption"""
        
        prompt = f"""
Create {num_variations} variations of this social media caption for {platform}.
Keep the same core message but vary the wording, structure, and emoji usage.

Original Caption:
{original_caption}

Provide {num_variations} different versions, each on a new line starting with "VERSION X:"
"""
        
        try:
            response = openai.chat.completions.create(
                model=self.model,
                messages=[
                    {"role": "system", "content": self.brand_voice},
                    {"role": "user", "content": prompt}
                ],
                temperature=0.9,  # More creative for variations
                max_tokens=800
            )
            
            content = response.choices[0].message.content
            variations = []
            
            for line in content.split("\n"):
                if line.strip().startswith("VERSION"):
                    variation = line.split(":", 1)[1].strip()
                    variations.append(variation)
            
            return variations
            
        except Exception as e:
            print(f"Error generating variations: {e}")
            return []
    
    def suggest_hashtags(
        self,
        caption: str,
        platform: str = "instagram",
        count: int = 15
    ) -> List[str]:
        """Suggest relevant hashtags for a caption"""
        
        prompt = f"""
Suggest {count} relevant hashtags for this {platform} post.
Include a mix of:
- Popular entertainment industry hashtags
- Content-specific hashtags
- Brand hashtags (#CatrackEntertainment)
- Location-based hashtags if relevant

Caption: {caption}

Provide hashtags as a space-separated list.
"""
        
        try:
            response = openai.chat.completions.create(
                model=self.model,
                messages=[
                    {"role": "user", "content": prompt}
                ],
                temperature=0.7,
                max_tokens=200
            )
            
            hashtags_text = response.choices[0].message.content.strip()
            hashtags = [tag.strip() for tag in hashtags_text.split() if tag.startswith("#")]
            
            return hashtags[:count]
            
        except Exception as e:
            print(f"Error suggesting hashtags: {e}")
            return []
    
    def optimize_posting_time(
        self,
        content_type: str,
        target_audience: str = "general"
    ) -> Dict[str, any]:
        """Suggest optimal posting time based on content type and audience"""
        
        # Predefined optimal times based on entertainment industry research
        optimal_times = {
            "facebook": {
                "music_release": ["09:00", "13:00", "19:00"],
                "video_promo": ["11:00", "15:00", "20:00"],
                "general": ["09:00", "13:00", "19:00"]
            },
            "instagram": {
                "music_release": ["11:00", "14:00", "20:00"],
                "video_promo": ["12:00", "17:00", "21:00"],
                "general": ["11:00", "14:00", "20:00"]
            }
        }
        
        return {
            "facebook": optimal_times["facebook"].get(content_type, optimal_times["facebook"]["general"]),
            "instagram": optimal_times["instagram"].get(content_type, optimal_times["instagram"]["general"]),
            "reasoning": f"Based on typical engagement patterns for {content_type} in the entertainment industry"
        }


# Quick test function
if __name__ == "__main__":
    # Example usage
    print("🤖 AI Content Generator for Catrack Entertainment\n")
    
    # Note: Replace with actual API key from config
    # generator = AIContentGenerator(api_key="your-api-key-here")
    
    # Example generation
    # result = generator.generate_post(
    #     content_type="music_release",
    #     topic="New single 'Summer Vibes' by Artist X now available on all platforms",
    #     platform="instagram",
    #     tone="engaging"
    # )
    
    # print("Generated Caption:")
    # print(result["caption"])
    # print("\nHashtags:")
    # print(result["hashtags"])
    
    print("✅ AI Content Generator module ready!")
    print("Import this module and use AIContentGenerator class in your application.")
