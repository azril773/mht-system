<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TugasTeknisi as ModelsTugasTeknisi;
use Illuminate\Http\Request;

class TugasTeknisi extends Controller
{
    //

    public function tugasTeknisi(){
        if (auth()->user()->hasRole('admin')) {
            $tasks = ModelsTugasTeknisi::with('user')->paginate(2);
        } else {
            $tasks = ModelsTugasTeknisi::where('user_id', auth()->id())->with('user')->paginate(2);
        }
        $users = User::role("operational")->get();
        return view("tugas-teknisi", compact('tasks', 'users'));
    }

    public function store(Request $request) {
        try {
            $validated = $request->validate([
                "user_id" => "required|exists:users,id",
                "description" => "required|string",
                "deadline" => "required|date",
                "priority" => "required|in:low,medium,high",
                "status" => "required|in:pending,in_progress,completed",
            ]);
            ModelsTugasTeknisi::create($validated);
            session()->forget('_old_input');
            return redirect()->back()->with("success", "Tugas berhasil ditambahkan.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Laravel automatically flashes old input on validation failure
            // But to be explicit, we can add:
            return redirect()->back()->withInput()->withErrors($e->validator);
        }
    }

    public function update(Request $request, $id) {
        try {
            $validated = $request->validate([
                "user_id" => "required|exists:users,id",
                "description" => "required|string",
                "deadline" => "required|date",
                "priority" => "required|in:low,medium,high",
                "status" => "required|in:pending,in_progress,completed",
            ]);
            $task = ModelsTugasTeknisi::findOrFail($id);
            $task->update($validated);
            return redirect()->back()->with("success", "Tugas berhasil diupdate.");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withInput()->withErrors($e->validator);
        }
    }

    public function destroy($id) {
        $task = ModelsTugasTeknisi::findOrFail($id);
        $task->delete();
        return redirect()->back()->with('success', 'Tugas berhasil dihapus.');
    }
    
}
