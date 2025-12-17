<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reabastecimiento;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class ConsultaLogisticaController extends Controller
{
    // Mostrar la vista de reabastecimiento según el rol
    public function index()
    {
        // Obtener el usuario autenticado
        $usuario = Usuario::where('id', session('idUsuario'))->first();

        // Obtener los roles del usuario desde la tabla rol_usuarios
        $rolesUsuario = \DB::table('000duna.rol_usuarios')
            ->where('idUsuario', session('idUsuario'))
            ->pluck('idRol')
            ->toArray();

        // Obtener los registros de reabastecimiento
        $reabastecimientos = Reabastecimiento::with('usuario')->get();
        return view('reabastecimiento.indexConsultaReabastecimiento', compact('usuario', 'reabastecimientos', 'rolesUsuario'));
    }


    public function indexReabastecimiento(Request $request)
    {
        // Obtener el usuario autenticado con todos sus roles
        $usuario = Usuario::where('id', session('idUsuario'))->first();

        // Obtener y ordenar los pasillos únicos de menor a mayor
        $pasillos = Reabastecimiento::distinct()
            ->pluck('pasillo')
            ->sortBy(function ($pasillo) {
                return (int) filter_var($pasillo, FILTER_SANITIZE_NUMBER_INT);
            });

        // Filtrar por pasillo si se ha seleccionado uno
        $query = Reabastecimiento::with('usuario');

        if ($request->has('pasillo') && !empty($request->pasillo)) {
            $query->where('pasillo', $request->pasillo);
        }

        $reabastecimientos = $query->get();

        return view('reabastecimiento.reabastecimiento', compact('usuario', 'reabastecimientos', 'pasillos'));
    }


    // Guardar un nuevo registro (para separador)
    public function store(Request $request)
    {
        $usuarioId = session('idUsuario');

        if (!$usuarioId) {
            return redirect()->route('login.index')->with('error', 'Debe iniciar sesión.');
        }

        $request->validate([
            'pasillo' => 'required|string|max:10',
            'posicion' => 'required|string|max:10',
            'articulo' => 'required|string|max:50',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Verificar si el artículo ya existe en la misma posición y pasillo
        $reabastecimientoExistente = Reabastecimiento::where([
            ['pasillo', $request->pasillo],
            ['posicion', $request->posicion],
            ['articulo', $request->articulo],
        ])->first();

        if ($reabastecimientoExistente) {
            // Si ya existe, actualizar la cantidad
            $reabastecimientoExistente->increment('cantidad', $request->cantidad);
        } else {
            // Si no existe, crear un nuevo registro
            Reabastecimiento::create([
                'pasillo' => $request->pasillo,
                'posicion' => $request->posicion,
                'articulo' => $request->articulo,
                'cantidad' => $request->cantidad,
                'estado' => 'PENDIENTE',
                'usuario_id' => $usuarioId,
            ]);
        }

        // Refrescar los roles en sesión
        $rolesUsuario = \DB::table('000duna.rol_usuarios')
            ->where('idUsuario', $usuarioId)
            ->pluck('idRol')
            ->toArray();

        session(['rolesUsuario' => $rolesUsuario]);

        return redirect()->route('indexConsultaReabastecimiento.index')->with('success', 'Artículo agregado o actualizado correctamente.');
    }

    // Actualizar estado a "ABASTECIDO" (para montacarguista)
    public function update($id)
    {
        $reabastecimiento = Reabastecimiento::findOrFail($id);
        $reabastecimiento->estado = 'ABASTECIDO';
        $reabastecimiento->save();

        return redirect()->route('reabastecimiento.index')->with('success', 'Estado actualizado.');
    }
}
