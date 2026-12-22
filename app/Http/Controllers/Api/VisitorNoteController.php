<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisitorNote;
use App\Support\ActivityNotifier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Calendar notes from visitors to the personal portfolio. Anyone can post one;
 * it goes public only after it is approved in the admin.
 */
class VisitorNoteController extends Controller
{
    /** Public: approved notes, latest per day, from a year back to a year ahead. */
    public function public()
    {
        $notes = VisitorNote::approved()
            ->whereBetween('day', [now()->subYear()->startOfMonth(), now()->addYear()->endOfMonth()])
            ->orderBy('approved_at')
            ->get(['day', 'text', 'color', 'name'])
            ->keyBy(fn ($n) => $n->day->format('Y-m-d'))
            ->map(fn ($n) => ['text' => $n->text, 'color' => $n->color, 'name' => $n->name]);

        return response()->json(['data' => $notes])->header('Cache-Control', 'public, max-age=60');
    }

    /** Public: pin a note. Held for review. */
    public function submit(Request $request)
    {
        // Bots fill the hidden field; pretend it worked.
        if (filled($request->input('website'))) {
            return response()->json(['message' => 'Thanks!'], 202);
        }

        $data = $request->validate([
            'day' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now()->subYear()->toDateString(), 'before_or_equal:'.now()->addYear()->toDateString()],
            'text' => ['required', 'string', 'min:2', 'max:84', 'not_regex:/https?:\/\/|www\.|<[^>]*>/i'],
            'color' => ['nullable', Rule::in(VisitorNote::COLORS)],
            'name' => ['nullable', 'string', 'max:40', 'not_regex:/https?:\/\/|www\.|<[^>]*>/i'],
        ], [
            'text.not_regex' => 'Notes can’t contain links.',
            'name.not_regex' => 'Names can’t contain links.',
        ]);

        $note = VisitorNote::create([
            'day' => $data['day'],
            'text' => trim(preg_replace('/\s+/u', ' ', $data['text'])),
            'color' => $data['color'] ?? 'yellow',
            'name' => isset($data['name']) ? trim($data['name']) : null,
            'ip_hash' => hash_hmac('sha256', (string) $request->ip(), (string) config('app.key')),
        ]);

        ActivityNotifier::notify("📌 New note on the portfolio calendar for {$note->day->format('j M')}: \"{$note->text}\" (approve it in the admin)");

        return response()->json(['message' => 'Thanks! Your note shows once it’s approved.'], 202);
    }

    /** Admin: newest first, pending ones on top. */
    public function index(Request $request)
    {
        $query = VisitorNote::query();
        if ($request->query('status') === 'pending') {
            $query->whereNull('approved_at');
        } elseif ($request->query('status') === 'approved') {
            $query->whereNotNull('approved_at');
        }

        return response()->json(
            $query->orderByRaw('approved_at IS NOT NULL')->latest()->paginate(50)
        );
    }

    public function update(Request $request, VisitorNote $visitorNote)
    {
        $data = $request->validate([
            'approved' => ['required', 'boolean'],
            'text' => ['sometimes', 'string', 'min:2', 'max:84'],
        ]);
        $visitorNote->fill(array_filter(['text' => $data['text'] ?? null]));
        $visitorNote->approved_at = $data['approved'] ? ($visitorNote->approved_at ?? now()) : null;
        $visitorNote->save();

        return response()->json($visitorNote);
    }

    public function destroy(VisitorNote $visitorNote)
    {
        $visitorNote->delete();

        return response()->json(['message' => 'Note deleted.']);
    }
}
