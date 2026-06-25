<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function showForm()
    {
        return view('track', ['complaint' => null]);
    }

    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'ticket_number' => ['required', 'string', 'max:32', 'regex:/^[A-Za-z]{2,4}-\d+$/'],
        ], [
            'ticket_number.regex' => 'Use a ticket number like CMP-001.',
        ]);

        $normalized = strtoupper(trim($validated['ticket_number']));

        $complaint = Complaint::query()
            ->whereRaw('UPPER(TRIM(ticket_number)) = ?', [$normalized])
            ->first();

        if ($complaint === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No complaint matches this ticket number.',
                    'errors' => [
                        'ticket_number' => ['No complaint matches this ticket number.'],
                    ],
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'ticket_number' => 'No complaint matches this ticket number.',
                ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'complaint' => [
                    'ticket_number' => $complaint->ticket_number,
                    'title' => $complaint->title,
                    'status' => $complaint->status ?? 'pending',
                    'priority' => $complaint->priority ?? 'medium',
                    'category' => $complaint->category,
                    'created_at' => $complaint->created_at?->format('Y-m-d H:i'),
                ],
            ]);
        }

        return view('track', [
            'complaint' => $complaint,
        ]);
    }
}
