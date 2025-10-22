<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\Frontpage;
use App\Http\Controllers\Controller;
use App\Models\Admin\Post;


use Illuminate\Http\Request;

class StaticpageController extends Controller
{
    public function welcome()
    {
        $posts = Post::latest()->take(5)->get();
        return view('frontpages.welcome', ['posts' => $posts]);
    }
    public function about()
    {
        return view('frontpages.static.about');
    }
    public function service()
    {
        return view('frontpages.static.services');
    }

    public function contact()
    {
        return view('frontpages.static.contact');
    }

    public function pageNotFound()
    {
        return view('frontpages.static.pagenotfound');
    }

    public function domain()
    {
        return view('frontpages.static.domain');
    }

    public function hosting()
    {
        return view('frontpages.static.hosting');
    }

    public function installationService()
    {
        return view('frontpages.static.installation');
    }
    public function laravel()
    {
        return view('frontpages.static.laravel');
    }
    public function wordpress()
    {
        return view('frontpages.static.wordpress');
    }
    public function appinstallation()
    {
        return view('frontpages.static.appinstallation');
    }
}
