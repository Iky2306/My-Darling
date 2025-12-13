<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetaPetugasController extends Controller
{
    public function index()
    {
        // Halaman statis, nanti iframe bisa kamu ubah manual dari view-nya
        return view('.pages.landing.peta-petugas');
    }
}
