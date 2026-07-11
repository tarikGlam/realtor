<?php

namespace Database\Seeders;

use App\Models\PressMedia;
use App\Models\PressMediaCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PressMediaSeeder extends Seeder
{
    /**
     * Image download helper
     * URL থেকে image download করে public/images/press-media/ তে save করে
     */
    private function downloadImage(string $url, string $filename): ?string
    {
        try {
            $savePath  = public_path('images/press-media');
            if (!file_exists($savePath)) {
                mkdir($savePath, 0755, true);
            }

            $fullPath = $savePath . '/' . $filename;

            // Already downloaded? skip
            if (file_exists($fullPath)) {
                return 'images/press-media/' . $filename;
            }

            $response = Http::timeout(30)->get($url);

            if ($response->successful()) {
                file_put_contents($fullPath, $response->body());
                $this->command->info("✔ Downloaded: {$filename}");
                return 'images/press-media/' . $filename;
            }

            $this->command->warn("✘ Failed: {$url}");
            return null;

        } catch (\Exception $e) {
            $this->command->warn("✘ Error downloading {$filename}: " . $e->getMessage());
            return null;
        }
    }

    public function run(): void
    {
        // ══════════════════════════════════════════
        //  1. CATEGORIES
        // ══════════════════════════════════════════
        $categoryNames = [
            'Events',
            'New Project',
            'Project Inauguration',
            'CSR',
            'Project Handover',
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $cat = PressMediaCategory::firstOrCreate(['name' => $name]);
            $categories[$name] = $cat->id;
        }

        $this->command->info('✔ Categories seeded.');

        // ══════════════════════════════════════════
        //  2. PRESS MEDIA DATA
        //  image URL গুলো Wayback Machine থেকে নেওয়া
        // ══════════════════════════════════════════
        $items = [
            [
                'title'       => "র‍্যাংকস এফসির প্লাটিনাম প্রকল্প 'ওমেরাস'র নির্মাণকাজ শুরু",
                'description' => "নগরের উত্তর খুলশী আবাসিক এলাকার ৫ নম্বর সড়কে ১১ কাঠা জমিতে র‍্যাংকস এফসি প্রপার্টিজ লিমিটেডের অত্যাধুনিক প্লাটিনাম গ্রেডেড সিঙ্গেল ইউনিট অ্যাপার্টমেন্ট প্রকল্প 'ওমেরাস'র নির্মাণকাজ শুরু হয়েছে। বৃহস্পতিবার প্রকল্প এলাকায় ফিতা কেটে এবং গ্রাউন্ড ব্রেকিংয়ের মাধ্যমে এ প্রকল্পের আনুষ্ঠানিক নির্মাণকাজ শুরু হয়। র‍্যাংকস এফসি প্রপার্টিজ লিমিটেডের ব্যবস্থাপনা পরিচালক ফাহিম ফারুক চৌধুরী, সিইও তানভীর শাহরিয়ার রিমন ও বাংলাদেশ পুলিশের এডিশনাল ডিআইজি মোসলেম উদ্দিন এ প্রকল্পের নির্মাণকাজের উদ্বোধন করেন।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681355904.jpg',
                'image_file'  => '1681355904.jpg',
                'category'    => 'New Project',
            ],
            [
                'title'       => "হস্তান্তর হলো র‍্যাংকন প্রপার্টিসের প্রকল্প 'কাসা ক্রাউন'",
                'description' => "র‍্যাংকন প্রপার্টিসের বহুল প্রতীক্ষিত আবাসিক প্রকল্প 'কাসা ক্রাউন' আনুষ্ঠানিকভাবে হস্তান্তর করা হয়েছে। নাসিরাবাদ আবাসিক এলাকায় অবস্থিত এই প্রকল্পটি উচ্চমানের নির্মাণ সামগ্রী ও অত্যাধুনিক সুযোগ সুবিধা সম্বলিত।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1693126327.jpg',
                'image_file'  => '1693126327.jpg',
                'category'    => 'Project Handover',
            ],
            [
                'title'       => "মেহেদীবাগে র‌্যাংকস এফসি'র গ্রিন বিল্ডিং 'হোয়াইট ওক' হস্তান্তর",
                'description' => "চট্টগ্রামের মেহেদীবাগে র‌্যাংকস এফসি প্রপার্টিজ লিমিটেডের গ্রিন বিল্ডিং 'হোয়াইট ওক' আনুষ্ঠানিকভাবে ফ্ল্যাট মালিকদের কাছে হস্তান্তর করা হয়েছে। পরিবেশবান্ধব এই ভবনটি ভার্টিক্যাল গার্ডেন ও সবুজ ছাদসহ নির্মিত হয়েছে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681372123.png',
                'image_file'  => '1681372123.png',
                'category'    => 'Project Handover',
            ],
            [
                'title'       => 'চট্টগ্রামের প্রথম ট্যারেস অ্যাপার্টমেন্ট হস্তান্তর করলো র‍্যাংকস এফসি',
                'description' => "চট্টগ্রামে প্রথমবারের মতো ট্যারেস অ্যাপার্টমেন্ট নির্মাণ করে তা ফ্ল্যাট মালিকদের কাছে হস্তান্তর করল র‍্যাংকস এফসি প্রপার্টিজ লিমিটেড। উন্মুক্ত ছাদ ও প্রশস্ত ব্যালকনি সুবিধা সম্বলিত এই প্রকল্পটি শহরের আবাসন খাতে নতুন মাত্রা যোগ করেছে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681356865.jpg',
                'image_file'  => '1681356865.jpg',
                'category'    => 'Project Handover',
            ],
            [
                'title'       => "রেডি প্রকল্পে ওপেন ডে উদযাপন র‍্যাংকস এফসি'র",
                'description' => "র‍্যাংকস এফসি প্রপার্টিজ লিমিটেড তাদের সম্পন্ন প্রকল্পে ওপেন ডে উদযাপন করেছে। এই আয়োজনে সম্ভাব্য ক্রেতারা সরাসরি প্রকল্প পরিদর্শন করার সুযোগ পান এবং কোম্পানির কর্মকর্তারা বিভিন্ন প্রশ্নের উত্তর দেন।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681356560.jpg',
                'image_file'  => '1681356560.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'ভবনটি যেন ফ্রেশ অক্সিজেন ফ্যাক্টরি!',
                'description' => "র‍্যাংকস এফসির পরিবেশবান্ধব ভবনটি শুধু বাসস্থান নয়, একটি সবুজ আশ্রয়। ভার্টিক্যাল গার্ডেন, ছাদ বাগান ও প্রাকৃতিক আলো-বায়ু চলাচলের সুব্যবস্থা এই ভবনকে একটি তাজা অক্সিজেন কারখানায় পরিণত করেছে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681362084.jpg',
                'image_file'  => '1681362084.jpg',
                'category'    => 'CSR',
            ],
            [
                'title'       => "পাঁচলাইশে র‍্যাংকস এফ সি'র নতুন প্রকল্প জেড কিংসডেল'র চুক্তি স্বাক্ষর",
                'description' => "চট্টগ্রামের পাঁচলাইশ এলাকায় র‍্যাংকস এফসি প্রপার্টিজ লিমিটেডের নতুন আবাসিক প্রকল্প 'জেড কিংসডেল'-এর আনুষ্ঠানিক চুক্তি স্বাক্ষর অনুষ্ঠিত হয়েছে। ভূমি মালিকদের সাথে এই চুক্তির মাধ্যমে প্রকল্পটির কাজ শুরু হবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437265.jpg',
                'image_file'  => '1616437265.jpg',
                'category'    => 'New Project',
            ],
            [
                'title'       => 'চট্টগ্রামে র‍্যাংকস এফসির ওক লাউঞ্জ',
                'description' => "চট্টগ্রামে র‍্যাংকস এফসি প্রপার্টিজ লিমিটেডের 'ওক লাউঞ্জ' উদ্বোধন করা হয়েছে। এই লাউঞ্জটি সম্ভাব্য গ্রাহকদের জন্য একটি আরামদায়ক পরিবেশে প্রকল্প সম্পর্কে বিস্তারিত জানার সুযোগ দেয়।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681361931.jpg',
                'image_file'  => '1681361931.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'Casa Crown construction kicks off at Nasirabad Housing',
                'description' => "Ranks FC Properties Limited has officially commenced construction of its Casa Crown project at Nasirabad Housing Society, Chittagong. The groundbreaking ceremony was attended by senior officials of the company and the landowners.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437449.jpg',
                'image_file'  => '1616437449.jpg',
                'category'    => 'Project Inauguration',
            ],
            [
                'title'       => 'নতুন চ্যালেঞ্জের মুখে সম্ভাবনার আবাসন খাত',
                'description' => "বাংলাদেশের আবাসন খাত বর্তমানে নানা চ্যালেঞ্জের মুখোমুখি হলেও এই খাতের সম্ভাবনা অপরিসীম। নির্মাণ সামগ্রীর মূল্যবৃদ্ধি, ভূমির সীমাবদ্ধতা সত্ত্বেও উদ্যোক্তারা নতুন প্রযুক্তি ও পরিবেশবান্ধব নির্মাণ পদ্ধতি অনুসরণ করে এগিয়ে যাচ্ছেন।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681370784.jpg',
                'image_file'  => '1681370784.jpg',
                'category'    => 'CSR',
            ],
            [
                'title'       => "'Mural 71' unveiled in Chattogram",
                'description' => "A stunning mural titled 'Mural 71' has been unveiled in Chattogram, commemorating Bangladesh's glorious liberation war of 1971. The initiative was taken by Ranks FC Properties Limited as part of their corporate social responsibility program.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681369955.jpg',
                'image_file'  => '1681369955.jpg',
                'category'    => 'CSR',
            ],
            [
                'title'       => 'RFPL Mehfil-E-Iftar held at Chittagong Club Limited',
                'description' => "Ranks FC Properties Limited organized a grand Mehfil-E-Iftar at the prestigious Chittagong Club Limited. The event was attended by clients, business partners, and senior officials of the company in a spirit of togetherness during the holy month of Ramadan.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437038.jpg',
                'image_file'  => '1616437038.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'মেমোরি সেভেন্টি ওয়ানে ইন্টেরিয়র করছে ইনস্পেস',
                'description' => "র‍্যাংকস এফসি প্রপার্টিজ লিমিটেডের 'মেমোরি সেভেন্টি ওয়ান' প্রকল্পে ইন্টেরিয়র ডিজাইনের কাজ করছে বিখ্যাত ইন্টেরিয়র ফার্ম ইনস্পেস। উচ্চমানের নকশা ও আধুনিক উপকরণ ব্যবহার করে অ্যাপার্টমেন্টগুলো সজ্জিত করা হচ্ছে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681370100.jpg',
                'image_file'  => '1681370100.jpg',
                'category'    => 'Project Inauguration',
            ],
            [
                'title'       => 'Doctors-Ranks FC Cup Golf Tournament',
                'description' => "The Doctors-Ranks FC Cup Golf Tournament was held at the prestigious Bhatiary Golf & Country Club in Chittagong. The event was jointly organized by the medical community and Ranks FC Properties Limited, fostering a spirit of sportsmanship and camaraderie.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437518.jpg',
                'image_file'  => '1616437518.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'Lanka Bangla signs MOU with Ranks FC',
                'description' => "LankaBangla Finance Limited has signed a Memorandum of Understanding (MOU) with Ranks FC Properties Limited. Under this agreement, LankaBangla will provide home loan facilities to the buyers of Ranks FC's residential projects at competitive interest rates.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437548.jpg',
                'image_file'  => '1616437548.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'র‍্যাংকস এফসি-আইপিডিসি চুক্তি স্বাক্ষর',
                'description' => "র‍্যাংকস এফসি প্রপার্টিজ লিমিটেড এবং আইপিডিসি ফাইন্যান্স লিমিটেডের মধ্যে একটি চুক্তি স্বাক্ষরিত হয়েছে। এই চুক্তির আওতায় আইপিডিসি র‍্যাংকস এফসির প্রকল্পের ক্রেতাদের সহজ শর্তে হোম লোন সুবিধা প্রদান করবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437580.jpg',
                'image_file'  => '1616437580.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => "র‌্যাংকস এফসি-এমটিবি'র চুক্তি সই",
                'description' => "র‌্যাংকস এফসি প্রপার্টিজ লিমিটেড ও মিউচুয়াল ট্রাস্ট ব্যাংক (এমটিবি)-এর মধ্যে একটি সমঝোতা চুক্তি স্বাক্ষরিত হয়েছে। এই চুক্তির মাধ্যমে এমটিবি র‌্যাংকস এফসির প্রকল্পের ফ্ল্যাট ক্রেতাদের বিশেষ সুবিধায় হোম লোন প্রদান করবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437632.jpg',
                'image_file'  => '1616437632.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => "র‌্যাংকস এফসি প্রপার্টিজের 'অটাম ফেস্ট' শুরু",
                'description' => "র‌্যাংকস এফসি প্রপার্টিজ লিমিটেড তাদের বার্ষিক 'অটাম ফেস্ট' উৎসব শুরু করেছে। এই উৎসবে বিশেষ মূল্যছাড় ও আকর্ষণীয় অফারে ফ্ল্যাট বুকিং দেওয়ার সুযোগ রয়েছে। উৎসবটিতে সাংস্কৃতিক অনুষ্ঠান ও বিভিন্ন আয়োজনও ছিল।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437694.jpg',
                'image_file'  => '1616437694.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'Budget likely to bring Cloud 9 in the Real Estate - The insight of our CEO, featured in the Daily Star',
                'description' => "Ranks FC Properties Limited CEO Tanvir Shahriar Rimon shared his valuable insights on the national budget and its potential impact on the real estate sector in an exclusive interview featured in the Daily Star, one of Bangladesh's leading English-language newspapers.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1616437800.png',
                'image_file'  => '1616437800.png',
                'category'    => 'CSR',
            ],
            [
                'title'       => 'আরএফপিএল কুইন্সপার্ক প্রকল্পের চুক্তি সই',
                'description' => "র‍্যাংকস এফসি প্রপার্টিজ লিমিটেড তাদের নতুন প্রকল্প 'কুইন্সপার্ক'-এর জন্য ভূমি মালিকদের সাথে আনুষ্ঠানিক চুক্তি স্বাক্ষর করেছে। প্রকল্পটিতে আধুনিক সব সুযোগ-সুবিধা থাকবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1650776887.jpg',
                'image_file'  => '1650776887.jpg',
                'category'    => 'New Project',
            ],
            [
                'title'       => 'Ranks FC Handed Over Serendipity at Khulshi',
                'description' => "Ranks FC Properties Limited has successfully handed over its premium residential project 'Serendipity' located at the prestigious Khulshi area of Chittagong. The project features luxurious apartments with world-class amenities and modern architecture.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1650875187.jpg',
                'image_file'  => '1650875187.jpg',
                'category'    => 'Project Handover',
            ],
            [
                'title'       => 'ভার্টিক্যাল গার্ডেন নিয়ে র‍্যাংকস এফসি',
                'description' => "পরিবেশবান্ধব নির্মাণে অগ্রগামী র‍্যাংকস এফসি প্রপার্টিজ লিমিটেড তাদের প্রকল্পে ভার্টিক্যাল গার্ডেন সংযুক্ত করেছে। এই উদ্ভাবনী পদক্ষেপ শহরের ভবনগুলোতে সবুজের ছোঁয়া এনে পরিবেশ দূষণ কমাতে সহায়তা করছে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681361488.jpg',
                'image_file'  => '1681361488.jpg',
                'category'    => 'CSR',
            ],
            [
                'title'       => "লালখান বাজারে র‌্যাংকস এফসির প্রথম প্রকল্প 'রোজউড'",
                'description' => "চট্টগ্রামের লালখান বাজার এলাকায় র‌্যাংকস এফসি প্রপার্টিজ লিমিটেডের প্রথম প্রকল্প 'রোজউড' আনুষ্ঠানিকভাবে উদ্বোধন হয়েছে। প্রকল্পটি এই এলাকার আবাসন চাহিদা পূরণে গুরুত্বপূর্ণ ভূমিকা রাখবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681361624.jpg',
                'image_file'  => '1681361624.jpg',
                'category'    => 'New Project',
            ],
            [
                'title'       => "পাঁচলাইশে চালু হলো র‌্যাংকস এফসি'র পার্ক লাউঞ্জ",
                'description' => "চট্টগ্রামের পাঁচলাইশ এলাকায় র‌্যাংকস এফসি প্রপার্টিজ লিমিটেডের নতুন 'পার্ক লাউঞ্জ' চালু হয়েছে। এই লাউঞ্জটি প্রকল্প সংশ্লিষ্ট গ্রাহকদের সেবা প্রদানের পাশাপাশি একটি আধুনিক মিলনায়তন হিসেবেও কাজ করবে।",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681367749.jpg',
                'image_file'  => '1681367749.jpg',
                'category'    => 'Events',
            ],
            [
                'title'       => 'Ranks FC signs agreement with landowners for housing project in Chattogram',
                'description' => "Ranks FC Properties Limited has signed a land development agreement with local landowners for a new housing project in Chattogram. The signing ceremony was held at the company's head office and was attended by senior management and the landowners.",
                'image_url'   => 'https://web.archive.org/web/20260216074424im_/https://www.ranconfc.com/public/frontend/images/news/small/1681370641.jpg',
                'image_file'  => '1681370641.jpg',
                'category'    => 'New Project',
            ],
        ];

        // ══════════════════════════════════════════
        //  3. IMAGE DOWNLOAD & DB INSERT
        // ══════════════════════════════════════════
        $this->command->info('Starting image downloads...');

        foreach ($items as $item) {
            // Already exists? skip
            if (PressMedia::where('title', $item['title'])->exists()) {
                $this->command->warn("⟳ Skipped (already exists): {$item['title']}");
                continue;
            }

            // Download image
            $imagePath = $this->downloadImage($item['image_url'], $item['image_file']);

            PressMedia::create([
                'title'       => $item['title'],
                'description' => $item['description'],
                'image'       => $imagePath ?? null,
                'category_id' => $categories[$item['category']],
            ]);

            $this->command->info("✔ Saved: {$item['title']}");
        }

        $this->command->info('');
        $this->command->info('✅ PressMedia seeding complete!');
    }
}
