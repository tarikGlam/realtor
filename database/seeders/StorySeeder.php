<?php

namespace Database\Seeders;

use App\Models\Story;
use App\Models\StoryCategory;
use Illuminate\Database\Seeder;

class StorySeeder extends Seeder
{
    public function run(): void
    {
        // ── Categories ──────────────────────────────────────────────
        $categories = [
            'Uncategorized',
            'Design',
            'Factors of Bangladesh Economy',
            'Emerging Chattogram',
        ];

        foreach ($categories as $name) {
            StoryCategory::firstOrCreate(['name' => $name]);
        }

        $uncategorized = StoryCategory::where('name', 'Uncategorized')->first();
        $design        = StoryCategory::where('name', 'Design')->first();
        $economy       = StoryCategory::where('name', 'Factors of Bangladesh Economy')->first();
        $chattogram    = StoryCategory::where('name', 'Emerging Chattogram')->first();

        // ── Stories ─────────────────────────────────────────────────
        $stories = [
            [
                'title'       => 'Chattogram: A city, Emerged from The Mists & Water',
                'category_id' => $chattogram->id,
                'image'       => 'images/story/story-1.png',
                'description' => 'Chattogram, the port city of Bangladesh, has a rich history shaped by its geography, rivers, and the sea. The city emerged from the mists and water to become one of the most vibrant commercial hubs in South Asia.',
            ],
            [
                'title'       => 'Maiden Innovation in Port City- Lavish Lounge in Ranks White Oak',
                'category_id' => $design->id,
                'image'       => 'images/story/story-2.jpg',
                'description' => 'Ranks White Oak introduces a maiden innovation in Chittagong — a lavish lounge experience that redefines luxury living in the port city. A blend of modern aesthetics and timeless comfort.',
            ],
            [
                'title'       => 'ভবনের নানা জায়গা জুড়ে থাকবে মুক্তিযুদ্ধের নানা প্রতিকি অনুষঙ্গ !',
                'category_id' => $design->id,
                'image'       => 'images/story/story-3.jpg',
                'description' => 'এই ভবনটি নির্মাণ করা হয়েছে মুক্তিযুদ্ধের স্মৃতিকে ধারণ করে। ভবনের নানা জায়গায় থাকবে মুক্তিযুদ্ধের নানা প্রতীকী অনুষঙ্গ, যা বাংলাদেশের ইতিহাস ও ঐতিহ্যকে বহন করে চলেছে।',
            ],
            [
                'title'       => 'Budget likely to bring Cloud 9 in the Real Estate - The insight of our CEO, featured in the Daily Star',
                'category_id' => $economy->id,
                'image'       => 'images/story/story-4.jpg',
                'description' => 'The national budget is expected to bring a wave of positivity to the real estate sector. Our CEO shares exclusive insights on the upcoming budget\'s potential impact on Bangladesh\'s property market, as featured in The Daily Star.',
            ],
            [
                'title'       => 'টেকসই গ্রীন স্থাপত্যের খোঁজে!',
                'category_id' => $design->id,
                'image'       => 'images/story/story-5.jpg',
                'description' => 'পরিবেশবান্ধব এবং টেকসই স্থাপত্যের দিকে এগিয়ে যাচ্ছে আধুনিক নির্মাণ শিল্প। গ্রীন বিল্ডিং ধারণাটি কীভাবে ভবিষ্যতের শহরগুলো গড়ে তুলবে, তা নিয়ে একটি গভীর অনুসন্ধান।',
            ],
            [
                'title'       => "Ranks FC awarded as 'Best Business Organisation'",
                'category_id' => $uncategorized->id,
                'image'       => 'images/story/story-6.jpg',
                'description' => "Ranks FC Properties Ltd. has been awarded the prestigious title of 'Best Business Organisation', recognising its outstanding contribution to the real estate industry and commitment to excellence.",
            ],
            [
                'title'       => "Ranks FC holds programme on 'Paving the Way to Green Building' with architects",
                'category_id' => $design->id,
                'image'       => 'images/story/story-7.jpeg',
                'description' => "Ranks FC organised an exclusive programme titled 'Paving the Way to Green Building' in collaboration with leading architects, focusing on sustainable construction practices and green building standards in Bangladesh.",
            ],
            [
                'title'       => 'শহীদদের স্মরণে নির্মিত এই ভবনটির ফ্ল্যাটও হস্তান্তর করা হয় একটি বিশেষ দিনে',
                'category_id' => $uncategorized->id,
                'image'       => 'images/story/story-8.jpg',
                'description' => 'শহীদদের স্মৃতিকে সম্মান জানিয়ে নির্মিত এই বিশেষ ভবনটির ফ্ল্যাটগুলো একটি তাৎপর্যপূর্ণ দিনে হস্তান্তর করা হয়। এই উদ্যোগটি মুক্তিযুদ্ধের প্রতি Ranks FC-এর গভীর শ্রদ্ধার প্রতিফলন।',
            ],
            [
                'title'       => 'আলোঝলমলে চট্টগ্রামের লাইটহাউস - মুনির হাসান',
                'category_id' => $chattogram->id,
                'image'       => 'images/story/story-9.jpg',
                'description' => 'চট্টগ্রামের আলোঝলমলে লাইটহাউস নিয়ে বিখ্যাত লেখক মুনির হাসানের একটি অনবদ্য রচনা। বন্দরনগরীর ইতিহাস, ঐতিহ্য এবং আলোর এক অনন্য আখ্যান।',
            ],
            [
                'title'       => 'From Concrete Jungle to Urban Oasis: Combating Heat Islands with Green Plot Ratio',
                'category_id' => $design->id,
                'image'       => 'images/story/story-10.jpg',
                'description' => 'Urban heat islands are a growing challenge in modern cities. This story explores how implementing Green Plot Ratio can transform concrete jungles into urban oases, creating healthier and more sustainable living environments.',
            ],
        ];

        foreach ($stories as $story) {
            Story::firstOrCreate(
                ['title' => $story['title']],
                $story
            );
        }
    }
}
