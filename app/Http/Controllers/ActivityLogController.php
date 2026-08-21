<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('action', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->limit(50)->get();

        if ($request->ajax()) {
            return response()->json($logs->map(function ($log) {
                return $this->formatLogRow($log);
            })->values());
        }

        return view('activity-logs.index', compact('logs'));
    }

    public function data(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->has('search') && $request->input('search.value')) {
            $searchValue = $request->input('search.value');
            $query->whereHas('user', function ($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%");
            })->orWhere('action', 'like', "%{$searchValue}%")
                ->orWhere('description', 'like', "%{$searchValue}%");
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $totalRecords = ActivityLog::count();
        $filteredRecords = $query->count();

        if ($request->has('order')) {
            $orderColumnIndex = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir');

            $columns = [null, 'created_at', null, 'action', null];
            $orderColumn = $columns[$orderColumnIndex] ?? null;

            if ($orderColumn) {
                $query->orderBy($orderColumn, $orderDirection);
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        if ($request->has('start') && $request->input('length') != -1) {
            $query->skip($request->input('start'))->take($request->input('length'));
        }

        $logs = $query->get();

        $data = [];
        foreach ($logs as $log) {
            $data[] = $this->formatLogRow($log);
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    private function formatLogRow(ActivityLog $log): array
    {
        $actionBadge = match ($log->action) {
            'login' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-blue-100 text-blue-700"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Login</span>',
            'logout' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-gray-100 text-gray-600"><span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Logout</span>',
            'failed_login' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-red-100 text-red-700"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Login Gagal</span>',
            default => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-purple-100 text-purple-700"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>'.e($log->action).'</span>',
        };

        $browser = $this->parseUserAgent($log->user_agent);
        $time = $log->created_at?->format('d M Y H:i:s') ?? '-';

        return [
            '<div class="text-xs font-bold text-gray-900">'.$time.'</div>',
            '<div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0 font-bold text-xs">'.mb_substr($log->user?->name ?? '?', 0, 1).'</div>
                <div>
                    <div class="text-xs font-bold text-gray-900">'.e($log->user?->name ?? 'Unknown').'</div>
                    <div class="text-[10px] font-bold text-gray-400">'.e($log->user?->email ?? '').'</div>
                </div>
            </div>',
            $actionBadge,
            '<div class="text-[11px] font-bold text-gray-500">'.e($browser).'</div>',
            '<div class="text-[11px] font-bold text-gray-400 font-mono">'.e($log->ip_address ?? '-').'</div>',
        ];
    }

    private function parseUserAgent(?string $ua): string
    {
        if (! $ua) {
            return '-';
        }

        $browser = 'Browser Lain';
        if (str_contains($ua, 'Edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($ua, 'Chrome/') && ! str_contains($ua, 'Edg/')) {
            $browser = 'Chrome';
        } elseif (str_contains($ua, 'Firefox/')) {
            $browser = 'Firefox';
        } elseif (str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome/')) {
            $browser = 'Safari';
        }

        $os = 'OS Lain';
        if (str_contains($ua, 'Windows')) {
            $os = 'Windows';
        } elseif (str_contains($ua, 'Android')) {
            $os = 'Android';
        } elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) {
            $os = 'iOS';
        } elseif (str_contains($ua, 'Mac OS X')) {
            $os = 'macOS';
        } elseif (str_contains($ua, 'Linux')) {
            $os = 'Linux';
        }

        return $browser.' / '.$os;
    }
}
