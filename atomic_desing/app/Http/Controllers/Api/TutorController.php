<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    /**
     * Display a listing of the tutors.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Tutor::with('department');

        // Filtrar por búsqueda (nombre de tutor o departamento)
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('department', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filtrar por departamento específico
        if ($request->has('department') && !empty($request->department)) {
            $query->whereHas('department', function ($q) use ($request) {
                $q->where('name', $request->department);
            });
        }

        $tutors = $query->get()->map(function ($tutor) {
            return [
                'id' => $tutor->id,
                'name' => $tutor->name,
                'avatar' => $tutor->avatar,
                'department_name' => $tutor->department->name,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $tutors
        ]);
    }
}
