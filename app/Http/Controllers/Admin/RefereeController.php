<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RefereeController extends Controller
{
    public function index(Request $request)
    {
        $query = Referee::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($sub) => $sub->where('name', 'like', "%{$search}%"))
                    ->orWhere('numero_licence', 'like', "%{$search}%");
            });
        }

        if ($request->filled('disponible')) {
            $query->where('disponible', $request->disponible === '1');
        }

        $referees = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.referees.index', compact('referees'));
    }

    public function show(Referee $referee)
    {
        $referee->load('user');
        $arbitratedMatches = \App\Models\Matche::where('arbitre_id', $referee->user_id)
            ->with(['equipeDomicile', 'equipeExterieur'])
            ->orderBy('date_match', 'desc')
            ->limit(20)
            ->get();

        return view('admin.referees.show', compact('referee', 'arbitratedMatches'));
    }

    public function edit(Referee $referee)
    {
        $referee->load('user');
        return view('admin.referees.edit', compact('referee'));
    }

    public function update(Request $request, Referee $referee)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $referee->user_id],
            'phone' => ['nullable', 'string', 'max:20'],
            'numero_licence' => ['required', 'string', 'max:255', 'unique:referees,numero_licence,' . $referee->id],
            'niveau' => ['nullable', 'string', 'max:255'],
            'disponible' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $referee) {
            $referee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);

            $referee->update([
                'numero_licence' => $validated['numero_licence'],
                'niveau' => $validated['niveau'] ?? null,
                'disponible' => $validated['disponible'],
            ]);
        });

        return redirect()->route('admin.referees.show', $referee)
            ->with('success', "L'arbitre a été mis à jour avec succès.");
    }

    public function destroy(Referee $referee)
    {
        $referee->delete();

        return redirect()->route('admin.referees.index')
            ->with('success', "L'arbitre a été supprimé avec succès.");
    }

    public function toggleAvailability(Referee $referee)
    {
        $referee->update(['disponible' => !$referee->disponible]);

        $status = $referee->disponible ? 'disponible' : 'indisponible';
        return redirect()->back()->with('success', "L'arbitre est maintenant {$status}.");
    }
}
