<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCandidateRequest;
use App\Http\Requests\UpdateCandidateRequest;
use App\Models\Candidate;
use App\Models\College;
use App\Models\Election;
use App\Models\PartyList;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    private function redirectLockedElection(Election $election): RedirectResponse
    {
        return redirect()
            ->route('admin.elections.show', $election)
            ->with('status', 'This election is locked. Unlock it first to edit candidates.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $candidates = Candidate::query()
            ->with(['partyList', 'position.election', 'college'])
            ->orderByDesc('id')
            ->paginate(50);

        $partyLists = PartyList::query()->orderBy('name')->get();
        $positions = Position::query()->with('election')->orderByDesc('id')->get();

        return view('admin.candidates.index', compact('candidates', 'partyLists', 'positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partyLists = PartyList::query()->orderBy('name')->get();
        $positions = Position::query()
            ->with('election')
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Position $p) => $p->election?->isEditable())
            ->values();
        $colleges = College::query()->orderBy('name')->get();

        return view('admin.candidates.create', compact('partyLists', 'positions', 'colleges'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCandidateRequest $request)
    {
        $data = $request->validated();
        $position = Position::query()->with('election')->findOrFail((int) $data['position_id']);
        if (!$position->election?->isEditable()) {
            return $this->redirectLockedElection($position->election);
        }

        // If this is a representative position restricted to a college, enforce candidate college match.
        $isRep = str_contains(strtoupper(trim((string) $position->title)), 'REPRESENTATIVE');
        if ($isRep && $position->college_id !== null) {
            if (empty($data['college_id']) || (int) $data['college_id'] !== (int) $position->college_id) {
                return back()->withErrors(['college_id' => 'For this representative position, the candidate college must match the position college.'])->withInput();
            }
        }

        $candidate = Candidate::query()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'party_list_id' => $data['party_list_id'] ?? null,
            'position_id' => $position->id,
            'college_id' => $data['college_id'] ?? null,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('candidates', 'public');
            $candidate->update(['image_path' => $path]);
        }

        return redirect()->route('admin.candidates.index')->with('status', 'Candidate created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Candidate $candidate)
    {
        $candidate->load(['partyList', 'position.election', 'college']);
        return view('admin.candidates.show', compact('candidate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Candidate $candidate)
    {
        $candidate->load('position.election');
        if ($candidate->position?->election && !$candidate->position->election->isEditable()) {
            return $this->redirectLockedElection($candidate->position->election);
        }

        $partyLists = PartyList::query()->orderBy('name')->get();
        $positions = Position::query()
            ->with('election')
            ->orderByDesc('id')
            ->get()
            ->filter(fn (Position $p) => $p->election?->isEditable())
            ->values();
        $colleges = College::query()->orderBy('name')->get();

        return view('admin.candidates.edit', compact('candidate', 'partyLists', 'positions', 'colleges'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCandidateRequest $request, Candidate $candidate)
    {
        $data = $request->validated();
        $candidate->load('position.election');
        if ($candidate->position?->election && !$candidate->position->election->isEditable()) {
            return $this->redirectLockedElection($candidate->position->election);
        }

        $targetPosition = Position::query()->with('election')->findOrFail((int) $data['position_id']);
        if (!$targetPosition->election?->isEditable()) {
            return $this->redirectLockedElection($targetPosition->election);
        }

        $isRep = str_contains(strtoupper(trim((string) $targetPosition->title)), 'REPRESENTATIVE');
        if ($isRep && $targetPosition->college_id !== null) {
            if (empty($data['college_id']) || (int) $data['college_id'] !== (int) $targetPosition->college_id) {
                return back()->withErrors(['college_id' => 'For this representative position, the candidate college must match the position college.'])->withInput();
            }
        }

        $candidate->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'party_list_id' => $data['party_list_id'] ?? null,
            'position_id' => $targetPosition->id,
            'college_id' => $data['college_id'] ?? null,
        ]);

        if ($request->hasFile('image')) {
            if ($candidate->image_path) {
                Storage::disk('public')->delete($candidate->image_path);
            }
            $path = $request->file('image')->store('candidates', 'public');
            $candidate->update(['image_path' => $path]);
        }

        return redirect()->route('admin.candidates.index')->with('status', 'Candidate updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Candidate $candidate)
    {
        $candidate->load('position.election');
        if ($candidate->position?->election && !$candidate->position->election->isEditable()) {
            return $this->redirectLockedElection($candidate->position->election);
        }

        if ($candidate->image_path) {
            Storage::disk('public')->delete($candidate->image_path);
        }
        $candidate->delete();
        return redirect()->route('admin.candidates.index')->with('status', 'Candidate deleted.');
    }
}
