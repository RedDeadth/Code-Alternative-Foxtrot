<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramsController;
use App\Http\Controllers\ProtocolosController;
use App\Http\Controllers\ReporteProtocolosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for Mobile App
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!auth()->attempt($credentials)) {
        return response()->json(['message' => 'Credenciales inválidas'], 401);
    }

    $user = auth()->user();
    $token = $user->createToken('mobile-app')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user,
    ]);
});

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
    ]);

    $token = $user->createToken('mobile-app')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user,
    ]);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    });

    // Protocolos
    Route::get('/protocolos', function () {
        $user = auth()->user();
        $query = \Illuminate\Support\Facades\DB::table('evaluations')
            ->join('programs', 'evaluations.program_id', '=', 'programs.id')
            ->join('questions', 'evaluations.question_id', '=', 'questions.id')
            ->join('users', 'evaluations.user_id', '=', 'users.id')
            ->select(
                'programs.id',
                'programs.name as project_name',
                'users.name as user_name',
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 1 THEN evaluations.score END), 2) as d1'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 2 THEN evaluations.score END), 2) as d2'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 3 THEN evaluations.score END), 2) as d3'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 4 THEN evaluations.score END), 2) as d4'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 5 THEN evaluations.score END), 2) as d5'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 6 THEN evaluations.score END), 2) as d6'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(evaluations.score), 2) as general')
            );

        if ($user->role !== 'admin') {
            $query->where('evaluations.user_id', $user->id);
        }

        return response()->json([
            'evaluations' => $query->groupBy('programs.id', 'programs.name', 'users.name')->get()
        ]);
    });

    Route::get('/protocolos/nuevo', function () {
        $user = auth()->user();
        $programsQuery = \App\Models\Program::query();
        
        if ($user->role !== 'admin') {
            $programsQuery->where('user_id', $user->id);
        }

        return response()->json([
            'programs' => $programsQuery->get(),
            'questions' => \App\Models\Question::orderBy('id', 'asc')->get(),
            'sections' => \App\Models\Section::orderBy('id', 'asc')->get(),
        ]);
    });

    Route::post('/evaluations', function (Request $request) {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'answers' => 'required|array|min:1',
            'answers.*' => 'required|integer|min:1|max:7',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
            $userId = auth()->id();
            $programId = $validated['program_id'];

            foreach ($validated['answers'] as $questionId => $score) {
                \Illuminate\Support\Facades\DB::table('evaluations')->updateOrInsert(
                    [
                        'program_id' => $programId,
                        'question_id' => $questionId,
                        'user_id' => $userId,
                    ],
                    [
                        'score' => $score,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return response()->json(['message' => 'Evaluación guardada exitosamente']);
    });

    // Proyectos/Programas
    Route::get('/proyectos', function () {
        $user = auth()->user();
        $query = \App\Models\Program::query();
        
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        return response()->json([
            'programs' => $query->get()
        ]);
    });

    Route::post('/proyectos', function (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $program = \App\Models\Program::create([
            'name' => $validated['name'],
            'user_id' => auth()->id(),
        ]);

        return response()->json($program, 201);
    });

    // Reportes PDF
    Route::get('/reportes-evaluaciones/general', function () {
        $evaluations = \Illuminate\Support\Facades\DB::table('evaluations')
            ->join('programs', 'evaluations.program_id', '=', 'programs.id')
            ->join('questions', 'evaluations.question_id', '=', 'questions.id')
            ->leftJoin('users', 'evaluations.user_id', '=', 'users.id')
            ->select(
                'programs.id',
                'programs.name as project_name',
                'users.name as evaluador_nombre',
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 1 THEN evaluations.score END), 2) as d1'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 2 THEN evaluations.score END), 2) as d2'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 3 THEN evaluations.score END), 2) as d3'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 4 THEN evaluations.score END), 2) as d4'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 5 THEN evaluations.score END), 2) as d5'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 6 THEN evaluations.score END), 2) as d6'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(evaluations.score), 2) as general')
            )
            ->groupBy('programs.id', 'programs.name', 'users.name')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.evaluaciones_general', compact('evaluations'));
        return $pdf->setPaper('a4', 'landscape')->download('reporte_general_evaluaciones.pdf');
    })->middleware('admin');

    Route::get('/reportes-evaluaciones/individual/{id}', function ($id) {
        $evaluation = \Illuminate\Support\Facades\DB::table('evaluations')
            ->join('programs', 'evaluations.program_id', '=', 'programs.id')
            ->join('questions', 'evaluations.question_id', '=', 'questions.id')
            ->leftJoin('users', 'evaluations.user_id', '=', 'users.id')
            ->select(
                'programs.id',
                'programs.name as project_name',
                'users.name as evaluador_nombre',
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 1 THEN evaluations.score END), 2) as d1'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 2 THEN evaluations.score END), 2) as d2'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 3 THEN evaluations.score END), 2) as d3'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 4 THEN evaluations.score END), 2) as d4'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 5 THEN evaluations.score END), 2) as d5'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(CASE WHEN questions.section_id = 6 THEN evaluations.score END), 2) as d6'),
                \Illuminate\Support\Facades\DB::raw('ROUND(AVG(evaluations.score), 2) as general')
            )
            ->where('programs.id', $id)
            ->groupBy('programs.id', 'programs.name', 'users.name')
            ->first();

        if (!$evaluation) {
            return response()->json(['message' => 'Evaluación no encontrada'], 404);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.evaluaciones_individual', compact('evaluation'));
        return $pdf->download("reporte_evaluacion_{$id}.pdf");
    });
});
