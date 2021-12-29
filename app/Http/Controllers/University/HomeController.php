<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller{

    public function index(){

        $data=[];

        return view('university.home.index', $data);

    }

    public function uni_uclan(){

        $data=[];

        return view('university.home.uni_uclan', $data);

    }
    
}
