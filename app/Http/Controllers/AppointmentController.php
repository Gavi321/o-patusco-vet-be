<?php
namespace App\Http\Controllers;

use App\Http\Requests\IndexAppointmentRequest;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;

class AppointmentController extends Controller
{
    public function __construct()
    {
        // Apply Sanctum auth to index/show/update/destroy; allow store for guests
        $this->middleware('auth:sanctum')->only(['index', 'show', 'update', 'destroy']);
        $this->authorizeResource(Appointment::class, 'appointment', ['except' => ['store']]);
    }

    public function index(IndexAppointmentRequest $request): JsonResponse
    {
        $validatedData = $request->validated();

        $this->authorize('viewAny', Appointment::class);

        $query = Appointment::query()->with('vet');

        $userId = Auth::id();

        if (!empty($validatedData['vet_id']) || Auth::user()->role === 'vet') {
            $vetIDs = Auth::user()->role === 'vet' ? [$userId] : $validatedData['vet_id'];
            $query->forVet($vetIDs);
        }

        if (!empty($validatedData['dateRange'])) {
            $query->dateBetween(explode(',', $validatedData['dateRange'], 2));
        }

        if (!empty($validatedData['animalTypes'])) {
            $query->animalType(explode(',', $validatedData['animalTypes']));
        }

        $perPage = $request->input('per_page', 15);
        $appointments = $query->orderBy('date', 'asc')->paginate($perPage);

        return AppointmentResource::collection($appointments)->response();
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $validatedData = $this->validateData($request);

        $appointment = Appointment::create($validatedData);

        return response()->json($appointment, 201);
    }

    public function show(Appointment $appointment): JsonResponse
    {
        $this->authorize('view', $appointment);

        return response()->json($appointment);
    }

    public function update(Appointment $appointment, UpdateAppointmentRequest $request): JsonResponse
    {
        $this->authorize('update', $appointment);

        $validatedData = $this->validateData($request, $appointment->id);

        $validatedData = $request->validated();

        $appointment->update($validatedData);

        return AppointmentResource::make($appointment)->response();
    }

    public function destroy(Appointment $appointment): JsonResponse
    {
        $this->authorize('delete', $appointment);

        $appointment->delete();

        return response()->json(null, 204);
    }

    protected function validateData(Request $request, ?string $id = null): array
    {
        $rules = [
            'user_id'   => ['nullable', 'integer', 'exists:users,id'],
            'person_name' => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255'],
            'animal_name' => ['required', 'string', 'max:255'],
            'animal_type' => ['required', 'string', 'max:255'],
            'animal_age'  => ['required', 'integer', 'min:0'],
            'vet_id'    => ['nullable', 'integer', 'exists:users,id'],
            'symptoms'  => ['required', 'string', 'max:1000'],
            'date'      => ['required', 'date'],
            'period'    => ['required', 'in:morning,afternoon'],
        ];

        $validated = $request->validate($rules);

        $user = Auth::user();
        if (!($user && method_exists($user, 'isAdmin') && $user->isAdmin())) {
            if (array_key_exists('vet_id', $validated)) {
                unset($validated['vet_id']);
            }
        }

        return $validated;
    }
}

