<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PersonalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Every query is limited to the signed-in user: for anyone else the document does not exist. */
class PersonalDocumentController extends Controller
{
    public function index(Request $request)
    {
        return $this->mine($request)->orderBy('position')->get()->map(fn ($d) => $this->payload($d));
    }

    /**
     * The content comes as a JSON string, so that the middleware that trims input
     * and turns empty strings into null leaves it as it was written.
     */
    public function update(Request $request, string $slug)
    {
        $data = $request->validate([
            'version' => 'required|integer|min:1',
            'content' => 'required|string|max:'.PersonalDocument::MAX_BYTES,
        ]);
        $content = json_decode($data['content'], true);

        return DB::transaction(function () use ($request, $slug, $data, $content) {
            $document = $this->mine($request)->where('slug', $slug)->lockForUpdate()->firstOrFail();

            if (! is_array($content) || ($content['kind'] ?? null) !== ($document->content['kind'] ?? null)) {
                throw ValidationException::withMessages(['content' => ['This is not a valid document.']]);
            }
            if ($document->version !== $data['version']) {
                return response()->json(['message' => 'This was changed in another window.'] + $this->payload($document), 409);
            }
            $document->update(['content' => $content, 'version' => $document->version + 1]);

            return response()->json(['version' => $document->version, 'updated_at' => $document->updated_at]);
        });
    }

    private function mine(Request $request)
    {
        return PersonalDocument::where('user_id', $request->user()->id);
    }

    private function payload(PersonalDocument $d): array
    {
        return $d->only(['slug', 'version', 'content', 'updated_at']);
    }
}
