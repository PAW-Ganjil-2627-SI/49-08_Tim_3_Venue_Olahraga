<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $stats = null;
        $terbaru = collect();

        if ($user->isAdmin()) {
            $stats = [
                'total' => Pelanggan::count(),
                'admin' => Pelanggan::where('role', 'admin')->count(),
                'level' => Pelanggan::selectRaw('level_member, COUNT(*) as total')
                    ->groupBy('level_member')
                    ->pluck('total', 'level_member'),
            ];
            $terbaru = Pelanggan::orderByDesc('id')->take(5)->get();
        }

        return view('dashboard', compact('user', 'stats', 'terbaru'));
    }
}