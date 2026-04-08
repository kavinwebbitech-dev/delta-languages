<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoGallery;
use Redirect;
use Validator;

class VideoController extends Controller
{
    
    public function index(Request $request)
    {
        $video_galleries    = VideoGallery::latest();
        $video_galleries = $video_galleries->get();
        return view('admin.gallery.video.index', compact('video_galleries'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $image_gallery       = new VideoGallery;
        $image_gallery->name = $request->link;

        if($image_gallery->save()){
            return redirect()->route('videoGallery.index')->with('success', 'Video Link has been added successfully');
        } else {
            return back();
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $video_link = VideoGallery::findOrFail(decrypt($id));
        return view('admin.gallery.video.edit',compact('video_link'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $image_gallery = VideoGallery::findOrFail($id);
        
        $image_gallery->name = $request->link;
        
        if ($image_gallery->save()) {
            return redirect()->route('videoGallery.index')->with('success', 'Video Link has been updated successfully');
        } else {
            return back()->with('error', 'Failed to update the Video Link.');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $religion = VideoGallery::findOrFail($id);
        
        if (VideoGallery::destroy($id)) {
            return redirect()->route('videoGallery.index')->with('danger', 'Video Link has been deleted successfully');
        } else {
            return back();
        }
    }
}
