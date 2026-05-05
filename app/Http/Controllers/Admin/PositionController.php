<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePositionRequest;
use App\Http\Requests\UpdatePositionRequest;
use App\Models\College;
use App\Models\Election;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;

class PositionController extends Controller
{
    private function redirectLockedElection(Election $election): RedirectResponse
    {
        return redirect()
            ->route('admin.elections.show', $election)
            ->with('status', 'This election is locked. Unlock it first to edit positions.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::query()
            ->with('election')
            ->orderByDesc('id')
            ->paginate(30);

        return view('admin.positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elections = Election::query()
            ->orderByDesc('start_date')
            ->get()
            ->filter(fn (Election $e) => $e->isEditable())
            ->values();

        $colleges = College::query()->orderBy('name')->get();

        return view('admin.positions.create', compact('elections', 'colleges'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePositionRequest $request)
    {
        $data = $request->validated();
        $election = Election::query()->findOrFail((int) $data['election_id']);
        if (!$election->isEditable()) {
            return $this->redirectLockedElection($election);
        }

        Position::query()->create($data);

        return redirect()->route('admin.positions.index')->with('status', 'Position created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        $position->load('election');

        return view('admin.positions.show', compact('position'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        $position->load('election');
        if ($position->election && !$position->election->isEditable()) {
            return $this->redirectLockedElection($position->election);
        }

        $elections = Election::query()
            ->orderByDesc('start_date')
            ->get()
            ->filter(fn (Election $e) => $e->isEditable())
            ->values();

        $colleges = College::query()->orderBy('name')->get();

        return view('admin.positions.edit', compact('position', 'elections', 'colleges'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePositionRequest $request, Position $position)
    {
        $position->load('election');
        if ($position->election && !$position->election->isEditable()) {
            return $this->redirectLockedElection($position->election);
        }

        $data = $request->validated();
        $targetElection = Election::query()->findOrFail((int) $data['election_id']);
        if (!$targetElection->isEditable()) {
            return $this->redirectLockedElection($targetElection);
        }

        $position->update($data);

        return redirect()->route('admin.positions.index')->with('status', 'Position updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        $position->load('election');
        if ($position->election && !$position->election->isEditable()) {
            return $this->redirectLockedElection($position->election);
        }

        $position->delete();

        return redirect()->route('admin.positions.index')->with('status', 'Position deleted.');
    }
}
