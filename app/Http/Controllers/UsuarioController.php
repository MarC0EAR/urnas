<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    private function checkGuest()
    {
        if (Auth::user()->fk_user_type == 3) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), null, null, null, [
                'ruta' => request()->path(),
                'metodo' => request()->method(),
                'motivo' => 'Invitado intentó acceder a gestión de usuarios'
            ]);
            abort(403, 'Acceso denegado');
        }
    }

    public function index(Request $request)
    {
        $verInactivos = $request->query('estado') === 'inactivos';

        $usuarios = User::with('rol')
            ->where('active', $verInactivos ? 0 : 1)
            ->paginate(10);
        
        return view('usuarios.index', compact('usuarios', 'verInactivos'));
    }

    public function store(Request $request)
    {
        $this->checkGuest();
        $currentUser = Auth::user(); 

        if ($request->fk_user_type == 2 && $currentUser->fk_user_type != 2) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', $currentUser->id, null, null, null, [
                'ruta' => request()->path(),
                'motivo' => 'Escalada de privilegios: Intento de crear perfil con rol Sistemas'
            ]);
            abort(403, 'No tienes permisos para crear usuarios de Sistemas.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'fk_user_type' => 'required|integer',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $nuevoUsuario = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'fk_user_type' => $request->fk_user_type,
            'password' => Hash::make($request->password),
            'active' => 1,
        ]);

       
        $descripcionFinal = 'El usuario ' . $currentUser->name . ' creó el perfil para: ' . $nuevoUsuario->name;

        Bitacora::registrarAccion('CREACION', $currentUser->id, 'users', $nuevoUsuario->id, null, [
            'descripcion' => $descripcionFinal
        ]);

        return redirect()->route('usuarios.index');
    }

   public function destroy(Request $request, User $usuario)
    {
        $this->checkGuest();
        $currentUser = Auth::user();

        // REGLA ESTRICTA: Admin (1) solo puede desactivarse a sí mismo o a Invitados (3)
        if ($currentUser->fk_user_type == 1) {
            $isEditingSelf = ($usuario->id == $currentUser->id);
            $isEditingType3 = ($usuario->fk_user_type == 3);

            if (!$isEditingSelf && !$isEditingType3) {
                Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'users', $usuario->id, null, [
                    'motivo' => 'Intento de desactivar un perfil protegido (Otro Administrador o Sistemas)'
                ]);
                abort(403, 'Solo puedes desactivar tu propio perfil o el de usuarios Invitados.');
            }
        }

        $request->validate(['description' => 'required|string|min:5|max:500']);

      
        $motivoFinal = 'El usuario ' . $currentUser->name . ' desactivó este usuario por: ' . $request->description;

        $oldValues = ['active' => $usuario->active, 'description' => $usuario->description];

        $usuario->update([
            'active'      => 0,
            'description' => $motivoFinal, // Guardamos la frase completa
        ]);

        Bitacora::registrarAccion('DESACTIVACION', Auth::id(), 'users', $usuario->id, $oldValues, [
            'active' => 0,
            'descripcion' => 'Desactivó al usuario: ' . $usuario->name,
            'motivo' => $motivoFinal // Enviamos la frase completa a la bitácora
        ]);

        return back()->with('status', 'Usuario desactivado correctamente.');
    }
    
    public function update(Request $request, User $usuario)
    {
        $this->checkGuest();
        $currentUser = Auth::user();

        // REGLA ESTRICTA DE EDICIÓN
        if ($currentUser->fk_user_type == 1) {
            $isEditingSelf = ($usuario->id == $currentUser->id);
            $isEditingType3 = ($usuario->fk_user_type == 3);

            // 1. Solo puede tocarse a sí mismo o a un Invitado (Esto cubre todos los campos: nombre, email, contraseña)
            if (!$isEditingSelf && !$isEditingType3) {
                Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'users', $usuario->id, null, [
                    'motivo' => 'Intento de modificar un perfil protegido (Otro Administrador o Sistemas)'
                ]);
                abort(403, 'Solo puedes modificar tu propio perfil o el de usuarios Invitados.');
            }

            // 2. Si es a sí mismo o a un invitado, NO puede cambiarles el rol a Sistemas (2)
            if ($request->fk_user_type == 2) {
                Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'users', $usuario->id, null, [
                    'motivo' => 'Escalada de privilegios: Intento de otorgar rol de Sistemas'
                ]);
                abort(403, 'No tienes permisos para asignar el rol de Sistemas.');
            }
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $usuario->id,
            'fk_user_type' => 'required|integer',
            'password' => 'nullable|string|min:8|confirmed', 
        ]);

        $oldValues = $usuario->only(['name', 'email', 'fk_user_type', 'active']);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'fk_user_type' => $request->fk_user_type,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'users', $usuario->id, $oldValues, $usuario->getChanges());
        
        return back();
    }

    public function activar(User $usuario)
    {
       
        if (auth()->user()->fk_user_type != 2) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'users', $usuario->id, null, [
                'motivo' => 'Intento de reactivar usuario sin permisos de Sistemas'
            ]);
            abort(403, 'Acceso denegado');
        }
        
        $oldValues = ['active' => $usuario->active];
        $usuario->update(['active' => 1]);
        
        Bitacora::registrarAccion('ACTIVACION', Auth::id(), 'users', $usuario->id, $oldValues, [
            'active' => 1,
            'descripcion' => 'Reactivó al usuario: ' . $usuario->name
        ]);
        
        return back();
    }
}