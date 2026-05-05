<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserListRequest;
use App\Models\College;
use App\Models\StudentNumber;
use App\Models\StudentListEntry;
use App\Models\UserList;
use App\Services\PdfStudentIdExtractor;
use App\Services\XlsxStudentListImporter;
use Illuminate\Support\Facades\Storage;

class UserListController extends Controller
{
    public function index()
    {
        $userLists = UserList::query()->with('college')->orderByDesc('id')->paginate(50);
        $colleges = College::query()->orderBy('name')->get();

        return view('admin.user-lists.index', compact('userLists', 'colleges'));
    }

    public function store(StoreUserListRequest $request, PdfStudentIdExtractor $extractor)
    {
        $data = $request->validated();

        $path = $request->file('file')->store('user_lists', 'local');
        $absolutePath = Storage::disk('local')->path($path);

        $userList = UserList::query()->create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'file_path' => $absolutePath,
            'college_id' => $data['college_id'],
        ]);

        $ext = strtolower((string)$request->file('file')->getClientOriginalExtension());

        if ($ext === 'xlsx') {
            $importer = app(XlsxStudentListImporter::class);
            $entries = $importer->parse($absolutePath);

            if ($entries === []) {
                $userList->delete();
                @unlink($absolutePath);

                return redirect()
                    ->route('admin.user-lists.index')
                    ->withErrors(['file' => 'The XLSX file is missing required columns. Accepted formats: (1) Firstname, Lastname, Email — or — (2) NO, Name, Email where Name is "LASTNAME, Firstname Middlename".']);
            }

            foreach ($entries as $row) {
                StudentListEntry::query()->create([
                    'user_list_id' => $userList->id,
                    'first_name' => $row['first_name'],
                    'middle_name' => $row['middle_name'],
                    'last_name' => $row['last_name'],
                    'email' => $row['email'],
                ]);
            }

            return redirect()
                ->route('admin.user-lists.index')
                ->with('status', 'Student list uploaded. Imported ' . count($entries) . ' rows.');
        }

        $ids = $extractor->extractFromFile($absolutePath);

        if ($ids === []) {
            $userList->delete();
            @unlink($absolutePath);

            return redirect()
                ->route('admin.user-lists.index')
                ->withErrors(['file' => 'No student IDs could be extracted from the uploaded PDF.']);
        }

        foreach ($ids as $sid) {
            StudentNumber::query()->create([
                'student_id' => $sid,
                'user_list_id' => $userList->id,
            ]);
        }

        return redirect()
            ->route('admin.user-lists.index')
            ->with('status', 'Enrollment list uploaded. Extracted ' . count($ids) . ' student IDs.');
    }

    public function destroy(UserList $user_list)
    {
        if (is_file($user_list->file_path)) {
            @unlink($user_list->file_path);
        }

        $user_list->delete();
        return redirect()->route('admin.user-lists.index')->with('status', 'Enrollment list deleted.');
    }
}
