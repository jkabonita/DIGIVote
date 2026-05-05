<?php

namespace App\Http\Controllers;

use App\Models\StudentListEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnrollmentLookupController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $email = Str::lower(trim((string)$data['email']));

        $entry = StudentListEntry::query()
            ->with('userList.college')
            ->where('email', $email)
            ->join('user_lists', 'student_list_entries.user_list_id', '=', 'user_lists.id')
            ->orderByDesc('user_lists.id')
            ->select('student_list_entries.*')
            ->first();

        if (!$entry || !$entry->userList?->college) {
            return response()->json(['found' => false]);
        }

        $fullName = trim(implode(' ', array_filter([
            $entry->first_name,
            $entry->middle_name,
            $entry->last_name,
        ], fn ($x) => !empty($x))));

        return response()->json([
            'found' => true,
            'full_name' => $fullName,
            'college' => [
                'id' => $entry->userList->college->id,
                'name' => $entry->userList->college->name,
            ],
        ]);
    }
}

