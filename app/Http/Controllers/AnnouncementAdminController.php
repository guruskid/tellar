<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementAdminController extends Controller
{
    public function index()
    {
        $this->adminOnly();

        $announcements = Announcement::with('creator')->latest()->paginate(30);

        return view('account.admin-announcements', compact('announcements'));
    }

    public function store(Request $request)
    {
        $this->adminOnly();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:5000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'action_label' => ['nullable', 'string', 'max:60'],
            'action_route' => ['nullable', 'string', 'max:120'],
            'audience' => ['required', 'in:all,users,guests'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        Announcement::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'image_url' => $data['image_url'] ?? null,
            'action_label' => $data['action_label'] ?? null,
            'action_route' => $data['action_route'] ?? null,
            'audience' => $data['audience'],
            'active' => true,
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return back()->with('status', 'Announcement published.');
    }

    public function toggle($id)
    {
        $this->adminOnly();

        $announcement = Announcement::findOrFail($id);
        $announcement->update(['active' => ! $announcement->active]);

        return back()->with('status', $announcement->active ? 'Announcement enabled.' : 'Announcement paused.');
    }

    public function destroy($id)
    {
        $this->adminOnly();

        Announcement::findOrFail($id)->delete();

        return back()->with('status', 'Announcement deleted.');
    }

    private function adminOnly(): void
    {
        abort_unless((int) Auth::user()->role === 2, 403);
    }
}
