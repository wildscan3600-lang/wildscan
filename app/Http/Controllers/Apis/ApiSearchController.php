<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Models\Scans;
use Illuminate\Http\Request;


class ApiSearchController extends Controller{
    public function search( Request $request){
        $input =   trim($request['barInput']) ;

        $s = Scans::where('titre','like','%'.$input.'%')->orderByDesc('id_manga')->get();
        return response()->json($s);
    }
}