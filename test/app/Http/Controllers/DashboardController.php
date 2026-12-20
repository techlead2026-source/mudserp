<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller{
    public function index(){
      $this->dashboard();
    }

    public function dashboard(){

      $data['menu'] = "dashboard";
      $data['sub_menu'] = "";


      return view('backend/dashboard', compact("data"));
    }
}
