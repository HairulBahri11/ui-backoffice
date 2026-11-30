<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentNoteController extends Controller
{
    public function store(Request $request, int $student)
    {
        $this->ensureStudentExists($student);
        $author = $this->authenticatedAuthor();
        $validated = $request->validate([
            'new_note' => 'required|string|max:5000',
        ]);

        $now = now();
        DB::table('student_notes')->insert([
            'student_id' => $student,
            'author_type' => $author['type'],
            'author_id' => $author['id'],
            'author_name' => $author['name'],
            'content' => $validated['new_note'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->backToBiodata($student)->with('success', 'Student note added.');
    }

    public function update(Request $request, int $student, int $note)
    {
        $this->ensureStudentExists($student);
        $this->authenticatedAuthor();
        $validated = $request->validateWithBag('edit-note-' . $note, [
            'content' => 'required|string|max:5000',
        ]);

        $noteQuery = DB::table('student_notes')
            ->where('id', $note)
            ->where('student_id', $student);

        abort_unless($noteQuery->exists(), 404);
        $noteQuery->update([
            'content' => $validated['content'],
            'updated_at' => now(),
        ]);

        return $this->backToBiodata($student)->with('success', 'Student note updated.');
    }

    public function destroy(int $student, int $note)
    {
        $this->ensureStudentExists($student);
        $this->authenticatedAuthor();

        $deleted = DB::table('student_notes')
            ->where('id', $note)
            ->where('student_id', $student)
            ->delete();

        abort_unless($deleted, 404);

        return $this->backToBiodata($student)->with('success', 'Student note deleted.');
    }

    private function ensureStudentExists(int $student): void
    {
        abort_unless(DB::table('student')->where('id', $student)->exists(), 404);
    }

    private function authenticatedAuthor(): array
    {
        foreach (['staff', 'teacher'] as $guard) {
            $user = Auth::guard($guard)->user();
            if ($user) {
                return [
                    'type' => $guard,
                    'id' => $user->id,
                    'name' => $user->name,
                ];
            }
        }

        abort(403);
    }

    private function backToBiodata(int $student)
    {
        return redirect()->route('students-biodata.index', [
            'student' => $student,
            'section' => 'biodata',
        ]);
    }
}
