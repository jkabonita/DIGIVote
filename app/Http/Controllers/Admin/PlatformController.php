<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlatformRequest;
use App\Http\Requests\UpdatePlatformRequest;
use App\Models\PartyList;
use App\Models\Platform;

class PlatformController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $platforms = Platform::query()->with('partyList')->orderByDesc('id')->paginate(50);
        return view('admin.platforms.index', compact('platforms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partyLists = PartyList::query()->orderBy('name')->get();
        return view('admin.platforms.create', compact('partyLists'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlatformRequest $request)
    {
        Platform::query()->create($request->validated());
        return redirect()->route('admin.platforms.index')->with('status', 'Platform created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Platform $platform)
    {
        $platform->load('partyList');
        return view('admin.platforms.show', compact('platform'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Platform $platform)
    {
        $partyLists = PartyList::query()->orderBy('name')->get();
        return view('admin.platforms.edit', compact('platform', 'partyLists'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlatformRequest $request, Platform $platform)
    {
        $platform->update($request->validated());
        return redirect()->route('admin.platforms.index')->with('status', 'Platform updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platform $platform)
    {
        $platform->delete();
        return redirect()->route('admin.platforms.index')->with('status', 'Platform deleted.');
    }
}
