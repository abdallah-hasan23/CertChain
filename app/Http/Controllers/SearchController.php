<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return response()->json(['certificates' => [], 'users' => []]);
        }

        $certificates = Certificate::with('student')
            ->whereHas('student', fn($s) => $s->where('name', 'like', "%$q%"))
            ->orWhere('id', 'like', "%$q%")
            ->limit(5)
            ->get(['id', 'student_id', 'degree', 'issued_at', 'status']);

        $users = User::where('name', 'like', "%$q%")
            ->orWhere('email', 'like', "%$q%")
            ->limit(4)
            ->get(['id', 'name', 'email', 'role']);

        return response()->json([
            'certificates' => $certificates,
            'users'        => $users,
        ]);
    }
}
