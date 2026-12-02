<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use App\Models\ScaleModel;

class CabinetController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $models = ScaleModel::with('author')
        ->whereRelation('author', 'email', $user->email)
        ->orderBy('id')
        ->get();
        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'total' => ScaleModel::count(),
                'authors' => User::role('author')->count(),
                'models' => $models,
            ]);
        }
        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'models' => 'models',
            ]);
        }
        abort(403);
    }
}
