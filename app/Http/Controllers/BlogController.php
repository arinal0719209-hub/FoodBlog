<?php
namespace App\Http\Controllers;
use App\Models\Ulasan;

class BlogController extends Controller
{
    public function index()
    {
         $ulasans = Ulasan::latest()->get();

        return view('home', compact('ulasans'));
    }
}