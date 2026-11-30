<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function crewIndex(Request $request, Event $event): View
    {
        $crew = $request->user()->crewProfile;
        abort_unless($crew && $event->assignments()->where('crew_profile_id', $crew->id)->whereIn('status', ['assigned', 'accepted', 'completed'])->exists(), 404);

        return view('crew.documentations.create', compact('event'));
    }

    public function storeCrew(Request $request, Event $event): RedirectResponse
    {
        $crew = $request->user()->crewProfile;
        abort_unless($crew && $event->assignments()->where('crew_profile_id', $crew->id)->whereIn('status', ['assigned', 'accepted', 'completed'])->exists(), 404);

        return $this->store($request, $event, 'crew.documentations.create');
    }

    public function storeOrganizer(Request $request, Event $event): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'organizer']) && $request->user()->can('upload documentations'), 403);

        return $this->store($request, $event, 'manage.events.show');
    }

    public function file(Request $request, Documentation $documentation)
    {
        $event = $documentation->event;
        $user = $request->user();
        $canManage = $user->can('view documentations');
        $crew = $user->crewProfile;
        $canViewAssigned = $user->can('upload documentations') && $crew
            && $event->assignments()->where('crew_profile_id', $crew->id)->whereIn('status', ['assigned', 'accepted', 'completed'])->exists();
        $canViewOwn = $user->can('view own event documentations')
            && $user->client?->id === $event->client_id;
        abort_unless($canManage || $canViewAssigned || $canViewOwn, 403);
        abort_unless(Storage::disk('local')->exists($documentation->file_path), 404);

        return response()->file(Storage::disk('local')->path($documentation->file_path), [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Event $event, Documentation $documentation): RedirectResponse
    {
        abort_unless($documentation->event_id === $event->id, 404);
        $path = $documentation->file_path;
        $documentation->delete();
        Storage::disk('local')->delete($path);

        return back()->with('status', 'Dokumentasi berhasil dihapus.');
    }

    private function store(Request $request, Event $event, string $returnRoute): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file_type' => ['required', Rule::in(['photo', 'video'])],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);
        $request->validate([
            'file' => $data['file_type'] === 'photo'
                ? ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240']
                : ['required', 'file', 'mimes:mp4,mov', 'mimetypes:video/mp4,video/quicktime', 'max:35840'],
        ]);

        $file = $request->file('file');
        $path = $file->store("documentations/events/{$event->id}", 'local')
            ?: throw new \RuntimeException('Dokumentasi gagal disimpan.');
        try {
            $event->documentations()->create([
                'uploaded_by' => $request->user()->id,
                'title' => $data['title'],
                'file_path' => $path,
                'file_type' => $data['file_type'],
                'description' => $data['description'] ?? null,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()->route($returnRoute, $event)->with('status', 'Dokumentasi berhasil diunggah.');
    }
}
