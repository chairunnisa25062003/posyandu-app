<?php

namespace App\Http\Controllers;

use App\Models\Bayi;
use Illuminate\Http\Request;

class BayiController extends Controller
{
    public function index()
    {
        $data = Bayi::all();
        return view('bayi.index', compact('data'));
    }

    public function create()
    {
        return view('bayi.create');
    }

    public function store(Request $request)
    {
        Bayi::create($request->all());
        return redirect('/bayi');
    }

    public function edit($id)
    {
        $data = Bayi::find($id);
        return view('bayi.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Bayi::find($id);
        $data->update($request->all());
        return redirect('/bayi');
    }

    public function destroy($id)
    {
        $data = Bayi::find($id);
        $data->delete();
        return redirect('/bayi');
    }
}