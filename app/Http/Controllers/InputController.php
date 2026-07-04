<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class InputController extends Controller
{
    public function inputData(Request $req)
    {
        $user=$req->user;
        $country=$req->cnt;
        $row=['user'=>$user,'country'=>$country];
        return view('show',compact('row'));
    }
}
