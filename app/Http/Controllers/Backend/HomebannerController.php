<?php

namespace App\Http\Controllers\Backend;

use App\Models\Homebanner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class HomebannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Gate::authorize('index-homebanner');

        $homebanner = Homebanner::first();
        return view('backend.pages.homebanner.homebanner', compact('homebanner'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Gate::authorize('edit-homebanner');

        $homebanner = Homebanner::firstOrNew();
        $homebanner->title          = $request->title;
        $homebanner->sub_title      = $request->sub_title;
        $homebanner->small_title    = $request->small_title;
        $homebanner->button_one_text = $request->button_one_text;
        $homebanner->button_one_url  = $request->button_one_url;
        $homebanner->button_two_text = $request->button_two_text;
        $homebanner->button_two_url  = $request->button_two_url;
        $homebanner->description    = $request->description;

        if ($request->hasFile('banner_image')) {
            // Delete old banner_image if it exists
            if ($homebanner->banner_image && File::exists(public_path($homebanner->banner_image))) {
                File::delete(public_path($homebanner->banner_image));
            }

            $bannerPath = 'uploads/homebanners/' . uniqid() . '.' . $request->banner_image->extension();
            $request->banner_image->move(public_path('uploads/homebanners'), $bannerPath);
            $homebanner->banner_image = $bannerPath;
        }

        if ($request->hasFile('banner_image_2nd')) {
            // Delete old banner_image_2nd if it exists
            if ($homebanner->banner_image_2nd && File::exists(public_path($homebanner->banner_image_2nd))) {
                File::delete(public_path($homebanner->banner_image_2nd));
            }

            $bannerPath = 'uploads/homebanners/' . uniqid() . '.' . $request->banner_image_2nd->extension();
            $request->banner_image_2nd->move(public_path('uploads/homebanners'), $bannerPath);
            $homebanner->banner_image_2nd = $bannerPath;
        }

        $homebanner->save();

        return redirect()->back()->with('message', 'Home Banner Updated successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
