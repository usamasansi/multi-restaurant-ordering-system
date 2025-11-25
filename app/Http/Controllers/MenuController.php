<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Table;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\MenuRequest;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::where('restaurant_id', Auth::id())->with('table')->get();
        $tables = Table::where('restaurant_id', Auth::id())->where('status', 'active')->get();
        $username =  Auth::user()->name;

        return Inertia::render('Menus/Index', [
            'menus' => $menus,
            'tables' => $tables,
            'username' => $username
        ]);
    }

    public function store(MenuRequest $request)
    {
        $validated = $request->validated();

        $table = Table::where('id', $validated['table_id'])
            ->where('restaurant_id', Auth::id())
            ->firstOrFail();

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('menus', 'public')
            : null;

        Menu::create([
            'restaurant_id' => Auth::id(),
            'table_id' => $table->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu created successfully!');
    }

    public function edit(Menu $menu)
    {
        $this->authorizeAccess($menu);

        $tables = Table::where('restaurant_id', Auth::id())->get();

        return Inertia::render('Menus/Edit', [
            'menu' => $menu,
            'tables' => $tables
        ]);
    }

    public function update(MenuRequest $request, Menu $menu)
    {
        $this->authorizeAccess($menu);

        $validated = $request->validated();

        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('menus.index')->with('success', 'Menu updated successfully!');
    }

    public function publicListing()
    {
        $restaurants = \App\Models\Restaurant::with(['tables.menus' => function ($q) {
            $q->where('status', 'active');
        }])->get();

        return Inertia::render('Listing', ['restaurants' => $restaurants]);
    }

    private function authorizeAccess(Menu $menu)
    {
        if ($menu->restaurant_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
