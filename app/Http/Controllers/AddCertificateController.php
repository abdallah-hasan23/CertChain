<?php

namespace App\Http\Controllers;

use App\Models\University;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

class AddCertificateController extends Controller
{
    public function index()
    {
        $universities = University::orderBy('name')->get();

        return view('dashboard.add-certificate', compact('universities'));
    }

    public function qrCode(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'size' => 'nullable|integer|min:100|max:512',
        ]);

        $text = $request->query('text');
        $size = (int) $request->query('size', 250);

        $renderer = new GDLibRenderer($size);
        $writer = new Writer($renderer);
        $image = $writer->writeString($text);

        return response($image, 200)
            ->header('Content-Type', 'image/png');
    }
}
