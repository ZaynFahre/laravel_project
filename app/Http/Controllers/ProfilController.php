<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{


 public function profil()
{
   			 $data = [
       			 'nama' => 'Muhammad Zayyan Fahrezi.',
      			  'kelas' => 'XI PPLG 1', 
       			 'sekolah' => 'SMK Klaten'
    				];
    		return view('profil', $data, [
       			'title' => 'Profil'
   			 ]);
}
}