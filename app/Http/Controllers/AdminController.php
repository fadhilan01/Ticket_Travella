<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function index()
    {
        echo "Halo, Selamat DAtang";
        echo "<h1>" . Auth::user()->name . "</h1>";
        echo "<a href='/logout'> Logoutt >></a>";
    }
    function admin()
    {
        return view('template.layout_admin');
    }
    function customer()
    {
        echo "Halo, Selamat DAtang customer";
        echo "<h1>" . Auth::user()->name . "</h1>";
        echo "<a href='/logout'> Logoutt >></a>";
    }
}
