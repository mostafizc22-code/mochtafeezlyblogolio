<?php

namespace App\Http\Controllers\Frontpage;

use App\Http\Controllers\Controller;
use App\Models\Admin\Video;
use App\Models\Admin\Videocategory;

class VideosController extends Controller
{
    public function videos()
    {
        $videos = Video::all();

        return view('frontpages.videos.index', compact('videos'));
    }

    public function show($id)
    {
        $video = Video::findOrFail($id);
        $categories = Videocategory::all();
        $category = Videocategory::where('id', $video->category_id)->firstOrFail();

        return view('frontpages.videos.single', compact('video', 'categories', 'category'));
    }
}
