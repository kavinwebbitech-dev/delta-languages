<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NewsEvents;
use App\Models\Upload;
use Redirect;
use Validator;

class NewsController extends Controller
{
    
    public function index(Request $request)
    {
        $news_events    = NewsEvents::latest();
        $news_events = $news_events->get();
        return view('admin.news_events.index', compact('news_events'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.news_events.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $news_events       = new NewsEvents;
        // print_r($request->hasFile('file1')); exit();
        if ($request->hasFile('file1')) {
            $image = $request->file('file1');
            $fileName = date('YmdHis') . '.' .  $image->Extension();
            $image->move(public_path('news_events_images'), $fileName);
            $news_events->image = $fileName;
        }
        $news_events->title        = $request->title;
        $news_events->description  = $request->description;
        $news_events->news_date    = $request->news_date;
        $news_events->save();
        
        $galleryImages          = $request->file('file2');

        
        if ($galleryImages) {
            foreach ($galleryImages as $key => $value) {
                if (isset($value) && $value) {
                    $imageName1 = time().$key.'.'.$value->extension();
                    $value->move(public_path('news_events_images'), $imageName1);
                    
                    $imageModel = new Upload();
    
                    $imageModel->name    = $imageName1;
    
                    $imageModel->news_id = $news_events->id;
                    $imageModel->save();
                    
                    $imageIds[] = $imageModel->id;
                }
                
            }
        }

        if($news_events->save()){
            return redirect()->route('news.index')->with('success', 'News & events has been added successfully');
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
        $news_events = NewsEvents::findOrFail(decrypt($id));
        return view('admin.news_events.edit',compact('news_events'));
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
        $image_gallery = NewsEvents::findOrFail($id);
        
        if ($request->hasFile('file1')) {
            $image = $request->file('file1');
            $fileName = date('YmdHis') . '.' .  $image->Extension();
            $image->move(public_path('news_events_images'), $fileName);
            $news_events->image = $fileName;
        }
        $news_events->title        = $request->title;
        $news_events->description  = $request->description;
        $news_events->news_date    = $request->news_date;
        $news_events->save();
        
        $galleryImages          = $request->file('file2');

        
        if ($galleryImages) {
            foreach ($galleryImages as $key => $value) {
                if (isset($value) && $value) {
                    $imageName1 = time().$key.'.'.$value->extension();
                    $value->move(public_path('news_events_images'), $imageName1);
                    
                    $imageModel = new Upload();
    
                    $imageModel->name    = $imageName1;
    
                    $imageModel->news_id = $news_events->id;
                    $imageModel->save();
                    
                    $imageIds[] = $imageModel->id;
                }
                
            }
        }
        
        if ($news_events->save()) {
            return redirect()->route('imageGallery.index')->with('success', 'News & events has been updated successfully');
        } else {
            return back()->with('error', 'Failed to update the gallery image.');
        }

    }
    
    
    
    
    public function deleteImage(Request $request)
    {
        $upload = Upload::find($request->id);
    
        if ($upload) {
            $imagePath = public_path('news_events_images/' . $upload->name);
    
            if (file_exists($imagePath)) {
                unlink($imagePath); 
            }
    
            $upload->delete();
    
            return response()->json(['success' => true]);
        } else {
            return response()->json(['error' => 'Image not found.'], 404);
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
        $newsEvent = NewsEvents::findOrFail($id);
    
        $imagePath = public_path('news_events_images') . '/' . $newsEvent->image;
    
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    
        $galleryImages = Upload::where('news_id', $id)->get();
        foreach ($galleryImages as $galleryImage) {
            $galleryImagePath = public_path('news_events_images') . '/' . $galleryImage->name;
            if (file_exists($galleryImagePath)) {
                unlink($galleryImagePath);
            }
            $galleryImage->delete();
        }
    
        if ($newsEvent->delete()) {
            return redirect()->route('news.index')->with('danger', 'News & events has been deleted successfully');
        } else {
            return back();
        }
    }
    
    

}
