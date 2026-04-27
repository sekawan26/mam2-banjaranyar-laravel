<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\GalleryItem;
use App\Models\Message;
use App\Models\News;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Models\Staff;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'profile' => SchoolProfile::current(),
            'programs' => Program::orderBy('order')->get(),
            'news' => News::where('published', true)->orderByDesc('published_at')->limit(3)->get(),
            'gallery' => GalleryItem::orderByDesc('created_at')->limit(6)->get(),
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', ['profile' => SchoolProfile::current()]);
    }

    public function program(): View
    {
        return view('public.program', [
            'profile' => SchoolProfile::current(),
            'programs' => Program::orderBy('order')->get(),
        ]);
    }

    public function guruKaryawan(): View
    {
        return view('public.guru-karyawan', [
            'profile' => SchoolProfile::current(),
            'teachers' => Teacher::orderBy('order')->get(),
            'staff' => Staff::orderBy('order')->get(),
        ]);
    }

    public function beritaIndex(): View
    {
        return view('public.berita-index', [
            'profile' => SchoolProfile::current(),
            'news' => News::where('published', true)->orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $item = News::where('slug', $slug)->where('published', true)->firstOrFail();

        return view('public.berita-show', [
            'profile' => SchoolProfile::current(),
            'item' => $item,
            'related' => News::where('published', true)
                ->where('id', '!=', $item->id)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }

    public function galeri(): View
    {
        return view('public.galeri', [
            'profile' => SchoolProfile::current(),
            'items' => GalleryItem::orderByDesc('created_at')->paginate(12),
        ]);
    }

    public function ppdb(): View
    {
        return view('public.ppdb', ['profile' => SchoolProfile::current()]);
    }

    public function ppdbSubmit(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'previous_school' => 'required|string|max:255',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'program_choice' => 'required|in:MIPA,IPS,KEAGAMAAN',
            'notes' => 'nullable|string',
        ]);

        $admission = Admission::create(array_merge($validated, [
            'registration_no' => Admission::generateRegistrationNo(),
            'status' => Admission::STATUS_PENDING,
        ]));

        return redirect()->route('ppdb')->with('admission', $admission->toArray());
    }

    public function kontak(): View
    {
        return view('public.kontak', ['profile' => SchoolProfile::current()]);
    }

    public function kontakSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Message::create($validated);

        return redirect()->route('kontak')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}
