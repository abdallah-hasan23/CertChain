<?php

namespace App\Http\Controllers;

use App\Models\University;

class AddCertificateController extends Controller
{
    public function index()
    {
        $universities = University::orderBy('name')->get();

        return view('add-certificate', compact('universities'));
    }
}
