<?php

namespace App\Http\Controllers;

use App\Models\Scans;
use Illuminate\Http\Request;

class SelectScanController extends Controller{
    public function SelctScans(){
        $select = [40,21,10,19,15,20];

        $select_action= [1,4,8,19,32,20,30,24,2,9];

        $select_romance = [2,8,23,25,21,26,19,5,30,27];

        $select_adulte = [25,15,19,26,27,28,29,30,13,31];



        $tab_scans = Scans::whereIn('id_manga', $select)->get();

        $tab_action = Scans::whereIn('id_manga', $select_action)->get();

        $tab_rom = Scans::whereIn('id_manga',$select_romance)->get();

        $tab_adt = Scans::whereIn('id_manga',$select_adulte)->get();

        return view("home",compact("tab_scans","tab_action","tab_rom","tab_adt"));
    }

   public function reader($titre){
    $scan = Scans::where('titre', $titre)->firstOrFail();
    return view('page/reader', compact('scan'));
}

public function zInserPres( Request $request ){
    $ok = $request['zx_vailde'];

    if($ok && $request->isMethod('POST')){
        
        $title = $request->input('titre');
        $synopsis = $request->input('synopsis');
        $directLink = $request->input('cover');

        $verif = Scans::where('titre', $title)
                        ->where('cover', $directLink)
                        ->exists();
        
        if(!$verif){
            
            $insert = Scans::create([
                'titre'=> $title, 
                'synopsis' => $synopsis,
                'cover' => $directLink
            ]);
            
            return view('/zone-X/PrePages', ['manga' => $insert]);   
        }else{
             return view('/zone-X/PrePages', ['message'=>'Le amnga a déja été enregistrer !!!']);   
        
        }

        
    }


     return view('/zone-X/PrePages');
}
}