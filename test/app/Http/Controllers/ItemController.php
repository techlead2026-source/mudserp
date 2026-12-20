<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItemController extends Controller{
    public function index(){
      $this->items();
    }

    // === Category management --------
    public function category(){

      $data['menu'] = "item";
      $data['sub_menu'] = "category";


      return view('backend.items.category', compact("data"));
    }

    // === Category management #END--------

    // === Sub Category management --------
    public function sub_category(){

      $data['menu'] = "item";
      $data['sub_menu'] = "sub_category";


      return view('backend.items.sub_category', compact("data"));
    }

    // === Sub Category management #END --------

    // === Item management --------
    public function items(){

      $data['menu'] = "item";
      $data['sub_menu'] = "item";


      return view('backend.items.items', compact("data"));
    }

    // === Item management #END --------
}
