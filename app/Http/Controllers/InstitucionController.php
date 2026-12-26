<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Municipality;
use App\Models\Bitacora;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class InstitucionController extends Controller
{
    // ==========================================
    // MÉTODOS PRIVADOS (AYUDANTES)
    // ==========================================

    private function checkPermissions()
    {
        if (!in_array(Auth::user()->fk_user_type, [1, 2])) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), null, null, null, [
                'ruta' => request()->path(),
                'metodo' => request()->method(),
                'motivo' => 'Invitado intentó modificar instituciones'
            ]);
            abort(403, 'Acceso denegado: Los invitados se encuentran en modo de solo lectura.');
        }
    }

    private function uploadShield($file, $name)
    {
        $cleanName = preg_replace('/[^A-Za-z0-9_-]/', '_', $name);
        $cleanName = preg_replace('/_+/', '_', trim($cleanName, '_'));
        $cleanName = $cleanName !== '' ? $cleanName : 'institucion';

        $filename = time() . '_' . $cleanName . '.jpg';
        $destinationPath = public_path('logos');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        $image->toJpeg(80)->save($destinationPath . DIRECTORY_SEPARATOR . $filename);

        return $filename;
    }

    private function resolveInstitutionImageId(string $filename, string $name, bool $isDefault = false): int
    {
        $existingId = DB::table('images')
            ->where('category', 'institution')
            ->whereIn('path', [$filename, 'logos/' . $filename])
            ->value('id');

        if ($existingId) {
            return $existingId;
        }

        return DB::table('images')->insertGetId([
            'name'       => $name,
            'path'       => $filename,
            'category'   => 'institution',
            'is_default' => $isDefault ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // ==========================================
    // MÓDULO DE INSTITUCIONES
    // ==========================================

    public function index(Request $request)
    {
        $verInactivos = $request->query('estado') === 'inactivos';

        $instituciones = Institution::with(['municipality'])
            ->leftJoin('images', 'institutions.fk_image', '=', 'images.id')
            ->select(
                'institutions.*',
                DB::raw("REPLACE(COALESCE(images.path, 'default.png'), 'logos/', '') as shield")
            )
            ->where('institutions.active', $verInactivos ? 0 : 1)
            ->get();

        $municipios = Municipality::where('active', 1)->get();

        return view('instituciones.index', compact('instituciones', 'verInactivos', 'municipios'));
    }

    public function store(Request $request)
    {
        $this->checkPermissions();

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'address'         => 'required|string|max:512',
            'fk_municipality' => 'required|integer',
            'shield'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096',
        ]);

        if ($request->hasFile('shield')) {
            $filename = $this->uploadShield($request->file('shield'), $request->name);
            $imageId = $this->resolveInstitutionImageId($filename, 'Shield_' . $request->name, false);
        } else {
            $imageId = $this->resolveInstitutionImageId('default.png', 'Default Institution', true);
        }

        $institucion = Institution::create([
            'name'            => $validated['name'],
            'address'         => $validated['address'],
            'fk_municipality' => $validated['fk_municipality'],
            'fk_image'        => $imageId,
            'active'          => 1,
        ]);

        Bitacora::registrarAccion('CREACION', Auth::id(), 'institutions', $institucion->id, null, ['nombre' => $request->name]);

        return back();
    }

    public function update(Request $request, Institution $institution)
    {
        $this->checkPermissions();

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'address'         => 'required|string|max:512',
            'fk_municipality' => 'required|integer',
            'shield'          => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096',
        ]);

        $oldValues = $institution->only(['name', 'address', 'fk_municipality', 'fk_image', 'active']);

        $dataToUpdate = [
            'name'            => $validated['name'],
            'address'         => $validated['address'],
            'fk_municipality' => $validated['fk_municipality'],
        ];

        if ($request->hasFile('shield')) {
            if ($institution->fk_image) {
                $oldImg = DB::table('images')->where('id', $institution->fk_image)->first();
                if ($oldImg && !$oldImg->is_default) {
                    $cleanOldFile = str_replace('logos/', '', $oldImg->path);
                    $oldPath = public_path('logos/' . $cleanOldFile);
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
            }

            $filename = $this->uploadShield($request->file('shield'), $request->name);
            $dataToUpdate['fk_image'] = $this->resolveInstitutionImageId($filename, 'Shield_' . $request->name, false);
        }

        $institution->update($dataToUpdate);

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'institutions', $institution->id, $oldValues, $institution->getChanges());

        return back();
    }

    public function destroy(Institution $institution)
    {
        $this->checkPermissions();

        $oldValues = ['active' => $institution->active];
        $institution->update(['active' => 0]);

        Bitacora::registrarAccion('DESACTIVACION', Auth::id(), 'institutions', $institution->id, $oldValues, [
            'active' => 0,
            'descripcion' => 'Desactivó la institución: ' . $institution->name
        ]);

        return back();
    }

    public function activar(Institution $institution)
    {
        if (Auth::user()->fk_user_type != 2) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), 'institutions', $institution->id, null, [
                'ruta' => request()->path(),
                'motivo' => 'Intento de reactivar institución sin privilegios de desarrollador'
            ]);
            abort(403, 'Acceso denegado: Solo los desarrolladores pueden reactivar instituciones.');
        }

        $oldValues = ['active' => $institution->active];
        $institution->update(['active' => 1]);

        Bitacora::registrarAccion('ACTIVACION', Auth::id(), 'institutions', $institution->id, $oldValues, [
            'active' => 1,
            'descripcion' => 'Reactivó la institución: ' . $institution->name
        ]);

        return back();
    }

    public function generarPDF()
    {
        $instituciones = Institution::with(['municipality'])
            ->leftJoin('images', 'institutions.fk_image', '=', 'images.id')
            ->select(
                'institutions.*',
                DB::raw("REPLACE(COALESCE(images.path, 'default.png'), 'logos/', '') as shield")
            )
            ->where('institutions.active', 1)
            ->get();

        $pdf = Pdf::loadView('instituciones.pdf', compact('instituciones'));

        Bitacora::registrarAccion('EXPORTAR_PDF', Auth::id(), 'institutions');

        return $pdf->stream('padron_instituciones.pdf');
    }
}