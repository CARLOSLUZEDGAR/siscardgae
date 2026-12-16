<?php

namespace App\Http\Controllers;

use App\PersonalLicencia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PersonalLicenciaController extends Controller
{
    public function ActivarLicenciaDigital (Request $request) {
        $idperlicencia = $request->idperlicencia;

        try {
            DB::beginTransaction();
            $fechaActual = Carbon::now();
            $fecha_online = $fechaActual;
            $fecha_offline = $fechaActual->copy()->addYear();

            PersonalLicencia::where('id', $idperlicencia)->update([
                'lic_digital' => true,
                'fecha_online' => $fecha_online,
                'fecha_offline'=> $fecha_offline
            ]);

            // CONFIRMAR
             DB::commit();

             return response()->json([
                    'success' => true,
                    'mensaje' => 'Licencia Digital activada correctamente.'
             ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'mensaje' => 'Ocurrió un error al activar la Licencia Digital',
                'error'   => $e->getMessage()
            ], 500);
        }  
    }

    public function DesactivarLicenciaDigital (Request $request) {
        $idperlicencia = $request->idperlicencia;

        try {
            DB::beginTransaction();

            PersonalLicencia::where('id',$idperlicencia)->update([
                'lic_digital' => false,
                'fecha_online' => null,
                'fecha_offline'=> null
            ]);

            // CONFIRMAR
             DB::commit();

             return response()->json([
                    'success' => true,
                    'mensaje' => 'Licencia Digital desactivada correctamente.'
             ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'mensaje' => 'Ocurrió un error al desactivar la Licencia Digital',
                'error'   => $e->getMessage()
            ], 500);
        }  
    }
}
