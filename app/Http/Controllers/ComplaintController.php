<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Complaint::with(['category', 'user'])->latest();

        if ($user->isPelapor()) {
            $query->where('user_id', $user->id);
        }

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if (array_key_exists($status, Complaint::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        $complaints = $query->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('complaints.index', compact('complaints', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        if ($categories->isEmpty()) {
            foreach (\Database\Seeders\DatabaseSeeder::defaultCategories() as $item) {
                Category::updateOrCreate(
                    ['slug' => \Illuminate\Support\Str::slug($item['name'])],
                    ['name' => $item['name'], 'description' => $item['description']]
                );
            }
            $categories = Category::orderBy('name')->get();
        }

        return view('complaints.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        $complaint = Complaint::create([
            'ticket_code' => Complaint::generateTicketCode(),
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
            'attachment' => $attachmentPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Aduan berhasil dikirim dengan nomor tiket: ' . $complaint->ticket_code);
    }

    public function show(Request $request, Complaint $complaint): View
    {
        $this->authorizeView($request->user(), $complaint);

        $complaint->load(['category', 'user', 'responses.user']);

        return view('complaints.show', compact('complaint'));
    }

    public function edit(Request $request, Complaint $complaint): View
    {
        $this->authorizeModify($request->user(), $complaint);

        $categories = Category::orderBy('name')->get();

        return view('complaints.edit', compact('complaint', 'categories'));
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $this->authorizeModify($request->user(), $complaint);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'],
        ];

        if ($request->hasFile('attachment')) {
            if ($complaint->attachment) {
                Storage::disk('public')->delete($complaint->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $complaint->update($data);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Data aduan berhasil diperbarui.');
    }

    public function destroy(Request $request, Complaint $complaint): RedirectResponse
    {
        $this->authorizeModify($request->user(), $complaint);

        if ($complaint->attachment) {
            Storage::disk('public')->delete($complaint->attachment);
        }

        $complaint->delete();

        return redirect()->route('complaints.index')
            ->with('success', 'Aduan berhasil dihapus.');
    }

    public function track(Request $request): View
    {
        $ticketCode = trim((string) $request->input('ticket_code'));
        $complaint = null;

        if ($ticketCode !== '') {
            $complaint = Complaint::with(['category', 'responses'])
                ->where('ticket_code', $ticketCode)
                ->first();
        }

        return view('track', compact('complaint', 'ticketCode'));
    }

    private function authorizeView($user, Complaint $complaint): void
    {
        if ($user->isPelapor() && $complaint->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak melihat aduan milik pengguna lain.');
        }
    }

    private function authorizeModify($user, Complaint $complaint): void
    {
        if ($user->isAdmin()) {
            return;
        }

        if ($complaint->user_id !== $user->id || $complaint->status !== 'menunggu') {
            abort(403, 'Aduan hanya dapat diubah atau dihapus oleh pelapor saat status masih Menunggu.');
        }
    }
}
