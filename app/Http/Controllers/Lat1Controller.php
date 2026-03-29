<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class Lat1Controller extends Controller
{
    public function index(){
        $data["nama"] = "Petra";
        $data["asal"] = "Medan";
        return view('v_latihan1', $data);
    }
    
    public function method2(){
    $data['title'] = "Daftar Mahasiswa";
    $data['daf_mhs'] = array(
        array("nama" => "Petra", "asal" => "Medan"),
        array("nama" => "Budi", "asal" => "Jakarta"),
        array("nama" => "Roni", "asal" => "Surabaya")
    );
    return view('v_latihan2', $data);
}
}
