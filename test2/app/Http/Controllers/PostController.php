<?php

namespace App\Http\Controllers;

use App\Http\Requests\storePost;
use App\Http\Requests\updatePost;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post = Post::all();

        if ($post->isEmpty()){
            return response()->json(['message'=>'No hay
                publicaciones registradas', 404]);
        }
        return response()->json($post,200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storePost $request)
    {

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');

            $folder = storage_path('app/public/posts');

            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $fileName);
            $imagePath = 'posts/' . $fileName;
        } else {
            $imagePath = null;
        }

        $post = Post::create([
            'user_id'=>$request->user_id,
            'title'=>$request->title,
            'content'=>$request->content,
            'image_path'=>$imagePath
        ]);

        if(!$post){
            $data = [
                'message'=>'error al crear la publicacion',
                'status'=>500
            ];
            return response()->json($data, 500);
        }
        $data=[
            'post'=>$post,
            'status'=>201
        ];

    return response()->json($data, 201);
}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post=Post::find($id);

        if(!$post){
            $data = [
                'message'=>'no se encontro la publicacion',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $data=[
            'post'=>$post,
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updatePost $request, $id)
    {
        $post=Post::find($id);

        $data = $request->validated();
/*
        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');

            $folder = storage_path('app/public/posts');

            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $fileName);
            $imagePath = 'posts/' . $fileName;

        } else {
            $imagePath = $post->image_path;
        }*/

        $post->title = $request->title;
        $post->content = $request->content;
       // $post->image_path = $imagePath;

        $post->save();

        $data=[
            'message'=>'publicacion actualizada',
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post=Post::find($id);
        $post->delete();

        $data=[
            'student'=>'publicacion eliminada',
            'status'=>200
        ];
        return response()->json($data, 200);
    }
}
