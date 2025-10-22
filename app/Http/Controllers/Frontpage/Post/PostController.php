<?php

namespace App\Http\Controllers\Frontpage\Post;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Post;
use App\Models\Admin\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Str;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        // If search keyword is present
        if ($request->input('search')) {
            $search = $request->input('search');

            $query->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
            // add more fields if needed
        }

        $posts = $query->paginate(5);

        return view('frontpages.post.index', compact('posts'));
    }

    public function show($slug)
    {
        // Get all categories
        $categories = Category::all();



        // Get 5 most recent posts
        $newpost = Post::latest()->take(5)->get();
        // Get archive data
        $archives = Post::selectRaw('YEAR(created_at) year, MONTH(created_at) month, COUNT(*) post_count')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
        // Get the current post by slug and excerpt




        $post = Post::where('slug', $slug)->firstOrFail();
        // Get all comments with user info for the post

        $comments = Comment::with('user')->where('post_id', $post->id)->get();
        $post->comments = $comments;
        $post->excerpt = Str::words(strip_tags($post->content), 20, '...');

        // Pass data to view
        return view('frontpages.post.single', [
            'post'       => $post,
            'categories' => $categories,
            'newpost'    => $newpost,
            'archives'   => $archives,
            'comments'   => $comments,
        ]);
    }

    public function category($slug)
    {
        // Assuming you have a Category model and relationship set up
        $category = Category::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()->latest()->paginate(5); // Fetch posts in the category with pagination
        return view('frontpages.post.category', compact('category', 'posts'));
    }

    // method for view post from archive
    public function archive(Request $request)
    {
        // or by category using route parameters and accessing them via
        if ($request->route('slug') && (!$request->route('month') || !$request->route('year'))) {
            $posts = Category::where('slug', $request->route('slug'))
                ->firstOrFail()
                ->posts()
                ->paginate(5);
            return view('frontpages.post.archive', [
                'category' => $request->route('category'),
                'posts'    => $posts,
            ]);

        } else {
            //its get method
            $month = $request->route('month');
            $year = $request->route('year');

            $posts = Post::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->paginate(5);

            return view('frontpages.post.archive', compact('posts', 'month', 'year'));
        }
    }

    public function author($id)
    {
        $user = User::where('id', $id)->firstOrFail()->makeHidden(['password', 'remember_token']);
        $posts = $user->posts()->latest()->paginate(5); // Fetch posts by the author with pagination
        $newpost = Post::latest()->take(5)->get();
        $archives = Post::selectRaw('YEAR(created_at) year, MONTH(created_at) month, COUNT(*) post_count')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
        $categories = Category::all();
        return view('frontpages.post.author', compact('posts', 'user', 'newpost', 'archives', 'categories'));
    }
}
