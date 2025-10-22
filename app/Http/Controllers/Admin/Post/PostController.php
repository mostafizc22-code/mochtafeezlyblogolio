<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Admin\Category;
use App\Models\Admin\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Image\Image;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        // Take validated data from request
        $data = $request->validated();

        // Attach user ID and category ID
        $data['user_id'] = Auth::id();
        $data['category_id'] = $request->input('category_id'); // or include in StorePostRequest rules
        $data['slug'] = Str::slug($data['slug']);
        // Handle file upload
        if ($request->hasFile('thumbnail')) {
            $imageName = time().'_'.uniqid().'.'.$request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/post'), $imageName);
            // $imagePath = public_path('images/post/' . $imageName);
            Image::load(public_path('/images/post/'.$imageName))->resize(500, 400)->optimize()->save();

            $data['thumbnail'] = $imageName; // store only name
            // Or store full path if you prefer:
            // $data['thumbnail'] = 'images/post/' . $imageName;
        }

        // Create the post
        Post::create($data);

        return redirect()
            ->route('admin.posts.create')
            ->with('success', 'Post created successfully.');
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
        $categories = Category::all();

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        // Take validated data from request
        $data = $request->validated();

        // Attach user ID and category ID
        $data['category_id'] = $request->input('category_id'); // or include in StorePostRequest rules
        $data['slug'] = Str::slug($data['slug']);
        // Handle file upload
        if ($request->hasFile('thumbnail')) {
            // Check if there's an existing thumbnail and delete it
            if (! empty($data['thumbnail'])) {
                $existingImagePath = public_path('images/post/'.$post['thumbnail']);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }

            // Handle new thumbnail upload
            $imageName = time().'_'.uniqid().'.'.$request->thumbnail->extension();
            $request->thumbnail->move(public_path('images/post'), $imageName);

            // Resize and optimize the image
            Image::load(public_path('images/post/'.$imageName))
                ->resize(500, 400)
                ->optimize()
                ->save();

            // Store only the image name in the database
            $data['thumbnail'] = $imageName;
        }

        $post->update($data);

        return redirect()->route('admin.posts.edit', $post->id)->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Check if post has a thumbnail
        if ($post->thumbnail) {
            $imagePath = public_path('images/post/'.$post->thumbnail);

            // Delete file if it exists
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete the post record
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }
}
