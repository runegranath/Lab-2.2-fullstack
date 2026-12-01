<?php

namespace App\Http\Controllers;

use App\Models\Discgolf;
use Illuminate\Http\Request;

class DiscgolfController extends Controller
{
    /**
     * GET /api/discs - Hämtar alla discar i tabellen
     */
    public function index()
    {
        return response()->json(Discgolf::all(), 200);
    }

    /**
     * POST /api/discs - Validerar och sparar en ny disc
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'speed' => 'required|integer|min:1|max:15',
            'in_bag' => 'required|boolean',
        ]);

        $disc = Discgolf::create($validated);

        return response()->json($disc, 201);
    }

    /**
     * GET /api/discs/{id} - Hämtar en specifik disc utifrån id
     */
    public function show(string $id)
    {
        $disc = Discgolf::find($id);

        if (!$disc) {
            return response()->json(['message' => 'Discen hittades inte'], 404);
        }

        return response()->json($disc, 200);
    }

    /**
     * PUT /api/discs/{id} - Validerar och uppdaterar en befintlig disc
     */
    public function update(Request $request, string $id)
    {
        $disc = Discgolf::find($id);

        if (!$disc) {
            return response()->json(['message' => 'Discen hittades inte'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'speed' => 'required|integer|min:1|max:15',
            'in_bag' => 'required|boolean',
        ]);

        $disc->update($validated);

        return response()->json($disc, 200);
    }

    /**
     * DELETE /api/discs/{id} - Raderar en disc utifrån id
     */
    public function destroy(string $id)
    {
        $disc = Discgolf::find($id);

        if (!$disc) {
            return response()->json(['message' => 'Discen hittades inte'], 404);
        }

        $disc->delete();

        return response()->json(['message' => 'Discen har raderats'], 200);
    }
}
