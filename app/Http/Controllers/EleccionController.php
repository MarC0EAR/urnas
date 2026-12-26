<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\Urn;
use App\Models\ElectionSlate;
use App\Models\ElectionSlateDetail;
use App\Models\Bitacora;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class EleccionController extends Controller
{
    // ==========================================
    // MÉTODOS PRIVADOS (AYUDANTES)
    // ==========================================

    private function checkPermissions()
    {
        if (!in_array(Auth::user()->fk_user_type, [1, 2])) {
            Bitacora::registrarAccion('ACCESO_DENEGADO', Auth::id(), null, null, null, [
                'ruta'   => request()->path(),
                'metodo' => request()->method(),
                'motivo' => 'Intento de modificar o acceder a entidad de elecciones sin permisos de administrador'
            ]);
            abort(403, 'No tienes permisos para realizar esta acción.');
        }
    }

    private function uploadImage($file, $name, $folder)
    {
        $filename = time() . '_' . preg_replace('/\s+/', '_', $name) . '.jpg';
        $destinationPath = public_path("img/{$folder}/uploads");

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $fullPath = $destinationPath . '/' . $filename;
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        $image->toJpeg(80)->save($fullPath);

        return "img/{$folder}/uploads/" . $filename;
    }

    /**
     * Busca el ID de una imagen por su ruta o la registra en la tabla 'images' si no existe.
     */
    private function resolveImageId(string $path, string $name, string $category, bool $isDefault = false): int
    {
        $existingId = DB::table('images')->where('path', $path)->value('id');
        if ($existingId) {
            return $existingId;
        }

        return DB::table('images')->insertGetId([
            'name'       => $name,
            'path'       => $path,
            'category'   => $category,
            'is_default' => $isDefault ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // ==========================================
    // MÓDULO DE ELECCIONES (URNAS)
    // ==========================================

    public function index(Request $request)
    {
        $estado = $request->query('estado', 'activos');
        $verInactivos = $estado === 'inactivos';

        try {
            $urnas = DB::table('v_urns_detail')
                ->join('urns', 'v_urns_detail.id', '=', 'urns.id')
                ->leftJoin('academic_levels', 'urns.fk_academic_levels', '=', 'academic_levels.id')
                ->select(
                    'v_urns_detail.*',
                    'urns.start_time',
                    'urns.closing_date',
                    'urns.closing_time',
                    'urns.fk_institution',
                    'urns.fk_academic_levels',
                    'academic_levels.academic_level',
                    'urns.fk_shift',
                    'urns.groups',
                    'urns.printer'
                )
                ->whereIn('v_urns_detail.active', $verInactivos ? [0] : [1, 2])
                ->get();
        } catch (\Throwable $e) {
            $urnas = DB::table('urns')
                ->leftJoin('institutions', 'urns.fk_institution', '=', 'institutions.id')
                ->leftJoin('shifts', 'urns.fk_shift', '=', 'shifts.id')
                ->leftJoin('academic_levels', 'urns.fk_academic_levels', '=', 'academic_levels.id')
                ->leftJoin('users', 'urns.fk_user_creation', '=', 'users.id')
                ->select(
                    'urns.*',
                    'institutions.name as institution_name',
                    'shifts.shift',
                    'academic_levels.academic_level',
                    'users.name as created_by_user'
                )
                ->whereIn('urns.active', $verInactivos ? [0] : [1, 2])
                ->get();
        }

        $instituciones = DB::table('institutions')->where('active', 1)->get();
        $turnos = DB::table('shifts')->where('active', 1)->get();
        $niveles = DB::table('academic_levels')->where('active', 1)->get();

        return view('elecciones.index', compact('urnas', 'verInactivos', 'instituciones', 'turnos', 'niveles'));
    }

    public function store(Request $request)
    {
        $this->checkPermissions();

        $request->validate([
            'fk_institution'     => 'required|integer',
            'fk_academic_levels' => 'required|integer',
            'fk_shift'           => 'required|integer',
            'groups'             => 'required|integer|min:1',
            'start_date'         => 'required|date',
            'start_time'         => 'required',
            'printer'            => 'nullable|boolean',
        ]);

        $lock = Cache::lock('crear_urna_user_' . Auth::id(), 5);

        if (!$lock->get()) {
            return redirect()->route('elecciones.index')
                ->with('success', 'La solicitud ya se está procesando.');
        }

        try {
            // Verificar si el usuario ya creó exactamente la misma urna en los últimos 10 segundos
            $urnaReciente = Urn::where('fk_institution', $request->fk_institution)
                ->where('fk_academic_levels', $request->fk_academic_levels)
                ->where('fk_shift', $request->fk_shift)
                ->where('groups', $request->groups)
                ->where('start_date', $request->start_date)
                ->where('fk_user_creation', Auth::id())
                ->where('registration_date', '>=', now()->subSeconds(10))
                ->latest('id')
                ->first();

            if ($urnaReciente) {
                return redirect()->route('elecciones.configurar', $urnaReciente->id)
                    ->with('success', "Elección registrada con folio: {$urnaReciente->folio}");
            }

            $ultimoId = Urn::max('id') ?? 0;
            $folio = "IEELIGE-" . date('Y') . "-" . str_pad($ultimoId + 1, 4, '0', STR_PAD_LEFT);

            $urna = Urn::create([
                'folio'              => $folio,
                'fk_institution'     => $request->fk_institution,
                'fk_academic_levels' => $request->fk_academic_levels,
                'fk_shift'           => $request->fk_shift,
                'groups'             => $request->groups,
                'registration_date'  => now(),
                'start_date'         => $request->start_date,
                'start_time'         => $request->start_time,
                'fk_user_creation'   => Auth::id(),
                'printer'            => $request->boolean('printer') ? 1 : 0,
                'active'             => 1
            ]);

            Bitacora::registrarAccion('CREACION', Auth::id(), 'urns', $urna->id, null, ['folio' => $folio]);

            return redirect()->route('elecciones.configurar', $urna->id)
                             ->with('success', "Elección registrada con folio: $folio");
        } finally {
            optional($lock)->release();
        }
    }

    public function update(Request $request, $id)
    {
        $this->checkPermissions();

        $request->validate([
            'fk_institution'     => 'required|integer',
            'fk_academic_levels' => 'required|integer',
            'fk_shift'           => 'required|integer',
            'groups'             => 'required|integer|min:1',
            'start_date'         => 'required|date',
            'start_time'         => 'required',
            'printer'            => 'nullable|boolean',
        ]);

        $urna = Urn::findOrFail($id);
        
        $oldValues = $urna->only([
            'fk_institution', 'fk_academic_levels', 'fk_shift', 'groups', 'start_date', 'start_time', 'printer'
        ]);
        
        $data = $request->only([
            'fk_institution', 'fk_academic_levels', 'fk_shift', 'groups', 'start_date', 'start_time'
        ]);
        $data['printer'] = $request->boolean('printer') ? 1 : 0;

        $urna->update($data);

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'urns', $id, $oldValues, $urna->getChanges());

        return redirect()->back()->with('success', 'Información de la elección actualizada correctamente.');
    }

    public function destroy($id)
    {
        $this->checkPermissions();
        
        $urna = Urn::findOrFail($id);
        $oldValues = ['active' => $urna->active];
        
        $urna->update(['active' => 0]);
        
        Bitacora::registrarAccion('DESACTIVACION', Auth::id(), 'urns', $id, $oldValues, ['active' => 0, 'descripcion' => 'Desactivó la elección']);
        
        return redirect()->back()->with('success', 'La elección ha sido desactivada y trasladada al historial de inactivas.');
    }

    public function activar($id)
    {
        $this->checkPermissions();
        
        $urna = Urn::findOrFail($id);
        $oldValues = ['active' => $urna->active];
        
        $urna->update(['active' => 1]);
        
        Bitacora::registrarAccion('ACTIVACION', Auth::id(), 'urns', $id, $oldValues, ['active' => 1, 'descripcion' => 'Reactivó la elección']);
        
        return redirect()->back()->with('success', 'La elección ha sido reactivada.');
    }

    // ==========================================
    // MÓDULO DE PLANILLAS
    // ==========================================

    public function configurar($id)
    {
        try {
            $urna = DB::table('v_urns_detail')->where('id', $id)->first();
        } catch (\Throwable $e) {
            $urna = DB::table('urns')
                ->leftJoin('institutions', 'urns.fk_institution', '=', 'institutions.id')
                ->leftJoin('shifts', 'urns.fk_shift', '=', 'shifts.id')
                ->select('urns.*', 'institutions.name as institution_name', 'shifts.shift')
                ->where('urns.id', $id)
                ->first();
        }

        if (!$urna) abort(404, 'La elección no existe.');

        $planillas = ElectionSlate::leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('election_slates.fk_urna', $id)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        $posiciones = DB::table('position_slate')->where('active', 1)->get();

        $precargadas = [
            'asterisco.png', 'circulo.png', 'cuadrado.png', 'dialogo.png', 
            'estrella.png', 'hexagono.png', 'igualdad.png', 'legalidad.png', 
            'libertad.png', 'participacion.png', 'respeto.png', 'rombo.png', 
            'triangulo.png'
        ];

        return view('elecciones.configurar', compact('urna', 'planillas', 'precargadas', 'posiciones'));
    }

    public function storePlanilla(Request $request, $id)
    {
        $this->checkPermissions();

        $request->validate([
            'name'            => 'required|string|max:255',
            'tipo_imagen'     => 'required|in:precargada,subir',
            'foto_precargada' => 'required_if:tipo_imagen,precargada',
            'foto_subida'     => 'required_if:tipo_imagen,subir|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096'
        ]);

        $lock = Cache::lock('crear_planilla_' . $id . '_' . Auth::id(), 5);
        if (!$lock->get()) {
            return redirect()->back()->with('success', 'La planilla ya se está guardando.');
        }

        try {
            if ($request->tipo_imagen === 'precargada') {
                $rutaFoto = 'img/planillas/' . $request->foto_precargada;
                $imageId = $this->resolveImageId($rutaFoto, $request->foto_precargada, 'slate', true);
            } else {
                $rutaFoto = $this->uploadImage($request->file('foto_subida'), $request->name, 'planillas');
                $imageId = $this->resolveImageId($rutaFoto, 'Slate_' . $request->name, 'slate', false);
            }

            $planilla = ElectionSlate::create([
                'fk_urna'  => $id,
                'name'     => $request->name,
                'fk_image' => $imageId,
                'active'   => 1
            ]);

            Bitacora::registrarAccion('CREACION', Auth::id(), 'election_slates', $planilla->id, null, ['nombre' => $request->name, 'fk_urna' => $id]);

            return redirect()->back()->with('success', 'Planilla agregada correctamente.');
        } finally {
            optional($lock)->release();
        }
    }

    public function updatePlanilla(Request $request, $id)
    {
        $this->checkPermissions();

        $request->validate([
            'name'             => 'required|string|max:255',
            'tipo_imagen_edit' => 'required|in:mantener,precargada,subir',
            'foto_precargada'  => 'required_if:tipo_imagen_edit,precargada',
            'foto_subida'      => 'required_if:tipo_imagen_edit,subir|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096'
        ]);

        $planilla = ElectionSlate::findOrFail($id);
        $oldValues = ['name' => $planilla->name, 'fk_image' => $planilla->fk_image];
        
        $updateData = ['name' => $request->name];

        if ($request->tipo_imagen_edit === 'precargada' && $request->filled('foto_precargada')) {
            $rutaFoto = 'img/planillas/' . $request->foto_precargada;
            $updateData['fk_image'] = $this->resolveImageId($rutaFoto, $request->foto_precargada, 'slate', true);
        } elseif ($request->tipo_imagen_edit === 'subir' && $request->hasFile('foto_subida')) {
            $rutaFoto = $this->uploadImage($request->file('foto_subida'), $request->name, 'planillas');
            $updateData['fk_image'] = $this->resolveImageId($rutaFoto, 'Slate_' . $request->name, 'slate', false);
        }

        $planilla->forceFill($updateData)->save();

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'election_slates', $id, $oldValues, $planilla->getChanges());

        return redirect()->back()->with('success', 'Planilla actualizada correctamente.');
    }

    public function destroyPlanilla($id)
    {
        $this->checkPermissions();

        DB::transaction(function () use ($id) {
            $planilla = ElectionSlate::findOrFail($id);
            
            $votosEliminados = DB::table('votes')->where('fk_election_slate', $id)->value('votes');
            $oldValues = [
                'nombre'           => $planilla->name,
                'votos_destruidos' => $votosEliminados ?? 0
            ];

            DB::table('votes')->where('fk_election_slate', $id)->delete();

            $miembros = ElectionSlateDetail::where('fk_election_slate', $id)->get();
            foreach ($miembros as $miembro) {
                $miembro->delete();
            }
            
            $planilla->delete();
            
            Bitacora::registrarAccion('BORRADO', Auth::id(), 'election_slates', $id, $oldValues, ['descripcion' => 'Planilla y sus miembros eliminados en cascada']);
        });

        return redirect()->back()->with('success', 'Planilla y candidatos eliminados correctamente.');
    }

    // ==========================================
    // MÓDULO DE MIEMBROS (CANDIDATOS)
    // ==========================================

    public function miembrosIndex($idPlanilla)
    {
        $planilla = ElectionSlate::leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->select('election_slates.*', 'images.path as photo')
            ->findOrFail($idPlanilla);

        $urna = Urn::findOrFail($planilla->fk_urna);

        $miembros = DB::table('election_slate_details')
            ->join('position_slate', 'election_slate_details.fk_position_slate', '=', 'position_slate.id')
            ->leftJoin('images', 'election_slate_details.fk_image', '=', 'images.id')
            ->where('fk_election_slate', $idPlanilla)
            ->select('election_slate_details.*', 'position_slate.position as cargo', 'images.path as photo')
            ->get();

        $posiciones = DB::table('position_slate')->where('active', 1)->get();

        return view('elecciones.miembros', compact('planilla', 'urna', 'miembros', 'posiciones'));
    }

    public function storeMiembro(Request $request, $idPlanilla)
    {
        $this->checkPermissions();

        $request->validate([
            'name'              => 'required|string|max:255',
            'fk_position_slate' => 'required|integer',
            'gender'            => 'required|in:Hombre,Mujer',
            'tipo_foto'         => 'required|in:default,subir',
            'foto_subida'       => 'required_if:tipo_foto,subir|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096'
        ]);

        $lock = Cache::lock('crear_miembro_' . $idPlanilla . '_' . Auth::id(), 5);
        if (!$lock->get()) {
            return redirect()->back()->with('success', 'El candidato ya se está registrando.');
        }

        try {
            if ($request->tipo_foto === 'default') {
                $rutaFoto = $request->gender === 'Hombre' ? 'img/candidatos/default_hombre.png' : 'img/candidatos/default_mujer.png';
                $nombreDefault = $request->gender === 'Hombre' ? 'Default Male' : 'Default Female';
                $imageId = $this->resolveImageId($rutaFoto, $nombreDefault, 'candidate', true);
            } else {
                $rutaFoto = $this->uploadImage($request->file('foto_subida'), $request->name, 'candidatos');
                $imageId = $this->resolveImageId($rutaFoto, 'Candidate_' . $request->name, 'candidate', false);
            }

            $miembro = ElectionSlateDetail::create([
                'fk_election_slate' => $idPlanilla,
                'fk_position_slate' => $request->fk_position_slate,
                'name'              => $request->name,
                'gender'            => $request->gender,
                'fk_image'          => $imageId,
                'active'            => 1
            ]);

            Bitacora::registrarAccion('CREACION', Auth::id(), 'election_slate_details', $miembro->id, null, ['nombre' => $request->name, 'fk_election_slate' => $idPlanilla]);

            return redirect()->back()->with('success', 'Miembro registrado correctamente.');
        } finally {
            optional($lock)->release();
        }
    }

    public function updateMiembro(Request $request, $id)
    {
        $this->checkPermissions();

        $request->validate([
            'name'              => 'required|string|max:255',
            'fk_position_slate' => 'required|integer',
            'gender'            => 'required|in:Hombre,Mujer',
            'tipo_foto_edit'    => 'required|in:mantener,default,subir',
            'foto_subida'       => 'required_if:tipo_foto_edit,subir|image|mimes:jpeg,png,jpg,gif,webp,bmp,svg,avif|max:4096'
        ]);

        $miembro = ElectionSlateDetail::findOrFail($id);
        $oldValues = $miembro->only(['name', 'fk_position_slate', 'gender', 'fk_image']);

        $updateData = $request->only(['name', 'fk_position_slate', 'gender']);

        if ($request->tipo_foto_edit === 'default') {
            $rutaFoto = $request->gender === 'Hombre' ? 'img/candidatos/default_hombre.png' : 'img/candidatos/default_mujer.png';
            $nombreDefault = $request->gender === 'Hombre' ? 'Default Male' : 'Default Female';
            $updateData['fk_image'] = $this->resolveImageId($rutaFoto, $nombreDefault, 'candidate', true);
        } elseif ($request->tipo_foto_edit === 'subir' && $request->hasFile('foto_subida')) {
            $rutaFoto = $this->uploadImage($request->file('foto_subida'), $request->name, 'candidatos');
            $updateData['fk_image'] = $this->resolveImageId($rutaFoto, 'Candidate_' . $request->name, 'candidate', false);
        }

        $miembro->forceFill($updateData)->save();

        Bitacora::registrarAccion('ACTUALIZACION', Auth::id(), 'election_slate_details', $id, $oldValues, $miembro->getChanges());

        return redirect()->back()->with('success', 'Candidato actualizado correctamente.');
    }

    public function destroyMiembro($id)
    {
        $this->checkPermissions();
        
        $miembro = ElectionSlateDetail::findOrFail($id);
        $oldValues = $miembro->only(['name', 'fk_position_slate']);
        
        $miembro->delete();
        Bitacora::registrarAccion('BORRADO', Auth::id(), 'election_slate_details', $id, $oldValues, ['descripcion' => 'Candidato eliminado de la planilla']);
        
        return redirect()->back()->with('success', 'Candidato eliminado de la planilla.');
    }
   
    // =========================================================
    // EXPORTAR / IMPORTAR
    // =========================================================

    public function exportar($id)
    {
        if (!class_exists(\ZipArchive::class)) {
            return back()->withErrors(['Error' => 'La extensión ZipArchive de PHP no está habilitada en el servidor.']);
        }

        $eleccion = DB::table('urns')->where('id', $id)->first();

        if (!$eleccion) {
            return back()->withErrors(['Error' => 'Elección no encontrada']);
        }

        $planillas = DB::table('election_slates')
            ->leftJoin('images', 'election_slates.fk_image', '=', 'images.id')
            ->where('fk_urna', $id)
            ->select('election_slates.*', 'images.path as photo')
            ->get();

        $archivosParaZip = [];
        $planillasExport = [];

        foreach ($planillas as $planilla) {
            $slateZipPath = null;
            if (!empty($planilla->photo)) {
                $fullSlatePath = public_path($planilla->photo);
                if (file_exists($fullSlatePath) && is_file($fullSlatePath)) {
                    $ext = pathinfo($fullSlatePath, PATHINFO_EXTENSION) ?: 'jpg';
                    $slateZipPath = 'imagenes/planillas/slate_' . $planilla->id . '_' . Str::random(6) . '.' . $ext;
                    $archivosParaZip[$slateZipPath] = $fullSlatePath;
                }
            }

            $miembros = DB::table('election_slate_details')
                ->leftJoin('images', 'election_slate_details.fk_image', '=', 'images.id')
                ->where('fk_election_slate', $planilla->id)
                ->select('election_slate_details.*', 'images.path as photo')
                ->get();

            $miembrosExport = [];
            foreach ($miembros as $miembro) {
                $candZipPath = null;
                if (!empty($miembro->photo)) {
                    $fullCandPath = public_path($miembro->photo);
                    if (file_exists($fullCandPath) && is_file($fullCandPath)) {
                        $ext = pathinfo($fullCandPath, PATHINFO_EXTENSION) ?: 'jpg';
                        $candZipPath = 'imagenes/candidatos/cand_' . $miembro->id . '_' . Str::random(6) . '.' . $ext;
                        $archivosParaZip[$candZipPath] = $fullCandPath;
                    }
                }

                $miembrosExport[] = [
                    'name'              => $miembro->name,
                    'fk_position_slate' => $miembro->fk_position_slate,
                    'gender'            => $miembro->gender,
                    'photo'             => $miembro->photo,
                    'zip_photo'         => $candZipPath,
                ];
            }

            $planillasExport[] = [
                'name'      => $planilla->name,
                'photo'     => $planilla->photo,
                'zip_photo' => $slateZipPath,
                'miembros'  => $miembrosExport,
            ];
        }

        $datosExportacion = [
            'tipo_exportacion' => 'ieelige_eleccion',
            'version'          => 2,
            'urna' => [
                'folio'              => $eleccion->folio,
                'fk_institution'     => $eleccion->fk_institution,
                'fk_shift'           => $eleccion->fk_shift,
                'groups'             => $eleccion->groups,
                'fk_academic_levels' => $eleccion->fk_academic_levels,
                'printer'            => $eleccion->printer ?? 0,
            ],
            'planillas' => $planillasExport,
        ];

        $tempDir = storage_path('app/temp_exports');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $nombreBase = 'eleccion_' . Str::slug($eleccion->folio) . '_' . time();
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . $nombreBase . '.zip';

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return back()->withErrors(['Error' => 'No se pudo generar el archivo ZIP de exportación.']);
        }

        $jsonContent = json_encode($datosExportacion, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $zip->addFromString('eleccion.json', $jsonContent);

        foreach ($archivosParaZip as $zipEntryName => $diskSourcePath) {
            $zip->addFile($diskSourcePath, $zipEntryName);
        }

        $zip->close();

        Bitacora::registrarAccion('EXPORTAR_ELECCION', Auth::id(), 'urns', $eleccion->id, null, [
            'descripcion' => 'Exportó la urna con folio: ' . $eleccion->folio . ' (incluyendo imágenes en ZIP)',
        ]);

        return response()->download($zipPath, $nombreBase . '.zip')->deleteFileAfterSend(true);
    }

    public function importar(Request $request)
    {
        $this->checkPermissions();

        $request->validate([
            'archivo_json' => 'required|file|max:20480',
        ]);

        $lock = Cache::lock('importar_urna_user_' . Auth::id(), 5);
        if (!$lock->get()) {
            return redirect()->route('elecciones.index')->with('success', 'La importación ya está en curso.');
        }

        $tempExtractDir = null;

        try {
            $uploadedFile = $request->file('archivo_json');
            $extension = strtolower($uploadedFile->getClientOriginalExtension());
            $datos = null;
            $zipInstance = null;

            if ($extension === 'zip') {
                if (!class_exists(\ZipArchive::class)) {
                    return back()->withErrors(['archivo_json' => 'La extensión ZipArchive de PHP no está habilitada para leer archivos ZIP.']);
                }

                $zipInstance = new \ZipArchive();
                if ($zipInstance->open($uploadedFile->getRealPath()) !== true) {
                    return back()->withErrors(['archivo_json' => 'No se pudo abrir el archivo ZIP seleccionado.']);
                }

                $jsonRaw = $zipInstance->getFromName('eleccion.json');
                if ($jsonRaw === false) {
                    $zipInstance->close();
                    return back()->withErrors(['archivo_json' => 'El archivo ZIP no contiene eleccion.json.']);
                }

                $datos = json_decode($jsonRaw, true);
            } else {
                $contenido = file_get_contents($uploadedFile->getRealPath());
                $datos = json_decode($contenido, true);
            }

            if (!$datos || !isset($datos['tipo_exportacion']) || $datos['tipo_exportacion'] !== 'ieelige_eleccion') {
                if ($zipInstance) {
                    $zipInstance->close();
                }
                return back()->withErrors(['archivo_json' => 'El archivo no tiene un formato válido de IEElige.']);
            }

            DB::beginTransaction();

            $urnaData = $datos['urna'];

            $nuevaEleccionId = DB::table('urns')->insertGetId([
                'folio'              => $urnaData['folio'] . '-COPIA-' . rand(100, 999),
                'fk_institution'     => $urnaData['fk_institution'],
                'fk_shift'           => $urnaData['fk_shift'],
                'groups'             => $urnaData['groups'],
                'registration_date'  => now(),
                'fk_user_creation'   => Auth::id(),
                'fk_academic_levels' => $urnaData['fk_academic_levels'],
                'printer'            => $urnaData['printer'] ?? 0,
                'active'             => 1,
            ]);

            if (isset($datos['planillas'])) {
                foreach ($datos['planillas'] as $pData) {
                    $slateImgId = null;

                    if ($zipInstance && !empty($pData['zip_photo'])) {
                        $bytes = $zipInstance->getFromName($pData['zip_photo']);
                        if ($bytes !== false) {
                            $ext = pathinfo($pData['zip_photo'], PATHINFO_EXTENSION) ?: 'jpg';
                            $slugName = Str::slug($pData['name']) ?: 'planilla';
                            $destRel = 'img/planillas/uploads/' . time() . '_' . Str::random(6) . '_' . $slugName . '.' . $ext;
                            $destFull = public_path($destRel);
                            if (!file_exists(dirname($destFull))) {
                                mkdir(dirname($destFull), 0755, true);
                            }
                            file_put_contents($destFull, $bytes);
                            $slateImgId = $this->resolveImageId($destRel, 'Imported_Slate_' . $pData['name'], 'slate', false);
                        }
                    }

                    if (!$slateImgId && !empty($pData['photo'])) {
                        $slateImgId = $this->resolveImageId($pData['photo'], 'Imported_Slate_' . $pData['name'], 'slate', true);
                    }

                    $nuevaPlanillaId = DB::table('election_slates')->insertGetId([
                        'fk_urna'  => $nuevaEleccionId,
                        'name'     => $pData['name'],
                        'fk_image' => $slateImgId,
                        'active'   => 1,
                    ]);

                    if (isset($pData['miembros'])) {
                        foreach ($pData['miembros'] as $mData) {
                            $candImgId = null;

                            if ($zipInstance && !empty($mData['zip_photo'])) {
                                $bytes = $zipInstance->getFromName($mData['zip_photo']);
                                if ($bytes !== false) {
                                    $ext = pathinfo($mData['zip_photo'], PATHINFO_EXTENSION) ?: 'jpg';
                                    $slugName = Str::slug($mData['name']) ?: 'candidato';
                                    $destRel = 'img/candidatos/uploads/' . time() . '_' . Str::random(6) . '_' . $slugName . '.' . $ext;
                                    $destFull = public_path($destRel);
                                    if (!file_exists(dirname($destFull))) {
                                        mkdir(dirname($destFull), 0755, true);
                                    }
                                    file_put_contents($destFull, $bytes);
                                    $candImgId = $this->resolveImageId($destRel, 'Imported_Cand_' . $mData['name'], 'candidate', false);
                                }
                            }

                            if (!$candImgId && !empty($mData['photo'])) {
                                $candImgId = $this->resolveImageId($mData['photo'], 'Imported_Cand_' . $mData['name'], 'candidate', true);
                            }

                            DB::table('election_slate_details')->insert([
                                'fk_election_slate' => $nuevaPlanillaId,
                                'fk_position_slate' => $mData['fk_position_slate'],
                                'name'              => $mData['name'],
                                'gender'            => $mData['gender'],
                                'fk_image'          => $candImgId,
                                'active'            => 1,
                            ]);
                        }
                    }
                }
            }

            if ($zipInstance) {
                $zipInstance->close();
            }

            Bitacora::registrarAccion('IMPORTAR_ELECCION', Auth::id(), 'urns', $nuevaEleccionId, null, [
                'descripcion' => 'Importó la elección. Folio original: ' . $urnaData['folio'],
            ]);

            DB::commit();
            return redirect()->route('elecciones.index')->with('success', '¡Elección importada exitosamente!');
        } catch (\Throwable $e) {
            if (isset($zipInstance) && $zipInstance instanceof \ZipArchive) {
                @$zipInstance->close();
            }
            DB::rollBack();
            return back()->withErrors(['archivo_json' => 'Error al importar: ' . $e->getMessage()]);
        } finally {
            optional($lock)->release();
        }
    }
}