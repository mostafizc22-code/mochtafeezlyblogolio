<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVideocategoryRequest;
use App\Http\Requests\UpdateVideocategoryRequest;
use App\Models\Admin\Videocategory;

class VideocategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.videos.category.create');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Videocategory::all();

        return view('admin.videos.category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVideocategoryRequest $request)
    {
        $data = $request->validated();
        Videocategory::create($data);

        return redirect()->route('admin.vcategories.create')->with('success', 'Video created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Videocategory $videocategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Videocategory $videocategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVideocategoryRequest $request, Videocategory $videocategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Videocategory $videocategory)
    {
        $videocategory->delete();

        return redirect()->route('admin.vcategories.create')->with('success', 'Category deleted.');

    }
}
