<?php
namespace App\Http\Controllers;
use App\Models\{StoreProfile,StoreContact,Product,Gallery};
class HomeController extends Controller {public function index(){return view('home',['profile'=>StoreProfile::first(),'contact'=>StoreContact::first(),'products'=>Product::with('category')->where('is_active',true)->latest()->take(8)->get(),'gallery'=>Gallery::latest()->take(6)->get()]);}}
