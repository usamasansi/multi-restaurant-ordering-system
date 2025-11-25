<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GroupRouteCont extends Controller
{
    function show()
    {
        return view('GroupRoute');
    }
    function abouut()
    {
        return view('home');
    }
    function aboot()
    {
        return view("userform");
    }
    function aboout($name)
    {
        return $name;
    }
}
