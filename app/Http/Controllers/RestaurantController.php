<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = User::with(['tables' => function ($query) {
            $query->where('status', 'active')
                ->with(['menus' => function ($query) {
                    $query->where('status', 'active');
                }]);
        }])->get();

        return Inertia::render('Listing', [
            'restaurants' => $restaurants->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'tables' => $user->tables->map(function ($table) {
                        return [
                            'id' => $table->id,
                            'name' => $table->name,
                            'status' => $table->status,
                            'menus' => $table->menus->map(function ($menu) {
                                return [
                                    'id' => $menu->id,
                                    'name' => $menu->name,
                                    'description' => $menu->description,
                                    'price' => $menu->price,
                                    'status' => $menu->status,
                                    'image' => $menu->image ? asset('storage/' . $menu->image) : null,
                                ];
                            })->toArray(),

                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ]);
    }
}
