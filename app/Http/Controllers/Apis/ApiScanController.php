<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Models\Scans;

class ApiScanController extends Controller{
    public function ApiGetScan(){
        $select = [40,21,10,19,15,20];
        
        $select_action= [1,4,8,19,32,20,30,24,2,9];

        $select_romance = [2,8,23,25,21,26,19,5,30,27];

        $select_adulte = [25,15,19,26,27,28,29,30,13,31];

 
        return response()->json([
            'main' =>  Scans::WhereIn('id_manga', $select)->get(),
            'action' => Scans::whereIn('id_manga', $select_action)->get(),
            'romance' => Scans::whereIn('id_manga',$select_romance)->get(),
            'adulte' => Scans::whereIn('id_manga',$select_adulte)->get()
        ]);


    }

    public function ApiReader($titre){
        $firstObj = Scans::where('titre',$titre)->firstOrFail();

        return response()->json($firstObj);
    }
}