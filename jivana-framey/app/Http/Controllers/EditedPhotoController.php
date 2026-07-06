<?php

namespace App\Http\Controllers;

use App\Models\EditedPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditedPhotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required',
            'frame_id' => 'required'
        ]);

        $image = $request->image;

        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);

        $imageName = time() . '.png';

        Storage::disk('public')->put(
            'edited/' . $imageName,
            base64_decode($image)
        );

        EditedPhoto::create([
            'user_id' => Auth::id(),
            'frame_id' => $request->frame_id,
            'image' => $imageName
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function index()
    {
        $photos = EditedPhoto::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('edited-photo.index', compact('photos'));
    }
}