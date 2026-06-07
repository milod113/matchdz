<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = MatchReport::with(['team', 'match.equipeDomicile', 'match.equipeExterieur', 'referee']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('team', fn($q) => $q->where('nom_equipe', 'like', "%{$search}%"));
        }

        if ($request->filled('min_note')) {
            $query->where('note_moyenne', '>=', $request->min_note);
        }

        if ($request->filled('max_note')) {
            $query->where('note_moyenne', '<=', $request->max_note);
        }

        $reports = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(MatchReport $report)
    {
        $report->load(['team', 'match.equipeDomicile', 'match.equipeExterieur', 'referee']);

        return view('admin.reports.show', compact('report'));
    }
}
