<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ImageGallery;
use Redirect;
use Validator;

class ImageController extends Controller
{
    
    public function index(Request $request)
    {
        $image_galleries    = ImageGallery::latest();
        $image_galleries = $image_galleries->get();
        return view('admin.gallery.image.index', compact('image_galleries'));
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
        $image_gallery       = new ImageGallery;
        
        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $fileName = date('YmdHis') . '.' .  $image->Extension();
            $image->move(public_path('gallery_images'), $fileName);
            $image_gallery->image = $fileName;
        }
    

        if($image_gallery->save()){
            return redirect()->route('imageGallery.index')->with('success', 'Gallery image has been added successfully');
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
        $gallery_image = ImageGallery::findOrFail(decrypt($id));
        return view('admin.gallery.image.edit',compact('gallery_image'));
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
        $image_gallery = ImageGallery::findOrFail($id);
        
        // print_r($request->hasFile('file')); exit();
        if ($request->hasFile('file')) {
            $currentImage = $image_gallery->image;
        
            $image = $request->file('file');
            $fileName = date('YmdHis') . '.' . $image->Extension(); 
            $image->move(public_path('gallery_images'), $fileName);
        
            $oldImagePath = public_path('gallery_images') . '/' . $currentImage;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        
            $image_gallery->image = $fileName;
        }
        
        if ($image_gallery->save()) {
            return redirect()->route('imageGallery.index')->with('success', 'Gallery image has been updated successfully');
        } else {
            return back()->with('error', 'Failed to update the gallery image.');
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
        $religion = ImageGallery::findOrFail($id);
        
        if (ImageGallery::destroy($id)) {
            return redirect()->route('imageGallery.index')->with('danger', 'Gallery image has been deleted successfully');
        } else {
            return back();
        }
    }
}
