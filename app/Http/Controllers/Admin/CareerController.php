<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;
use Redirect;
use Validator;

class CareerController extends Controller
{
    
    public function index(Request $request)
    {
        $career    = Career::latest();
        $career = $career->get();
        return view('admin.career.index', compact('career'));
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
        $career             = new Career;
        $career->name       = $request->name;
        $career->location   = $request->location;
        $career->experience = $request->experience;
        
        if($request->on_site)
        {
            $career->on_site  = $request->on_site;
        }
        
        if($request->full_time)
        {
            $career->full_time   = $request->full_time;
        }

        if($career->save()){
            return redirect()->route('jobs.index')->with('success', 'Job details has been added successfully');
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
        $video_link = Career::findOrFail(decrypt($id));
        return view('admin.career.edit',compact('video_link'));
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
        $career = Career::findOrFail($id);
        
        $career->name       = $request->name;
        $career->location   = $request->location;
        $career->experience = $request->experience;
        
        if($request->on_site)
        {
            $career->on_site  = $request->on_site;
        }
        else
        {
            $career->on_site  = 0;
        }
        
        if($request->full_time)
        {
            $career->full_time   = $request->full_time;
        }
        else
        {
            $career->full_time  = 0;
        }
        
        if ($career->save()) {
            return redirect()->route('jobs.index')->with('success', 'Job details has been updated successfully');
        } else {
            return back()->with('error', 'Failed to update the Job details.');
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
        $career = Career::findOrFail($id);
        
        if (Career::destroy($id)) {
            return redirect()->route('jobs.index')->with('danger', 'Job details has been deleted successfully');
        } else {
            return back();
        }
    }
}
