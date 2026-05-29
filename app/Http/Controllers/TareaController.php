<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    // READ — Mostrar todas las tareas con búsqueda y filtros
    public function index(Request $request)
    {
        $busqueda = $request->input('busqueda');
        $estado = $request->input('estado');

        $tareas = Tarea::query()

            ->when($busqueda, function ($query, $busqueda) {

                $query->where(function ($q) use ($busqueda) {

                    $q->where(
                        'titulo',
                        'LIKE',
                        '%' . $busqueda . '%'
                    )
                    ->orWhere(
                        'descripcion',
                        'LIKE',
                        '%' . $busqueda . '%'
                    );

                });

            })

            ->when($estado, function ($query, $estado) {

                $query->where(
                    'estado',
                    $estado
                );

            })

            ->orderBy(
                'created_at',
                'desc'
            )

            ->get();

        return view(
            'tareas.index',
            compact(
                'tareas',
                'busqueda',
                'estado'
            )
        );
    }

    // CREATE — Mostrar formulario vacío
    public function create()
    {
        return view('tareas.create');
    }

    // STORE — Guardar nueva tarea
    public function store(Request $request)
    {
        $request->validate([

            'titulo' =>
                'required|max:200',

            'descripcion' =>
                'nullable|max:500',

            'estado' =>
                'required|in:pendiente,en_progreso,completada',

        ]);

        Tarea::create([

            'titulo' =>
                $request->input('titulo'),

            'descripcion' =>
                $request->input('descripcion'),

            'estado' =>
                $request->input('estado'),

        ]);

        return redirect('/tareas')
            ->with(
                'exito',
                'Tarea creada correctamente.'
            );
    }

    // EDIT — Mostrar formulario con datos actuales
    public function edit($id)
    {
        $tarea = Tarea::findOrFail($id);

        return view(
            'tareas.edit',
            compact('tarea')
        );
    }

    // UPDATE — Guardar cambios
    public function update(
        Request $request,
        $id
    ) {
        $tarea = Tarea::findOrFail($id);

        $request->validate([

            'titulo' =>
                'required|max:200',

            'descripcion' =>
                'nullable|max:500',

            'estado' =>
                'required|in:pendiente,en_progreso,completada',

        ]);

        $tarea->update([

            'titulo' =>
                $request->input('titulo'),

            'descripcion' =>
                $request->input('descripcion'),

            'estado' =>
                $request->input('estado'),

        ]);

        return redirect('/tareas')
            ->with(
                'exito',
                'Tarea actualizada correctamente.'
            );
    }

    // DESTROY — Eliminar tarea
    public function destroy($id)
    {
        $tarea = Tarea::findOrFail($id);

        $tarea->delete();

        return redirect('/tareas')
            ->with(
                'exito',
                'Tarea eliminada correctamente.'
            );
    }
}

