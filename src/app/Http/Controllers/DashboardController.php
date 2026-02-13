<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;


namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classe;


class DashboardController extends Controller
{
public function index()
{
    $user = auth()->user();

   
    $studentsCount = null;
    $formateursCount = null;
    $classesCount = null;

    if ($user->isAdmin()) {
        $studentsCount = User::where('role', 'Apprenant')->count();
        $formateursCount = User::where('role', 'Formateur')->count();
        $classesCount = Classe::count();
    }

    return view('dashboard', compact(
        'studentsCount',
        'formateursCount',
        'classesCount'
    ));
}

}
