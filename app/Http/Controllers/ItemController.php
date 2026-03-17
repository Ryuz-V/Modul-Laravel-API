<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Item::with('category')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('items', 'public');
            $data['photo'] = $path;
        }

        $item = Item::create($data);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'item' => $item->load('category'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return response()->json($item->load('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'sometimes|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $path = $request->file('photo')->store('items', 'public');
            $data['photo'] = $path;
        }

        $item->update($data);

        return response()->json([
            'message' => 'Barang berhasil diupdate',
            'item' => $item->load('category'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
        
        $item->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus'
        ]);
    }

    /**
     * Search for items by name.
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string',
        ]);

        $query = $request->q;
        $items = Item::with('category')
            ->where('name', 'LIKE', "%{$query}%")
            ->get();

        return response()->json($items);
    }
}
