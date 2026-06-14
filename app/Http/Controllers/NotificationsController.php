<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\VerificationLog;

class NotificationsController extends Controller
{
    public function index()
    {
        $notifications = collect();

        // إذا كان المستخدم admin يمكنه رؤية طلبات تفعيل الـ verifier
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';


        // Recent certificates issued
        Certificate::with('student')
            ->latest()
            ->limit(5)
            ->get()
            ->each(function ($cert) use (&$notifications) {
                $notifications->push([
                    'type'  => 'certificate',
                    'title' => 'Certificate Issued',
                    'body'  => ($cert->student->name ?? 'Unknown') . ' — ' . ($cert->degree ?? ''),
                    'time'  => $cert->created_at->diffForHumans(),
                    'read'  => $cert->created_at->lt(now()->subHours(2)),
                ]);
            });

        // Recent verifications
        VerificationLog::latest()
            ->limit(5)
            ->get()
            ->each(function ($log) use (&$notifications) {
                $notifications->push([
                    'type'  => 'verification',
                    'title' => 'Certificate Verified',
                    'body'  => 'ID: ' . ($log->certificate_id ?? 'N/A') . ' — ' . ($log->ip_address ?? ''),
                    'time'  => $log->created_at->diffForHumans(),
                    'read'  => $log->created_at->lt(now()->subHours(1)),
                ]);
            });

        $sorted = $notifications->sortByDesc(fn($n) => $n['read'] ? 0 : 1)->values();

        // Role requests (admin notifications)
        $roleNotifications = collect();
        if ($isAdmin) {
            $roleNotifications = \App\Models\RoleRequest::query()
                ->where('status', 'pending')
                ->latest()
                ->limit(10)
                ->with('user')
                ->get()
                ->map(function ($r) {
                    return [
                        'type' => 'role_request',
                        'title' => 'New verifier request',
                        'body'  => ($r->user->name ?? 'Unknown') . ' — ' . ($r->user->email ?? ''),
                        'time'  => $r->created_at?->diffForHumans() ?? '',
                        'read'  => false,
                        'request_id' => $r->id,
                    ];
                });
        }

        $merged = $sorted->concat($roleNotifications)
            ->sortByDesc(fn($n) => $n['read'] ? 1 : 0)
            ->values();


        return response()->json([
            'notifications' => $merged,
            'unread_count'  => $merged->where('read', false)->count(),
        ]);

    }

    public function markAllRead()
    {
        return response()->json(['ok' => true]);
    }
}
