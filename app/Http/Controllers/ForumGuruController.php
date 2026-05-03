<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;
use App\Models\ForumMessage;
use App\Models\DataPendidik;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\ManajemenAkademik;
use Illuminate\Support\Facades\Auth;
use App\Models\ForumLike;

class ForumGuruController extends Controller
{
    // =========================
    // 🔵 INDEX FORUM GURU
    // =========================
    public function index(Request $request)
{
    $guru = auth()->user()->guru;

    if (!$guru) {
        return back()->with('error', 'Data guru tidak ditemukan');
    }

    // 🔥 KELAS YANG DIAMPU
    $manajemen = ManajemenAkademik::with(['kelas'])
        ->where('id_pendidik', $guru->id)
        ->get();

    $kelasDiampu = $manajemen->pluck('kelas')->unique('id_kelas');


    // 🔥 MAPEL (DINAMIS - TETAP PUNYA KAMU)
    $mapel = collect();

    if ($request->kelas) {
        $manajemen = ManajemenAkademik::with(['mapel'])
            ->where('id_pendidik', $guru->id)
            ->where('id_kelas', $request->kelas)
            ->get();

        $mapel = $manajemen->pluck('mapel')->unique('id_mapel');
    }


    // =========================
    // 🔥 INI BAGIAN YANG DI-UPGRADE
    // =========================
    $forums = Forum::with(['kelas','mapel','siswa','pendidik'])
    ->withCount([
        'messages as komentar_count',
        'likes'
    ])
    ->withExists([
        'likes as is_liked' => function ($q) {
    
            if (auth()->user()->siswa) {
                $q->where('id_siswa', auth()->user()->siswa->id);
            }
    
            if (auth()->user()->guru) {
                $q->where('id_pendidik', auth()->user()->guru->id);
            }
        }
    ])

        ->where(function($q) use ($guru) {

            // ✅ forum buatan guru
            $q->where('id_pendidik', $guru->id)
              ->where('type','guru')

            // ✅ ATAU forum dari siswa ke guru ini
            ->orWhere(function($qq) use ($guru){
                $qq->where('type','siswa')
                   ->where('id_pendidik', $guru->id);
            });

        })

        // 🔥 FILTER KELAS (TETAP JALAN)
        ->when($request->kelas, function ($q) use ($request) {
            $q->where('id_kelas', $request->kelas);
        })

        ->latest()
        ->get();


    return view('guru.forum.index', compact('forums', 'kelasDiampu', 'mapel'));
}
    // =========================
    // 🔵 STORE FORUM
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'id_kelas' => 'required',
            'id_mapel' => 'required',
            'judul' => 'required',
        ]);

        $pendidik = DataPendidik::where('user_id', Auth::id())->first();

        if (!$pendidik) {
            return back()->with('error', 'Data pendidik tidak ditemukan');
        }

        Forum::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'id_kelas' => $request->id_kelas,
            'id_mapel' => $request->id_mapel,
            'id_pendidik' => $pendidik->id,
            'type' => 'guru',
            'id_siswa' => null,
        ]);

        return redirect()->route('guru.forum.index')
            ->with('swal_success', 'Forum berhasil dibuat');
    }

    // =========================
    // 🔵 DETAIL / CHAT FORUM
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

        return view('guru.forum.show', compact('forum'));
    }

    // =========================
    // 🔵 KIRIM PESAN
    // =========================
    public function sendMessage(Request $request)
    {
        $request->validate([
            'forum_id' => 'required',
            'message' => 'required'
        ]);

        $pendidik = DataPendidik::where('user_id', Auth::id())->first();
        $filePath = null;

if ($request->hasFile('file')) {
    $filePath = $request->file('file')->store('forum_files', 'public');
}
        ForumMessage::create([
            'forum_id' => $request->forum_id,
            'id_pendidik' => $pendidik->id,
            'message' => $request->message,
            'reply_to' => $request->reply_to ,// optional
            'file' => $filePath
        ]);

        return back();
    }

    // =========================
    // 🔵 HAPUS FORUM
    // =========================
    public function destroy($id)
    {
        $pendidik = DataPendidik::where('user_id', Auth::id())->first();

        $forum = Forum::where('id', $id)
            ->where('id_pendidik', $pendidik->id)
            ->firstOrFail();

        $forum->delete();

        return redirect()->route('guru.forum.index')
            ->with('swal_success', 'Forum berhasil dihapus');
    }

    // =========================
    // 🔵 GET MAPEL (AJAX)
    // =========================
    public function getMapel($id_kelas)
    {
        $guru = auth()->user()->guru;

        $manajemen = ManajemenAkademik::with(['mapel'])
            ->where('id_pendidik', $guru->id)
            ->where('id_kelas', $id_kelas)
            ->get();

        $mapel = $manajemen->pluck('mapel')
            ->filter()
            ->unique('id_mapel')
            ->values();

        return response()->json($mapel);
    }



    public function toggleLike($id)
    {
        $forum = Forum::findOrFail($id);
    
        $user = auth()->user();
    
        // 🔥 CEK SISWA
        if ($user->siswa) {
    
            $like = ForumLike::where('forum_id', $id)
                ->where('id_siswa', $user->siswa->id)
                ->first();
    
            if ($like) {
                $like->delete();
            } else {
                ForumLike::create([
                    'forum_id' => $id,
                    'id_siswa' => $user->siswa->id,
                    'id_pendidik' => null
                ]);
            }
        }
    
        // 🔥 CEK GURU (FIX UTAMA DI SINI)
        else {
    
            $pendidik = \App\Models\DataPendidik::where('user_id', auth()->id())->first();
    
            if ($pendidik) {
    
                $like = ForumLike::where('forum_id', $id)
                    ->where('id_pendidik', $pendidik->id)
                    ->first();
    
                if ($like) {
                    $like->delete();
                } else {
                    ForumLike::create([
                        'forum_id' => $id,
                        'id_pendidik' => $pendidik->id,
                        'id_siswa' => null
                    ]);
                }
            }
        }
    
        return response()->json([
            'success' => true,
            'count' => $forum->likes()->count()
        ]);
    }
}
