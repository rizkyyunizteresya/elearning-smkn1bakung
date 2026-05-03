<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;
use App\Models\ForumMessage;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use App\Models\ManajemenAkademik;
use App\Models\DataPendidik;

class SiswaForumController extends Controller
{
    // =========================
    // 🔵 INDEX (LIST FORUM SISWA)
    // =========================
    
public function index(Request $request)
{
    // 🔥 ambil siswa login
    $siswa = Siswa::where('user_id', auth()->id())->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    // =========================
    // 🔵 AMBIL FORUM (SEPERTI SEBELUMNYA)
    // =========================
    $query = Forum::with(['kelas','mapel','pendidik','siswa'])
    ->withCount([
        'messages as komentar_count',
        'likes as likes_count'
    ])
    ->withExists([
        'likes as is_liked' => function ($q) {
            $q->where('id_siswa', auth()->user()->siswa->id);
        }
    ])
    ->where('id_kelas', $siswa->id_kelas);
    
    // 🔍 SEARCH
    if ($request->search) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('judul', 'like', "%$search%")

              ->orWhereHas('mapel', function ($m) use ($search) {
                  $m->where('nama_mapel', 'like', "%$search%");
              })

              ->orWhereHas('kelas', function ($k) use ($search) {
                  $k->where('nama_kelas', 'like', "%$search%");
              });
        });
    }

    $forums = $query->latest()->get();


    // =========================
    // 🔥 INI YANG KAMU TANYAKAN
    // =========================
    $mapel = ManajemenAkademik::with('mapel')
        ->where('id_kelas', $siswa->id_kelas)
        ->get()
        ->pluck('mapel')
        ->filter() // 🔥 biar tidak null
        ->unique('id_mapel')
        ->values();


    // =========================
    // 🔥 KIRIM KE VIEW
    // =========================
    return view('siswa.forum.index', compact('forums','mapel'));
}
    // =========================
    // 🔵 STORE (SISWA BUAT FORUM)
    // =========================
    public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'id_mapel' => 'required',
    ]);

    $siswa = Siswa::where('user_id', Auth::id())->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    // 🔥 AMBIL GURU DARI MANAJEMEN AKADEMIK
    $manajemen = ManajemenAkademik::where('id_kelas', $siswa->id_kelas)
        ->where('id_mapel', $request->id_mapel)
        ->first();

    if (!$manajemen) {
        return back()->with('error', 'Guru tidak ditemukan untuk mapel ini');
    }

    Forum::create([
        'judul' => $request->judul,
        'deskripsi' => $request->deskripsi,
        'id_kelas' => $siswa->id_kelas,
        'id_mapel' => $request->id_mapel,

        // 🔥 INI KUNCI
        'id_pendidik' => $manajemen->id_pendidik,

        'type' => 'siswa',
        'id_siswa' => $siswa->id,
    ]);

    return redirect()->route('siswa.forum.index')
        ->with('swal_success', 'Pertanyaan berhasil dikirim ke guru');
}


    // =========================
    // 🔵 DETAIL / CHAT
    // =========================
    public function show($id)
    {
        $forum = Forum::with([
            'kelas',
            'mapel',
            'messages.pendidik',
            'messages.siswa',
            'messages.reply'
        ])->findOrFail($id);

        return view('siswa.forum.show', compact('forum'));
    }


    // =========================
    // 🔵 KIRIM PESAN
    // =========================
    public function sendMessage(Request $request)
{
    $request->validate([
        'forum_id' => 'required',
        'message' => 'nullable',
        'file' => 'nullable|file|max:2048'
    ]);

    $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    // 🔥 VALIDASI MANUAL (BIAR TIDAK KOSONG SEMUA)
    if (!$request->message && !$request->hasFile('file')) {
        return back()->with('error', 'Pesan atau file wajib diisi');
    }

    $filePath = null;

    if ($request->hasFile('file')) {
        $file = $request->file('file');

        $fileName = time().'_'.$file->getClientOriginalName();

        $filePath = $file->storeAs('forum_files', $fileName, 'public');
    }

    \App\Models\ForumMessage::create([
        'forum_id' => $request->forum_id,
        'id_siswa' => $siswa->id,
        'message' => $request->message,
        'reply_to' => $request->reply_to,
        'file' => $filePath
    ]);

    return back()->with('success','Pesan berhasil dikirim');
}


    public function deleteMessage($id)
{
    $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();

    $msg = \App\Models\ForumMessage::where('id', $id)
        ->where('id_siswa', $siswa->id)
        ->firstOrFail();

    $msg->delete();

    return redirect()->route('siswa.forum.index')
    ->with('swal_success', 'Pesan berhasil dihapus');
}

public function destroy($id)
{
    $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();

    $forum = \App\Models\Forum::where('id', $id)
        ->where('id_siswa', $siswa->id) // 🔥 biar aman
        ->firstOrFail();

    // 🔥 optional: hapus semua pesan juga
    \App\Models\ForumMessage::where('forum_id', $forum->id)->delete();

    $forum->delete();

    return redirect()->route('siswa.forum.index')
        ->with('swal_success', 'Forum berhasil dihapus');
}

public function getMessages($forumId)
{
    $messages = \App\Models\ForumMessage::with([
        'siswa',
        'pendidik',
        'reply.siswa',      // 🔥 INI WAJIB
        'reply.pendidik'    // 🔥 INI WAJIB
    ])
    ->where('forum_id', $forumId)
    ->latest()
    ->get();

    return response()->json($messages);
}


public function send(Request $request)
{
    $request->validate([
        'forum_id' => 'required',
        'message' => 'nullable',
        'file' => 'nullable|file|max:2048'
    ]);

    $siswa = \App\Models\Siswa::where('user_id', auth()->id())->first();

    if (!$siswa) {
        return back()->with('error', 'Data siswa tidak ditemukan');
    }

    $filePath = null;

    // 🔥 INI WAJIB ADA
    if ($request->hasFile('file')) {

        $file = $request->file('file');

        $fileName = time().'_'.$file->getClientOriginalName();

        $filePath = $file->storeAs('forum', $fileName, 'public');
    }

    \App\Models\ForumMessage::create([
        'forum_id' => $request->forum_id,
        'id_siswa' => $siswa->id,
        'message' => $request->message,
        'file' => $filePath,
        'reply_to' => $request->reply_to
    ]);

    return back()->with('swal_success','Pesan terkirim');
}

public function like($id)
{
    $siswa = Siswa::where('user_id', auth()->id())->first();

    $like = \App\Models\ForumLike::where('forum_id', $id)
        ->where('id_siswa', $siswa->id)
        ->first();

    if ($like) {
        $like->delete(); // unlike
    } else {
        \App\Models\ForumLike::create([
            'forum_id' => $id,
            'id_siswa' => $siswa->id
        ]);
    }

    $total = \App\Models\ForumLike::where('forum_id', $id)->count();

    return response()->json(['total' => $total]);
}
}