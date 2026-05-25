<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // 1. Menampilkan Semua Berita di Dashboard Admin
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        /** @var \Illuminate\Pagination\LengthAwarePaginator $posts */
        $posts = Post::with('user')
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                             ->orWhere('body', 'like', "%{$search}%");
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $posts->withQueryString(); 

        return view('dashboard.post.index', compact('posts', 'search', 'status'));
    }

    // 2. Menampilkan Form Tambah Berita
    public function create()
    {
        return view('dashboard.post.create');
    }

    // 3. Menyimpan Berita Baru ke Database (Menggunakan Direct Public Upload)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'status' => 'required|in:Terbit,Arsip',
            'image' => 'required|image|file|max:2048', 
            'body' => 'required',
        ]);

        // Proses upload file fisik langsung ke folder public/post-images
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Membuat nama file unik yang aman
            $namaFile = time() . '_' . $file->hashName();
            // Pindahkan file secara fisik langsung ke folder public proyek
            $file->move(public_path('post-images'), $namaFile);
            
            // Path ini yang akan disimpan di kolom 'image' database
            $validated['image'] = 'post-images/' . $namaFile;
        }

        $validated['user_id'] = Auth::id();
        
        // Trait Sluggable di model Post akan otomatis membuat slug secara sinkron
        Post::create($validated);

        return redirect()->route('berita.index')->with('with', 'success', 'Berita berhasil ditambahkan!');
    }

    // 4. Menampilkan Detail Berita di Dashboard Admin (Route Model Binding)
    public function show(Post $post)
    {
        return view('dashboard.post.show', compact('post'));
    }

    // 5. Menampilkan Form Edit Berita (Route Model Binding)
    public function edit(Post $post)
    {
        return view('dashboard.post.edit', compact('post'));
    }

    // 6. Memperbarui Berita di Database (Menggunakan Direct Public Upload)
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'status' => 'required|in:Terbit,Arsip',
            'image' => 'nullable|image|file|max:2048', 
            'body' => 'required',
        ]);

        if ($request->hasFile('image')) {
            // Hapus file fisik gambar lama di folder public jika filenya memang ada
            if ($post->image && file_exists(public_path($post->image))) {
                unlink(public_path($post->image));
            }
            
            $file = $request->file('image');
            $namaFile = time() . '_' . $file->hashName();
            $file->move(public_path('post-images'), $namaFile);
            
            $validated['image'] = 'post-images/' . $namaFile;
        }

        // Jika judul berubah, kosongkan slug agar Sluggable men-generate ulang slug yang baru
        if ($post->title !== $request->title) {
            $post->slug = null;
        }

        $post->update($validated);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    // 7. Menghapus Berita beserta Gambarnya (Menggunakan Direct Public Delete)
    public function destroy(Post $post)
    {
        // Hapus file fisik langsung dari folder public
        if ($post->image && file_exists(public_path($post->image))) {
            unlink(public_path($post->image));
        }

        $post->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus!');
    }

    // 8. Menampilkan Detail Berita khusus halaman publik pengunjung umum
    public function showPost(string $slug)
    {
        $post = Post::where('slug', $slug)->where('status', 'Terbit')->firstOrFail();
        return view('post', compact('post'));
    }
}