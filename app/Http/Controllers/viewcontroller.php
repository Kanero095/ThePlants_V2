<?php

namespace App\Http\Controllers;

use App\Models\DataPlant;
use Illuminate\Http\Request;

class viewcontroller extends Controller
{
    public function home()
    {
        $tanaman = DataPlant::latest();
        return view('home', ['tanaman'=>$tanaman->paginate(4)]);
    }

    public function index_plant()
    {
        $totaldata = DataPlant::all()->count();
        $tanaman = DataPlant::latest();
        return view('plant',['tanaman' => $tanaman->paginate(20), 'totaldata' => $totaldata]);
    }

    public function preserve(){
        return view('preserve-plant');
    }

    public function about()
    {
        return view('about');
    }
}
