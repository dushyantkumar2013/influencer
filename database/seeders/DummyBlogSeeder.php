<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Category;
use Carbon\Carbon;

class DummyBlogSeeder extends Seeder
{
    public function run()
    {
        Blog::truncate(); // Clear existing

        // Ensure at least one category exists
        $category = Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'General Tips',
                'slug' => 'general-tips',
                'status' => 'Active',
            ]);
        }

        // We assume an admin or user with ID 1 exists, since author_id is required
        $authorId = 1;

        Blog::create([
            'title' => 'How to Maximize Your Influencer Earnings in 2026',
            'slug' => 'maximize-influencer-earnings-2026',
            'excerpt' => 'Discover the top strategies for negotiating better brand deals and growing your audience.',
            'content' => '<p>Welcome to our comprehensive guide on how to maximize your earnings as a digital creator in 2026. The influencer marketing landscape is evolving rapidly, and staying ahead of the curve is crucial.</p><h3>1. Niche Down</h3><p>Brands are looking for hyper-targeted audiences. Find your specific niche and own it.</p><h3>2. High Quality Content</h3><p>Invest in better lighting, audio, and editing.</p>',
            'status' => 'published',
            'published_at' => Carbon::now(),
            'category_id' => $category->id,
            'author_id' => $authorId
        ]);

        Blog::create([
            'title' => 'Top 5 Brand Campaign Mistakes to Avoid',
            'slug' => 'top-5-brand-campaign-mistakes',
            'excerpt' => 'Are you losing sponsorships? Here are the most common mistakes creators make when pitching to brands.',
            'content' => '<p>Landing a brand deal is great, but executing it flawlessly is what gets you long-term partnerships. Here are the mistakes to avoid:</p><ul><li>Ignoring the creative brief</li><li>Missing deadlines</li><li>Not disclosing sponsorships</li></ul><p>Always overdeliver on value.</p>',
            'status' => 'published',
            'published_at' => Carbon::now()->subDays(2),
            'category_id' => $category->id,
            'author_id' => $authorId
        ]);

        Blog::create([
            'title' => 'The Future of AI in Content Creation',
            'slug' => 'future-of-ai-content-creation',
            'excerpt' => 'How artificial intelligence is changing the way creators edit videos, write scripts, and engage with fans.',
            'content' => '<p>AI is not here to replace creators; it is here to enhance them. From automated video editing to generating ideas, AI tools are the new standard.</p><p>Embrace tools that save you time so you can focus on building relationships with your community.</p>',
            'status' => 'published',
            'published_at' => Carbon::now()->subDays(5),
            'category_id' => $category->id,
            'author_id' => $authorId
        ]);
        
        echo "Successfully added 3 dummy blogs with category_id and author_id.\n";
    }
}
