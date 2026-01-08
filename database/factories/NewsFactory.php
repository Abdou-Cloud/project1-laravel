<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\News>
 */
class NewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'New Features Released for Enhanced User Experience',
            'Important Security Update: What You Need to Know',
            'Community Spotlight: Meet Our Featured Members',
            'Platform Maintenance Scheduled for Next Week',
            'Partnership Announcement: Expanding Our Services',
            'User Guide: How to Get the Most Out of Our Platform',
            'Upcoming Events: Mark Your Calendar',
            'Success Story: How Our Platform Helped a Local Business',
            'Technical Improvements: Performance Enhancements',
            'Welcome New Team Members: Growing Our Community',
        ];

        $contents = [
            "We're excited to announce several new features that will enhance your experience on our platform. These updates include improved navigation, faster loading times, and new customization options. Our team has been working hard to implement these changes based on your valuable feedback.",
            
            "We take security seriously. This update addresses several important security concerns and includes patches for recently discovered vulnerabilities. We strongly recommend all users review the changes and update their settings accordingly.",
            
            "This month, we're highlighting some of our most active and engaged community members. These individuals have made significant contributions and helped shape our platform into what it is today. Read on to learn more about their stories.",
            
            "To ensure optimal performance, we'll be performing scheduled maintenance on our servers. During this time, some services may be temporarily unavailable. We apologize for any inconvenience and appreciate your patience.",
            
            "We're thrilled to announce a new partnership that will expand our service offerings. This collaboration will bring new opportunities and benefits to our users. Stay tuned for more details in the coming weeks.",
            
            "Whether you're a new user or a long-time member, this comprehensive guide will help you discover all the features our platform has to offer. From basic navigation to advanced settings, we've got you covered.",
            
            "Don't miss out on our upcoming events! We have workshops, webinars, and community meetups scheduled throughout the month. These events are great opportunities to learn, network, and connect with other members.",
            
            "We love hearing success stories from our users. This month, we're sharing how our platform helped a local business grow and reach new customers. Their journey is inspiring and demonstrates the real-world impact of our services.",
            
            "Our technical team has been hard at work improving platform performance. These enhancements include faster page load times, better mobile responsiveness, and more efficient data processing. You should notice a smoother experience across all devices.",
            
            "We're growing! We're pleased to welcome several new team members who bring fresh perspectives and expertise to our organization. Their contributions will help us continue to improve and innovate.",
        ];

        return [
            'title' => fake()->randomElement($titles),
            'image_path' => null,
            'content' => fake()->randomElement($contents) . ' ' . fake()->paragraph(),
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
