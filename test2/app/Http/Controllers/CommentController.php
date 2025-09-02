<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeComment;
use App\Http\Requests\updateComment;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comment = Comment::all();

        if ($comment->isEmpty()){
            return response()->json(['message'=>'No hay
                comentarios registrados', 404]);
        }
        return response()->json($comment,200);
    }


    public function store(storeComment $request)
    {

        $comment = Comment::create([
            'user_id'=>$request->user_id,
            'post_id'=>$request->post_id,
            'content'=>$request->content
        ]);

        if(!$comment){
            $data = [
                'message'=>'error al crear la publicacion',
                'status'=>500
            ];
            return response()->json($data, 500);
        }
        $data=[
            'post'=>$comment,
            'status'=>201
        ];
        return response()->json($data, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $comment=Comment::find($id);

        if(!$comment){
            $data = [
                'message'=>'no se encontro el comentario',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $data=[
            'comment'=>$comment,
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateComment $request, $id)
    {
        $comment=Comment::find($id);

        $comment->content=$request->content;

        $comment->save();

        $data=[
            'student'=>'comentario actualizado',
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $comment=Comment::find($id);
        $comment->delete();

        $data=[
            'student'=>'comentario eliminado',
            'status'=>200
        ];
        return response()->json($data, 200);
    }
}
