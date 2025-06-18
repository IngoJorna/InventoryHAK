<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with('linkedItems');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('location') && $request->location) {
            $query->where('location', $request->location);
        }

        $items = $query->orderBy('name')->paginate(12);

        return view('inventory.index', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'amount' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'picture' => 'nullable|image|max:2048',
            'linked_item_ids' => 'nullable|json'
        ]);

        if ($request->hasFile('picture')) {
            $validated['picture'] = $request->file('picture')->store('inventory-images', 'public');
        }

        $item = InventoryItem::create($validated);

        if ($request->has('linked_item_ids')) {
            $linkedItemIds = json_decode($request->linked_item_ids, true);
            if (is_array($linkedItemIds)) {
                $linkedItemIds = array_filter($linkedItemIds, function($id) {
                    return !empty($id) && is_numeric($id);
                });
                $item->linkedItems()->sync($linkedItemIds);
            }
        }

        $item->load('linkedItems');

        return response()->json($item);
    }

    public function update(Request $request, InventoryItem $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'amount' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'picture' => 'nullable|image|max:2048',
            'linked_item_ids' => 'nullable|json'
        ]);

        if ($request->hasFile('picture')) {
            if ($item->picture && Storage::disk('public')->exists($item->picture)) {
                Storage::disk('public')->delete($item->picture);
            }
            $validated['picture'] = $request->file('picture')->store('inventory-images', 'public');
        }

        $item->update($validated);

        if ($request->has('linked_item_ids')) {
            $linkedItemIds = json_decode($request->linked_item_ids, true);
            if (is_array($linkedItemIds)) {
                $linkedItemIds = array_filter($linkedItemIds, function($id) {
                    return !empty($id) && is_numeric($id);
                });
                $item->linkedItems()->sync($linkedItemIds);
            }
        } else {
            $item->linkedItems()->sync([]);
        }

        $item->load('linkedItems');

        return response()->json($item);
    }

    public function destroy(InventoryItem $item)
    {
        if ($item->picture && Storage::disk('public')->exists($item->picture)) {
            Storage::disk('public')->delete($item->picture);
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted successfully']);
    }
}
