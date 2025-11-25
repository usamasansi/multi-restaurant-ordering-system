<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class RestaurantController extends Controller
{



    public function menus($id = null)
    {
        if ($id) {
            $menus = Menu::where('restaurant_id', $id)->get();
        } else {
            $menus = Menu::all();
        }

        return response()->json($menus);
    }
}
