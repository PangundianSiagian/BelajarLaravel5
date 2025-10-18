<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\katagorimotor;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    public function create(){
        $katagorimotors = katagorimotor::all();
        return view('tambah-motor', compact('katagorimotors'));
    }

    public function store(Request $request){
        $validasiData = $request->validate([
            'merk' => 'required|max:255',
            'jenis' => 'required|max:255',
            'cc' => 'required|max:255',
            'katagori_motor_id' => 'required|exists:katagori_motor,id',
        ]);

        Motor::create($validasiData);
        return redirect()->route('home')->with('success', 'Data motor berhasil ditambahkan!');
    }

    public function edit($id){
        $motor = Motor::find($id); 
        $katagorimotors = KatagoriMotor::all();
        return view('edit-motor', compact('motor', 'katagorimotors'));
    }

    public function update(Request $request, $id){
        $validasiData = $request->validate([
            'merk' => 'required|string|sometimes|max:255',
            'jenis' => 'required|string|sometimes|max:255',
            'cc' => 'required|string|sometimes|max:255',
            'katagori_motor_id' => 'required|exists:katagori_motor,id',
        ]);

        Motor::where('id', $id)->update($validasiData);
        return redirect()->route('home')->with('success', 'Data motor berhasil diupdate!');
    }

    public function destroy($id){
        $motor = Motor::find($id);
        if ($motor) {
            $motor->delete();
            return redirect()->route('home')->with('success', 'Data motor berhasil dihapus!');
        } else {
            return redirect()->route('home')->with('error', 'Data motor tidak ditemukan.');
        }
    }
}