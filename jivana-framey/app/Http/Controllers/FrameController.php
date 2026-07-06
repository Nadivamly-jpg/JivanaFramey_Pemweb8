<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use Illuminate\Http\Request;

class FrameController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $keyword = $request->search;

        $frames = Frame::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_frame', 'like', "%{$keyword}%")
                ->orWhere('kategori', 'like', "%{$keyword}%");
        })->latest()->get();

        return view('frame.index', compact('frames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('frame.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_frame' => 'required',
            'kategori' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi' => 'nullable',

            'photo_x' => 'required|integer',
            'photo_y' => 'required|integer',
            'photo_width' => 'required|integer',
            'photo_height' => 'required|integer',
        ]);

        $namaFile = null;

        if ($request->hasFile('gambar')) {
            $namaFile = time() . '.' . $request->gambar->extension();

            $request->gambar->move(
                public_path('images/frame'),
                $namaFile
            );
        }

        Frame::create([
            'nama_frame' => $request->nama_frame,
            'kategori' => $request->kategori,
            'gambar' => $namaFile,
            'deskripsi' => $request->deskripsi,

            'photo_x' => $request->photo_x,
            'photo_y' => $request->photo_y,
            'photo_width' => $request->photo_width,
            'photo_height' => $request->photo_height,
        ]);

        return redirect()->route('frames.index')
            ->with('success', 'Frame berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Frame $frame)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Frame $frame)
    {
        return view('frame.edit', compact('frame'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Frame $frame)
    {
        $request->validate([
            'nama_frame' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'nullable',

            'photo_x' => 'required|integer',
            'photo_y' => 'required|integer',
            'photo_width' => 'required|integer',
            'photo_height' => 'required|integer',
        ]);

        if ($request->hasFile('gambar')) {

            $namaFile = time() . '.' . $request->gambar->extension();

            $request->gambar->move(
                public_path('images/frame'),
                $namaFile
            );

            $frame->gambar = $namaFile;
        }

        $frame->nama_frame = $request->nama_frame;
        $frame->kategori = $request->kategori;
        $frame->deskripsi = $request->deskripsi;
        $frame->photo_x = $request->photo_x;
        $frame->photo_y = $request->photo_y;
        $frame->photo_width = $request->photo_width;
        $frame->photo_height = $request->photo_height;
        $frame->save();

        return redirect()->route('frames.index')
            ->with('success', 'Frame berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Frame $frame)
    {
        if ($frame->gambar && file_exists(public_path('images/frame/' . $frame->gambar))) {
            unlink(public_path('images/frame/' . $frame->gambar));
        }

        $frame->delete();

        return redirect()->route('frames.index')
            ->with('success', 'Frame berhasil dihapus.');
    }
    public function use(Frame $frame)
    {
        return view('frame.use', compact('frame'));
    }
}