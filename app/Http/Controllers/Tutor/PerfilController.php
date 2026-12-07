<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Concerns\AutorizaInstructor;
use App\Http\Controllers\Controller;
use App\Models\Perfil_Instructor;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PerfilController extends Controller
{
    use AutorizaInstructor;

    public function index(): View
    {
        $user = Auth::user();
        $instructorId = $this->obtenerPerfilInstructorId();

        $perfil = Perfil_Instructor::query()
            ->when($instructorId, fn ($q) => $q->where('id', $instructorId))
            ->orWhere('user_id', $user->id)
            ->first();

        return view('tutor.perfil', compact('perfil'));
    }
}