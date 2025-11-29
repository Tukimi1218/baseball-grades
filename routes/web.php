<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BaseballTeamController;
use App\Http\Controllers\LeagueController;
use App\Http\Controllers\TeamSeasonStatController;
use App\Http\Controllers\SeasonController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameFielderStatController;
use App\Http\Controllers\GamePitcherStatController;
use App\Http\Controllers\FielderStatsController;
use App\Http\Controllers\PitcherStatsController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [GameController::class, 'index']);

Route::get('/team-season-stats', [TeamSeasonStatController::class, 'index'])->name('team_season_stats.index');

Route::get('/leagues', [LeagueController::class, 'index'])->name('leagues.index');
Route::get('/leagues/show/{id}', [LeagueController::class, 'show'])->name('leagues.show');
Route::get('/leagues/create', [LeagueController::class, 'create'])->name('leagues.create');
Route::post('/leagues/create/store', [LeagueController::class, 'store'])->name('leagues.store');
Route::get('/leagues/edit/{id}', [LeagueController::class, 'edit'])->name('leagues.edit');
Route::put('/leagues/edit/update/{id}', [LeagueController::class, 'update'])->name('leagues.update');
Route::delete('/leagues/destroy/{id}', [LeagueController::class, 'destroy'])->name('leagues.destroy');

Route::get('/baseball-teams', [BaseballTeamController::class, 'index'])->name('baseball_teams.index');
Route::get('/baseball-teams/show/{id}', [BaseballTeamController::class, 'show'])->name('baseball_teams.show');
Route::get('/baseball-teams/create', [BaseballTeamController::class, 'create'])->name('baseball_teams.create');
Route::post('/baseball-teams/create/store', [BaseballTeamController::class, 'store'])->name('baseball_teams.store');
Route::get('/baseball-teams/edit/{id}', [BaseballTeamController::class, 'edit'])->name('baseball_teams.edit');
Route::put('/baseball-teams/update/{id}', [BaseballTeamController::class, 'update'])->name('baseball_teams.update');
Route::delete('/baseball-teams/destroy/{id}', [BaseballTeamController::class, 'destroy'])->name('baseball_teams.destroy');

Route::get('/seasons', [SeasonController::class, 'index'])->name('seasons.index');
Route::get('/seasons/show/{id}', [SeasonController::class, 'show'])->name('seasons.show');
Route::get('/seasons/create', [SeasonController::class, 'create'])->name('seasons.create');
Route::post('/seasons/create/store', [SeasonController::class, 'store'])->name('seasons.store');
Route::get('/seasons/edit/{id}', [SeasonController::class, 'edit'])->name('seasons.edit');
Route::put('/seasons/update/{id}', [SeasonController::class, 'update'])->name('seasons.update');
Route::delete('/seasons/destroy/{id}', [SeasonController::class, 'destroy'])->name('seasons.destroy');

Route::get('/players', [PlayerController::class, 'index'])->name('players.index');
Route::get('/players/show/{id}', [PlayerController::class, 'show'])->name('players.show');
Route::get('/players/create', [PlayerController::class, 'create'])->name('players.create');
Route::post('/players/create/store', [PlayerController::class, 'store'])->name('players.store');
Route::get('/players/edit/{id}', [PlayerController::class, 'edit'])->name('players.edit');
Route::put('/players/update/{id}', [PlayerController::class, 'update'])->name('players.update');
Route::patch('/players/fielder/qualifying/{id}', [PlayerController::class, 'fielder_qualifying'])->name('players.fielder.qualifying');
Route::patch('/players/pitcher/qualifying/{id}', [PlayerController::class, 'pitcher_qualifying'])->name('players.pitcher.qualifying');
Route::patch('/players/retirement/{id}', [PlayerController::class, 'player_retirement'])->name('players.retirement');

Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/create', [GameController::class, 'create'])->name('games.create');
Route::post('/games/create/store', [GameController::class, 'store'])->name('games.store');
Route::get('/games/show/{id}', [GameController::class, 'show'])->name('games.show');
Route::get('/games/edit/{game}', [GameController::class, 'edit'])->name('games.edit');
Route::put('/games/edit/{game}/update', [GameController::class, 'update'])->name('games.update');
Route::delete('games/destroy/{game}', [GameController::class, 'destroy'])->name('games.destroy');

// 野手成績の作成・保存・更新・削除
Route::get('/games/fielder/create/{game}', [GameFielderStatController::class, 'create'])->name('games.fielder.create');
Route::post('/games/fielder/create/store/{game}', [GameFielderStatController::class, 'store'])->name('games.fielder.store');
Route::get('/games/fielder/edit/{id}', [GameFielderStatController::class, 'edit'])->name('games.fielder.edit');
Route::put('/games/fielder/edit/update/{id}', [GameFielderStatController::class, 'update'])->name('games.fielder.update');

// 投手成績の作成・保存・更新・削除
Route::get('/games/pitcher/create/{game}', [GamePitcherStatController::class, 'create'])->name('games.pitcher.create');
Route::post('/games/pitcher/create/store/{game}', [GamePitcherStatController::class, 'store'])->name('games.pitcher.store');
Route::get('/games/pitcher/edit/{id}', [GamePitcherStatController::class, 'edit'])->name('games.pitcher.edit');
Route::put('/games/pitcher/edit/update/{id}', [GamePitcherStatController::class, 'update'])->name('games.pitcher.update');

Route::post('/games/finish/{game}', [GameController::class, 'game_finish'])->name('games.finish');
Route::post('/games/reset/{game}', [GameController::class, 'game_reset'])->name('games.reset');

Route::get('/fielder-stats', [FielderStatsController::class, 'index'])->name('fielder_stats.index');
Route::get('/pitcher-stats', [PitcherStatsController::class, 'index'])->name('pitcher_stats.index');
