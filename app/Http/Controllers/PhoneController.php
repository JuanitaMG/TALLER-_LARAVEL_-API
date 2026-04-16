<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Http\Requests\PhoneRequest;

class PhoneController extends Controller
{
    public function index()
    {
        return Phone::all();
    }

    public function store(PhoneRequest $request)
    {
        return Phone::create($request->all());
    }

    public function show($id)
    {
       
        return Phone::with('category')->findOrFail($id);
    }

    public function update(PhoneRequest $request, $id)
    {
        $phone = Phone::findOrFail($id);
        $phone->update($request->all());
        return $phone;
    }

    public function destroy($id)
    {
        Phone::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }
}