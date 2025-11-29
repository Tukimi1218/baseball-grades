<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\League;
use App\Models\Season;

class LeagueController extends Controller
{
    public function index() {
        $leagues = League::orderBy('created_at', 'desc')->get();

        return view('leagues.index', compact('leagues'));
    }

    public function show($id) {
        $league = League::findOrFail($id);
        $seasons = $league->seasons;

        return view('leagues.show', compact('league', 'seasons'));
    }

    public function create() {
        return view('leagues.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|min:1|max:30|string',
        ]);

        League::create([
            'name' => $request->name,
        ]);

        return redirect()->route('leagues.index')->with('success', 'リーグを作成しました。');
    }

    public function edit($id) {
        $league = League::findOrFail($id);

        return view('leagues.edit', compact('league'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|min:1|max:30|string',
        ]);

        $league = League::findOrFail($id);
        $league->update([
            'name' => $request->name,
        ]);

        return redirect()->route('leagues.show', $league->id)->with('success', 'リーグ情報を更新しました。');
    }

    public function destroy($id) {
        $league = League::findOrFail($id);
        $league->delete();

        return redirect()->route('leagues.index')->with('success', 'リーグを削除しました。');
    }
}
