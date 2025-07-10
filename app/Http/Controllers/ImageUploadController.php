<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ImageUpload;

class ImageUploadController extends Controller
{
    public function image_upload()
    {
        return view('image-upload-form');
    }

    public function image_store(Request $request)
    {
        if($request->ajax()){
            $request->validate([
                'image'=>'required|mimes:jpg,jpeg,png,gif,svg'
             ]);
             if($image = $request->file('image')){
                $imageName = time().'-'.uniqid().'.'.$image->getClientOriginalExtension();
                $image->move('images', $imageName);
             }
             ImageUpload::create([
                'image'=>$imageName
             ]);
             return response()->json([
                'status'=>'success'
             ]);
        }
         
    }
}