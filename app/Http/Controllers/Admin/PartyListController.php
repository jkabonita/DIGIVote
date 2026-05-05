<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePartyListRequest;
use App\Http\Requests\UpdatePartyListRequest;
use App\Models\PartyList;
use Illuminate\Support\Facades\Storage;

class PartyListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partyLists = PartyList::query()->orderBy('name')->paginate(50);
        return view('admin.party-lists.index', compact('partyLists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.party-lists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartyListRequest $request)
    {
        $data = $request->validated();

        $partyList = PartyList::query()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('party_images', 'public');
            $partyList->update(['image_path' => $path]);
        }

        return redirect()->route('admin.party-lists.index')->with('status', 'Party list created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PartyList $party_list)
    {
        $party_list->load('platforms', 'candidates');
        return view('admin.party-lists.show', ['partyList' => $party_list]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PartyList $party_list)
    {
        return view('admin.party-lists.edit', ['partyList' => $party_list]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePartyListRequest $request, PartyList $party_list)
    {
        $data = $request->validated();

        $party_list->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        if ($request->hasFile('image')) {
            if ($party_list->image_path) {
                Storage::disk('public')->delete($party_list->image_path);
            }
            $path = $request->file('image')->store('party_images', 'public');
            $party_list->update(['image_path' => $path]);
        }

        return redirect()->route('admin.party-lists.index')->with('status', 'Party list updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PartyList $party_list)
    {
        if ($party_list->image_path) {
            Storage::disk('public')->delete($party_list->image_path);
        }
        $party_list->delete();
        return redirect()->route('admin.party-lists.index')->with('status', 'Party list deleted.');
    }
}
