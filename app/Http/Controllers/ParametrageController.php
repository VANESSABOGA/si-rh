<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Direction;
use App\Models\Formation;
use App\Models\Poste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PSpell\Dictionary;

class ParametrageController extends Controller
{
    /**
     * parametrage.
     */
    public function index()
    {
        $formations = Formation::all();
        // return view('parametrage.index', compact('formations'));
    }



    /////////////////////////// DIRECTIONS //////////////////////////

    public function getRetourneDirections()
    {
        $directions = Direction::all();
        // return view('parametrage.index', compact('directions'));
        return response()->json($directions);
    }


    public function showDirection($key)
    {
        $directions = Direction::where('code', $key)->get();
        return response()->json($directions);
    }

    
    public function modifierDirection(Request $request)
    {
        $champ = $request->champ;
        $valeur = $request->valeur;
        $code = $request->code;

        $champsAutorises = [
            'libelle',
            'description',
            'etat',
            'statut'
        ];

        if (!in_array($champ, $champsAutorises)) {
            return response()->json([
                'message' => 'Champ non autorisé'
            ], 400);
        }

        $direction = Direction::where('code', $code)->first();

        if (!$direction) {
            return response()->json([
                'message' => 'Direction introuvable'
            ], 404);
        }

        $direction->$champ = $valeur;
        $direction->save();

        return response()->json([
            'message' => 'Modification effectuée avec succès',
            'data' => $direction
        ]);
    }

    public function AjouterDirections(Request $request)
    {
        //find or create

        if (!empty($request->code)) {
            $code = trim(strtoupper($request->code));

            $direction = Direction::where('code', $code)->first();
            if ($direction) {
                $direction->update([
                    'libelle' => trim(strtoupper($request->libelle)),
                    'description' => trim(ucfirst($request->description)),
                    'etat' => '1',
                    'statut' => 'actif'
                ]);

                $direction->save();
                return response()->json($direction);
                //return response()->json($direction);
            } else {
                $direction = Direction::create([
                    'code' => $code,
                    'libelle' => $request->libelle,
                    'description' => $request->description,
                    'statut' => 'actif',
                    'etat' => '1',
                ]);
                return response()->json($direction);
            }
        } else {
            return response()->json(['message' => 'Veuillez renseigner le code de la direction']);
        }
    }

    
    function showDepartementsDirections($key)
    {
        $departements = Departement::where('id_direction', $key)->get();
        return response()->json($departements);
    }


    public function getRetourneDepartements()
    {
        $departements = Departement::all();
        // return view('parametrage.index', compact('departements'));
        return response()->json($departements);
    }

    public function getRetournePostes()
    {
        $postes = Poste::all();
        // return view('parametrage.index', compact('postes'));
        return response()->json($postes);
    }
}
