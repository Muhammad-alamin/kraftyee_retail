<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\frontContent;
use Illuminate\Http\Request;

class FrontContentController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['front_contents'] = frontContent::all();
        return view('admin.front_contents.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.front_contents.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.frontContent.list');
        }
        else
        {
            $request->validate([

            ]);

            $front_contents = new frontContent();

            $front_contents->title_of_content = $request->title_of_content;
            $front_contents->description_of_content = $request->description_of_content;
            $front_contents->image_of_content = $request->image_of_content;
            $front_contents->save();
            session()->flash('success', 'Front Content Added Successfully');
            return redirect()->route('admin.frontContent.list');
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
        $d_id = decrypt($id);
        $data ['front_contents'] = frontContent::find($d_id);
        return view('admin.front_contents.edit',$data);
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
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.frontContent.list');
        }
        else
        {
            $d_id = decrypt($id);
            $request->validate([

            ]);

            $front_contents = frontContent::find($d_id);
            $front_contents->title_of_content = $request->title_of_content;
            $front_contents->description_of_content = $request->description_of_content;
            $front_contents->image_of_content = $request->image_of_content;
            $front_contents->save();
            session()->flash('success', 'Front Content Updated Successfully');
            return redirect()->route('admin.frontContent.list');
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

    }
    public function delete($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.frontContent.list');
        }
        else
        {
            $d_id = decrypt($id);
            $front_contents=frontContent::find($d_id);
            frontContent::destroy($d_id);
            session()->flash('success', 'Front Content Deleted Successfully');
            return redirect()->route('admin.frontContent.list');
        }
    }
}
