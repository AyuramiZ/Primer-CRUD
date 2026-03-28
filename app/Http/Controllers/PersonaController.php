<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = User::orderBy('id', 'asc')->paginate(5);
        return view('module/users/index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('module/users/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $item = new User();
    $item->name = $request->name;
    $item->email = $request->email;
    $item->password = bcrypt('secreto123');
    $item->save();
    return to_route('index')->with('success', 'User created successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show( string $id)
    {
        $item = User::find($id);
        return view('module/users/show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
                $item = User::find($id);
        return view('module/users/edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                $item = User::find($id);
                $item->name = $request->name;
                $item->email = $request->email;
                $item->save();
                return to_route('index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = User::find($id);
        $item->delete();
        return to_route('index');
    }
}
