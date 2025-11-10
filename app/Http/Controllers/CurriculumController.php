<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;

class CurriculumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $curriculums = Curriculum::all(); // eloquent, da un array con todos los datos de la tabla
        return view('app.curriculums.index', ['curriculums' => $curriculums]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View{

        return view('app.curriculums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse {
        // eloquent ORM
        // Queda validar los datos de entrada

        $curriculum = new Curriculum($request->all()); 
        $result = false;
        try {
            $result = $curriculum->save(); // eloquent, inserta objeto en la tabla
            $txtmessage = 'Se ha añadido correctamente el curriculum.';
        } catch(UniqueConstraintViolationException $e) {
            $txtmessage = 'Clave única.';
        } catch(QueryException $e) {
            $txtmessage = 'Campo null 👍.';
        } catch(\Exception $e) {
            $txtmessage = 'Error fatal';
        }

        $message = [
            'mensajeTexto' => $txtmessage,
        ];
        if($result){
            // Si me llega el archivo, lo subo y lo guardo
            if($request->hasFile('fotografia')){
                $this->upload($request,$curriculum);
                $curriculum->fotografia = $ruta;
                $curriculum->save();
            }
            return redirect() -> route('main')->with($message);
            // ->with($message) -> estos datos se guardan en la sesión
        }else{
            return back()->withInput()->withErrors($message);
        }
    }
    private function upload(Request $request, Curriculum $curriculum){
            $fotografia = $request->file('fotografia');
            $ruta = $fotografia->storeAs('curriculum',$curriculum->id . '_1' . $fotografia->getClientOriginalExtension(),'public');
            $curriculum->fotografia = $ruta;
            $curriculum->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(Curriculum $curriculum): View{
        return view('app.curriculums.show', ['curriculum' => $curriculum]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Curriculum $curriculum): View{
        return view ('app.curriculums.edit',['curriculum' =>$curriculum]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Curriculum $curriculum){
        $result = false;
        if($request->deleteImage == 'true'){
                $curriculum->fotografia = null;
                //borrar la imagen 
            }
            $curriculum->fill($request->all());
            try {
            if($request->hasFile('fotografia')){
                $this->upload($request,$curriculum);
                $curriculum->fotografia = $ruta;
                $curriculum->save();
            }
                $result = $curriculum->save();
                $txtmessage = 'The haircut has been edited.';
            } catch(UniqueConstraintViolationException $e) {
                $txtmessage = 'Primary key.';
            } catch(QueryException $e) {
                $txtmessage = 'Null  value👍.';
            } catch(\Exception $e) {
                $txtmessage = 'Fatal error';
            }

            $message = [
                'mensajeTexto' => $txtmessage,
            ];
            if($result){
                return redirect()->route('main')->with($message);
            } else {
                return back()->withInput()->withErrors($message);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Curriculum $curriculum)
    {
        try{
            $result = $curriculum->delete();
            $textmessage='El curriculum se ha eliminado';
        }
        catch(\Exception $e){
            $result = false;
            $textmessage='El curriculum no se ha eliminado';
        }
        $message = [
            'messajeTexto' => $textmessage,
        ];
        if($result){
                return redirect()->route('main')->with($message);
            } else {
                return back()->withInput()->withErrors($message);
            }
    }
    
}
