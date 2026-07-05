<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\VerificationLog;
use App\Models\BlockchainRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCertificates = Certificate::count();
        $verified          = Certificate::where('status', 'issued')->count();
        $verifications     = VerificationLog::count();
        $proofRecords      = BlockchainRecord::count();
        $recentCertificates = Certificate::with(['student', 'issuedBy'])
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'totalCertificates',
            'verified',
            'verifications',
            'proofRecords',
            'recentCertificates'
        ));
    }
}
