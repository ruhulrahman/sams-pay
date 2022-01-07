<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
class AgentController extends Controller{

    public function index(Request $req){
        return view('agent.index');
    }

    public function uclan_agent(Request $req){
        return view('agent.uclan_agent');
    }
    
}
