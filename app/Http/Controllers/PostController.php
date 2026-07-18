<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return view('Admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function poststore(StorePostRequest $request)
    {
    
        $userId = Auth()->user()->id;
        $slug = Str::slug($request->title, '-');
        $status = $request->status ?? 'draft';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'IMG-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('postImages', $imageName, 'public');
            $imagePath = 'storage/postImages/' . $imageName;
        }
        else {
            $imagePath = null; // Set to null if no image is uploaded
        }

        Post::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $status,
            'slug' => $slug,
            'user_id' => $userId,
            'image' => $imagePath,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('Admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $userId = Auth()->user()->id;
        $slug = Str::slug($request->title, '-');
        $status = $request->status ?? 'draft';


            if($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'IMG-' . time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('postImages', $imageName, 'public');
            $imagePath = 'storage/postImages/' . $imageName;
        }
        else {
            $imagePath = $post->image; // Keep the existing image path if no new image is uploaded
        }
 
       
   

        $post->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'draft',
            'slug' => $slug,
            'user_id' => $userId,
            'image' => $imagePath,
        ]);

        return redirect()->route('posts.mypost')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.mypost')->with('success', 'Post deleted successfully.');
    }


    public function mypost()
    {
        $userId = Auth()->user()->id;
        $posts = Post::where('user_id', $userId)->get();
        return view('Admin.posts.mypost', compact('posts'));
    }
}
