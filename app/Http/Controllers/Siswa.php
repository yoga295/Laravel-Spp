<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SppModel;

class Siswa extends Controller
{
    public function index(){
        $pembayaran = SppModel::all();
        $data = [
            'title' => 'Edit Data Spp | Myapp',
            'active' => 'Spp',
            'pembayaran' => SppModel::find($id)
        ];
        return view('pembayaran.index', $data);
    }
}
