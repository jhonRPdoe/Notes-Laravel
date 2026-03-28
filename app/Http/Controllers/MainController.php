<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use App\Services\Operations;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class MainController extends Controller {

    public function index() {
        // Carregar as notas
        $userId = session('user.id');
        $notes = User::find($userId)->notes()->whereNull('deleted_at')->get()->toArray();

        // Exibe a tela principal
        return view('ViewIndex', ['notes' => $notes]);
    }

    public function newNote() {
        return view('ViewNewNote');
    }

    public function submitNewNote(Request $request) {
        $request->validate([
                            'text_title' => ['required', 'min:3', 'max:200'], 
                            'text_note' => ['required', 'min:3', 'max:3000']
                        ],
                        // errors messages
                        [
                            'text_title.required' => 'O campo Note Title é obrigatório',
                            'text_title.min' => 'O campo Note Title deve ter pelo menos :min caracteres',
                            'text_title.max' => 'O campo Note Text deve ter no máximo :max caracteres',

                            'text_note.required' => 'O campo Note Text é obrigatório',
                            'text_note.min' => 'O campo Note Text deve ter pelo menos :min caracteres',
                            'text_note.max' => 'O campo Note Text deve ter no máximo :max caracteres'
                        ]
        );

        $idUser = session('user.id');
        $note = new Note();
        $note->user_id = $idUser;
        $note->title = $request->text_title;
        $note->text = $request->text_note;
        if ($note->save()) {
            return redirect()->route('Menu');
        }
    }

    public function editNote($id) {
        $id = Operations::decryptValue($id);
        $note = Note::find($id);
        return view('ViewEditNote', ['note' => $note]);
    }

    public function submitEditNote(Request $request) {
        $request->validate([
                            'text_title' => ['required', 'min:3', 'max:200'], 
                            'text_note' => ['required', 'min:3', 'max:3000']
                        ],
                        // errors messages
                        [
                            'text_title.required' => 'O campo Note Title é obrigatório',
                            'text_title.min' => 'O campo Note Title deve ter pelo menos :min caracteres',
                            'text_title.max' => 'O campo Note Text deve ter no máximo :max caracteres',

                            'text_note.required' => 'O campo Note Text é obrigatório',
                            'text_note.min' => 'O campo Note Text deve ter pelo menos :min caracteres',
                            'text_note.max' => 'O campo Note Text deve ter no máximo :max caracteres'
                        ]
        );

        if (!$request->note_id) redirect()->route('Menu');

        $idNote = Operations::decryptValue($request->note_id);

        $note = Note::find($idNote);
        $note->title = $request->text_title;
        $note->text = $request->text_note;
        if ($note->save()) {
            return redirect()->route('Menu');
        }
    }

    public function deleteNote($id) {
        $id = Operations::decryptValue($id);
        $note = Note::find($id);
        return view('ViewDeleteNote', ['note' => $note]);
    }

    public function submitDeleteNote($idNote) {
        $idNote = Operations::decryptValue($idNote);
        $note = Note::find($idNote);

        // Hard delete
        // $note->delete();

        // Soft delete
        // $note->deleted_at = date('Y:m:d H:i:s');
        // $note->save();

        // Soft delete usando a trait SoftDeletes no Model
        $note->delete();

        // Hard delete usando a trait SoftDeletes no Model
        // $note->forceDelete();

        return redirect()->route('Menu');
    }
}