<?php

namespace App\Http\Controllers;

use App\Http\Requests\storePost;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller
{
    public function index(){
        $student = Student::all();

        if ($student->isEmpty()){
            return response()->json(['message'=>'No hay
                estudiantes registrados', 404]);
        }
        return response()->json($student,200);
    }

    public function store (Request $request){

        $validator = validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email',
            'phone'=>'required',
            'language'=>'required',
        ]);

        if($validator->fails()){
            $data=[
                'message'=>'Error en la validacion de datos',
                'errors'=> $validator->errors(),
                'status'=>400
            ];
            return response()->json($data, 400);
        }

        $student = Student::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'language'=>$request->language,
        ]);

        if(!$student){
            $data = [
                'message'=>'error al crear el estudiante',
                'status'=>500
            ];
            return response()->json($data, 500);
        }
        $data=[
            'student'=>$student,
            'status'=>201
        ];
        return response()->json($data, 201);
    }

    public function show($id){

        $student=Student::find($id);

        if(!$student){
            $data = [
                'message'=>'no se encontro el estudiante',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $data=[
            'student'=>$student,
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    public function destroy ($id){
        $student=Student::find($id);

        if(!$student){
            $data = [
                'message'=>'no se encontro el estudiante',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $student->delete();

        $data=[
            'student'=>'estudiante eliminado',
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    public function update(Request $request, $id){
        $student=Student::find($id);

        if(!$student){
            $data = [
                'message'=>'no se encontro el estudiante',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $validator = validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email',
            'phone'=>'required',
            'language'=>'required',
        ]);

        if($validator->fails()){
            $data=[
                'message'=>'Error en la validacion de datos',
                'errors'=> $validator->errors(),
                'status'=>400
            ];
            return response()->json($data, 400);
        }

        $student->name=$request->name;
        $student->email=$request->email;
        $student->phone=$request->phone;
        $student->language=$request->language;

        $student->save();

        $data=[
            'student'=>'estudiante actualizado',
            'status'=>200
        ];
        return response()->json($data, 200);
    }

    public function updatePartial(Request $request, $id){
        $student=Student::find($id);

        if(!$student){
            $data = [
                'message'=>'no se encontro el estudiante',
                'status'=>404
            ];
            return response()->json($data, 404);
        }

        $validator = validator::make($request->all(),[
            'name'=>'max:255',
            'email'=>'email|unique:student',
            'phone'=>'digits:10',
            'language'=>'in:English,Spanish,French',
        ]);

        if($validator->fails()){
            $data=[
                'message'=>'Error en la validacion de datos',
                'errors'=> $validator->errors(),
                'status'=>400
            ];
            return response()->json($data, 400);
        }

        if ($request->has('name')){
            $student->name=$request->name;
        }
        if ($request->has('email')){
            $student->email=$request->email;
        }
        if ($request->has('phone')){
            $student->phone=$request->phone;
        }
        if ($request->has('language')){
            $student->language=$request->language;
        }
        $student->save();

        $data=[
            'student'=>'estudiante actualizado',
            'status'=>200
        ];
        return response()->json($data, 200);

    }

}
