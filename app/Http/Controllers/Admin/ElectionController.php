<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExtendElectionRequest;
use App\Http\Requests\StoreElectionRequest;
use App\Http\Requests\UnlockElectionRequest;
use App\Http\Requests\UpdateElectionRequest;
use App\Models\AuditLog;
use App\Models\Election;
use Illuminate\Support\Facades\Hash;

class ElectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $elections = Election::query()->orderByDesc('start_date')->paginate(20);

        return view('admin.elections.index', compact('elections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.elections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreElectionRequest $request)
    {
        $data = $request->validated();

        $publish = (bool)($data['publish'] ?? false);
        unset($data['publish']);

        $election = Election::query()->create([
            ...$data,
            'is_active' => false,
            'status' => Election::STATUS_DRAFT,
        ]);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_CREATED',
            'details' => "Created election: {$election->title}",
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        if ($publish) {
            $election->publish();
            AuditLog::query()->create([
                'user_id' => auth()->id(),
                'election_id' => $election->id,
                'action' => 'ELECTION_PUBLISHED',
                'details' => 'Published election',
                'ip_address' => request()->ip(),
                'timestamp' => now(),
            ]);
        }

        return redirect()->route('admin.elections.index')->with('status', 'Election created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Election $election)
    {
        return view('admin.elections.show', compact('election'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Election $election)
    {
        if (!$election->isEditable()) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'This election can no longer be edited.');
        }

        return view('admin.elections.edit', compact('election'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateElectionRequest $request, Election $election)
    {
        if (!$election->isEditable()) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'This election can no longer be edited.');
        }

        $data = $request->validated();

        $election->update($data);

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_UPDATED',
            'details' => "Updated election: {$election->title}",
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.index')->with('status', 'Election updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election)
    {
        if (!$election->isEditable()) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'This election can no longer be deleted.');
        }

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_DELETED',
            'details' => "Deleted election: {$election->title}",
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        $election->delete();

        return redirect()->route('admin.elections.index')->with('status', 'Election deleted.');
    }

    public function publish(Election $election)
    {
        if ($election->lifecycle_status !== Election::STATUS_DRAFT) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Election is already published.');
        }

        $election->publish();

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_PUBLISHED',
            'details' => 'Published election',
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.show', $election)->with('status', 'Election published.');
    }

    public function open(Election $election)
    {
        if ($election->lifecycle_status === Election::STATUS_CLOSED) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Closed elections cannot be re-opened.');
        }

        $election->openNow();

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_OPENED',
            'details' => 'Opened election',
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.show', $election)->with('status', 'Election opened.');
    }

    public function close(Election $election)
    {
        if ($election->lifecycle_status === Election::STATUS_CLOSED) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Election already closed.');
        }

        $election->closeNow();

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_CLOSED',
            'details' => 'Closed election',
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.show', $election)->with('status', 'Election closed.');
    }

    public function unlock(UnlockElectionRequest $request, Election $election)
    {
        if ($election->lifecycle_status === Election::STATUS_DRAFT) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Election is already unlocked.');
        }

        $provided = trim((string) $request->validated()['killcode']);
        $killcode = (string) env('ADMIN_KILLCODE', '');
        $ok = ($killcode !== '' && hash_equals($killcode, $provided))
            || Hash::check($provided, (string) auth()->user()->password);
        if (!$ok) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Unlock blocked: invalid admin password/killcode.');
        }

        $election->unlockToDraft();

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_UNLOCKED',
            'details' => 'Unlocked election back to draft',
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.show', $election)->with('status', 'Election unlocked (draft). You can edit it now.');
    }

    public function extend(ExtendElectionRequest $request, Election $election)
    {
        if ($election->lifecycle_status !== Election::STATUS_CLOSED) {
            return redirect()->route('admin.elections.show', $election)->with('status', 'Only closed elections can be extended.');
        }

        $data = $request->validated();
        $reason = trim((string) $data['reason']);

        $oldEnd = optional($election->end_date)->format('Y-m-d');
        $election->end_date = $data['end_date'];
        $election->status = Election::STATUS_SCHEDULED;
        $election->closed_at = null;
        $election->is_active = false;
        $election->save();

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'election_id' => $election->id,
            'action' => 'ELECTION_EXTENDED',
            'details' => "Extended election end date from {$oldEnd} to {$data['end_date']}\nReason: {$reason}",
            'ip_address' => request()->ip(),
            'timestamp' => now(),
        ]);

        return redirect()->route('admin.elections.show', $election)->with('status', 'Election duration extended. You can open it again if needed.');
    }
}
