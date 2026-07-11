<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        // Ensure primary and footer menus exist
        if ($menus->isEmpty()) {
            Menu::create(['name' => 'Primary Navigation', 'location' => 'primary']);
            Menu::create(['name' => 'Footer Links', 'location' => 'footer']);
            $menus = Menu::all();
        }
        return view('admin.menus.index', compact('menus'));
    }

    public function show(Menu $menu)
    {
        $menus = Menu::all();
        $pages = Page::where('is_active', true)->get();
        $projects = Project::where('status', '!=', 'archived')->get();
        
        $menu->load(['items' => function ($query) {
            $query->orderBy('sort_order');
        }, 'items.children']);

        return view('admin.menus.show', compact('menu', 'menus', 'pages', 'projects'));
    }

    public function updateTree(Request $request, Menu $menu)
    {
        $tree = json_decode($request->tree, true);
        
        if (is_array($tree)) {
            $this->saveMenuTree($tree, null);
        }

        return response()->json(['success' => true]);
    }

    private function saveMenuTree($items, $parentId = null, $sortOrder = 0)
    {
        foreach ($items as $item) {
            MenuItem::where('id', $item['id'])->update([
                'parent_id' => $parentId,
                'sort_order' => $sortOrder
            ]);

            if (isset($item['children']) && is_array($item['children'])) {
                $this->saveMenuTree($item['children'], $item['id'], 0);
            }
            $sortOrder++;
        }
        
        \Illuminate\Support\Facades\Cache::forget('menu_primary');
        \Illuminate\Support\Facades\Cache::forget('menu_footer');
    }

    public function storeItem(Request $request, Menu $menu)
    {
        $request->validate([
            'title' => 'required|string',
            'type' => 'required|string',
            'url' => 'nullable|string'
        ]);

        $menu->allItems()->create([
            'title' => $request->title,
            'type' => $request->type,
            'url' => $request->url,
            'target' => $request->target ?? '_self',
            'sort_order' => $menu->allItems()->count(),
        ]);

        \Illuminate\Support\Facades\Cache::forget('menu_primary');
        \Illuminate\Support\Facades\Cache::forget('menu_footer');

        return redirect()->back()->with('success', 'Menu item added.');
    }

    public function destroyItem(MenuItem $item)
    {
        $item->delete();
        \Illuminate\Support\Facades\Cache::forget('menu_primary');
        \Illuminate\Support\Facades\Cache::forget('menu_footer');
        return redirect()->back()->with('success', 'Menu item deleted.');
    }
}
