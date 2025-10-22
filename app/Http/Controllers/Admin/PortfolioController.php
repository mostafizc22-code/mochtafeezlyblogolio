<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Spatie\Image\Image;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portfolios = Portfolio::all();

        return view('admin.portfolio.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ['Laravel', 'Wordpress', 'PHP', 'JavaScript', 'Other'];

        return view('admin.portfolio.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable|url',
            'category' => 'required|in:Laravel,Wordpress,PHP,JavaScript,Other',
        ]);

        $imagePath = null;
        // Handle file upload
        if ($request->hasFile('image')) {
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->image->move(public_path('images/portfolio'), $imageName);
            // $imagePath = public_path('images/portfolio/' . $imageName);
            Image::load(public_path('/images/portfolio/'.$imageName))->resize(500, 400)->optimize()->save();
            $imagePath = 'images/portfolio/'.$imageName; // store only name

        }

        Portfolio::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'project_date' => $request->project_date,
            'project_url' => $request->project_url,
            'category' => $request->category,
        ]);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Portfolio $portfolio) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Portfolio $portfolio)
    {
        $categories = ['Laravel', 'Wordpress', 'PHP', 'JavaScript', 'Other'];

        return view('admin.portfolio.edit', compact('portfolio', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable|url',
            'category' => 'required|in:Laravel,Wordpress,PHP,JavaScript,Other',
        ]);

        if ($request->hasFile('image')) {
            // Check if there's an existing thumbnail and delete it
            if (! empty($data['image'])) {
                $existingImagePath = public_path('images/portfolios/'.$portfolio['image']);
                if (file_exists($existingImagePath)) {
                    unlink($existingImagePath);
                }
            }
            $imageName = time().'_'.uniqid().'.'.$request->image->extension();
            $request->thumbnail->move(public_path('images/portfolios'), $imageName);

            $portfolio->image_path = $imageName;
            // Resize and optimize the image
            Image::load(public_path('images/post/'.$imageName))
                ->resize(500, 400)
                ->optimize()
                ->save();
        }

        $portfolio->title = $request->title;
        $portfolio->description = $request->description;
        $portfolio->project_date = $request->project_date;
        $portfolio->project_url = $request->project_url;
        $portfolio->category = $request->category;
        $portfolio->save();

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio)
    {
        // Check if portfolio has an image
        if ($portfolio->image_path) {
            $imagePath = public_path($portfolio->image_path);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item deleted successfully.');
    }
}
