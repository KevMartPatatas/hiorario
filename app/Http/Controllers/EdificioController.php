<?php

namespace App\Http\Controllers;

use App\Models\Edificio;
use App\Http\Requests\StoreEdificioRequest;
use App\Http\Requests\UpdateEdificioRequest;

class EdificioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Esto trae TODOS los edificios de la base de datos
        $edificios = Edificio::all();
        
        // Los devuelve en formato JSON
        return response()->json($edificios);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEdificioRequest $request)
    {
        // 1. Creamos un nuevo edificio en blanco
        $edificio = new Edificio();
        
        // 2. Le asignamos el nombre que mandaste desde Postman
        $edificio->nombre = $request->nombre;
        
        // 3. Lo guardamos en la base de datos
        $edificio->save();

        // 4. Te devolvemos el edificio recién creado para que lo veas (con código 201 de 'Creado')
        return response()->json($edificio, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // 1. Buscamos el edificio por su ID y cargamos sus aulas
        $edificio = Edificio::with('aulas')->find($id);

        // 2. Devolvemos la información en formato JSON
        return response()->json($edificio);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEdificioRequest $request, $id)
    {
        // 1. Buscamos el edificio por su ID
        $edificio = Edificio::find($id);

        // Si no existe, avisamos con un error 404
        if (!$edificio) {
            return response()->json(['error' => 'Edificio no encontrado'], 404);
        }

        // 2. Le ponemos el nuevo nombre que viene desde Postman
        $edificio->nombre = $request->nombre;

        // 3. Guardamos los cambios
        $edificio->save();

        // 4. Devolvemos el edificio ya actualizado
        return response()->json($edificio);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // 1. Buscamos el edificio que queremos eliminar
        $edificio = Edificio::find($id);

        // Si ya no existe (o ya lo borraste antes), mandamos error
        if (!$edificio) {
            return response()->json(['error' => 'Edificio no encontrado'], 404);
        }

        // 2. ¡Lo eliminamos de la base de datos!
        $edificio->delete();

        // 3. Devolvemos un mensaje de confirmación
        return response()->json(['mensaje' => 'Edificio eliminado correctamente']);
    }
}
