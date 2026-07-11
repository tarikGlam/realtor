<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\PageBlock;
use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageBuilderController extends Controller
{
    public function index(Page $page, ThemeManager $themeManager)
    {
        $page->load(['blocks' => function ($query) {
            $query->orderBy('page_blocks.sort_order');
        }]);

        $themeConfig = $themeManager->getActiveThemeConfig();
        $availableBlocks = $themeConfig['supported_blocks'] ?? ['HeroSlider', 'FeaturedProjects', 'Testimonials', 'Gallery'];

        return view('admin.pages.builder', compact('page', 'availableBlocks'));
    }

    public function storeBlock(Request $request, Page $page)
    {
        $request->validate([
            'type' => 'required|string',
            'name' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request, $page) {
            
            // Generate a default template based on block type
            $defaultContent = [];
            switch($request->type) {
                case 'HeroSlider':
                    $defaultContent = ['slides' => [['title' => 'Title', 'subtitle' => 'Subtitle', 'image_id' => null, 'button_text' => 'Click Here', 'button_url' => '/']]];
                    break;
                case 'FeaturedProjects':
                    $defaultContent = ['heading' => 'Featured Projects', 'project_ids' => []];
                    break;
                case 'About':
                    $defaultContent = ['heading' => 'About Us', 'description' => 'Write about your company here.', 'image_id' => null];
                    break;
                case 'Statistics':
                    $defaultContent = ['heading' => 'Our Numbers', 'stats' => [['number' => '100+', 'label' => 'Projects Completed']]];
                    break;
                case 'Amenities':
                    $defaultContent = ['heading' => 'World Class Amenities', 'amenities' => [['title' => 'Pool', 'icon' => 'fa-swimmer']]];
                    break;
                case 'Testimonials':
                    $defaultContent = ['heading' => 'What Clients Say', 'testimonials' => [['name' => 'John Doe', 'quote' => 'Great work!']]];
                    break;
                case 'LatestNews':
                    $defaultContent = ['heading' => 'Latest News', 'count' => 3];
                    break;
                case 'ConstructionUpdates':
                    $defaultContent = ['heading' => 'Construction Updates', 'count' => 4];
                    break;
                case 'Cta':
                    $defaultContent = ['heading' => 'Ready to start?', 'button_text' => 'Contact Us', 'button_url' => '/contact'];
                    break;
                case 'ContactForm':
                    $defaultContent = ['heading' => 'Get in Touch', 'form_id' => null];
                    break;
            }

            $block = ContentBlock::create([
                'type' => $request->type,
                'name' => $request->name ?? $request->type . ' Block',
                'content' => $defaultContent,
                'settings' => ['bg_color' => '#ffffff', 'text_color' => '#333333']
            ]);

            $sortOrder = $page->blocks()->count();

            $page->blocks()->attach($block->id, [
                'sort_order' => $sortOrder
            ]);
        });

        return redirect()->back()->with('success', 'Block added successfully.');
    }

    public function updateBlock(Request $request, Page $page, ContentBlock $block)
    {
        // Parse content and settings as JSON
        $contentStr = $request->input('content');
        $settingsStr = $request->input('settings');
        
        $content = $contentStr ? json_decode($contentStr, true) : [];
        $settings = $settingsStr ? json_decode($settingsStr, true) : [];
        
        // If json_decode failed, it returns null. We want to fallback to array or throw validation error.
        // For simplicity, we just save what we could parse, though front-end JS will validate it first.
        $content = is_array($content) ? $content : [];
        $settings = is_array($settings) ? $settings : [];

        $block->update([
            'content' => $content,
            'settings' => $settings,
            'is_active' => $request->has('is_active')
        ]);

        return redirect()->back()->with('success', 'Block updated successfully.');
    }

    public function updateOrder(Request $request, Page $page)
    {
        $order = json_decode($request->order, true);
        
        if (is_array($order)) {
            foreach ($order as $index => $blockId) {
                // Update pivot
                DB::table('page_blocks')
                    ->where('page_id', $page->id)
                    ->where('content_block_id', $blockId)
                    ->update(['sort_order' => $index]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function destroyBlock(Page $page, ContentBlock $block)
    {
        $page->blocks()->detach($block->id);
        
        // Optionally delete the block itself if it is not used by any other page
        if (!DB::table('page_blocks')->where('content_block_id', $block->id)->exists()) {
            $block->delete();
        }

        return redirect()->back()->with('success', 'Block removed from page.');
    }
}
