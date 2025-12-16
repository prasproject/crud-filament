<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class LandingController extends Controller
{
   //
   public function index()
   {
       // mengambil data barang dari database 1 item
    //    $barangs = Barang::limit(1)->get();

       // mengambil semua data barang
       $barangs = Barang::all();

       // mengambil kode_barang F-001   
      //  $barangs = Barang:: where('kode_barang', 'F-001')->get();

       //return json api
         return response()->json($barangs);

      //  return view('welcome', compact('barangs'));
   }
}
