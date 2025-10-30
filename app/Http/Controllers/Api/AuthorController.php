<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function addAuthor(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'bio' => 'required|min:10',

        ]);
        $authorDetail = Author::create([
            'name' => $request->name,
            'bio' => $request->bio,
            'profile_photo' => $request->profile_photo,
            'dob' => $request->dob,
            'genre' => $request->genre,
            'education' => $request->education,
            'language' => $request->language,
            'status' => $request->status,
        ]);
        return response()->json([
            'message' => 'auther created successfuly',
            'author' => $authorDetail,
        ]);
    }
    public function allAuthor()
    {
        $allAuthor = Author::all();
        return response()->json([
            $allAuthor
        ]);
    }
}
