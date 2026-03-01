<?php

namespace App\Http\Controllers;

use App\Http\Requests\IncidentRequest;
use App\Repositories\IIncidentRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IncidentController extends Controller
{
    public function __construct(private IIncidentRepository $repository) {}

    // Home page
    public function home(): View
    {
        return view('home');
    }

    // List of incidents
    public function index(): View
    {
        $incidents = $this->repository->getAll();
        return view('incidents.index', compact('incidents'));
    }

    // Creation form
    public function create(): View
    {
        return view('incidents.create');
    }

    // Store a new incident
    public function store(IncidentRequest $request): RedirectResponse
    {
        $incident = (object)[
            'titre' => $request->titre,
            'description' => $request->description,
            'gravite' => $request->gravite,
            'statut' => $request->statut,
        ];

        $this->repository->add($incident);

        return redirect()->route('incidents.index')
            ->with('success', 'Incident created successfully');
    }

    // Incident details
    public function show(int $id): View
    {
        $incident = $this->repository->getById($id);
        
        if (!$incident) {
            abort(404);
        }

        return view('incidents.show', compact('incident'));
    }

    // Editing form
    public function edit(int $id): View
    {
        $incident = $this->repository->getById($id);
        
        if (!$incident) {
            abort(404);
        }

        return view('incidents.edit', compact('incident'));
    }

    // Update an incident
    public function update(IncidentRequest $request, int $id): RedirectResponse
    {
        $incident = (object)[
            'IncidentId' => $id,
            'titre' => $request->titre,
            'description' => $request->description,
            'gravite' => $request->gravite,
            'statut' => $request->statut,
        ];

        $success = $this->repository->update($incident);

        if ($success) {
            return redirect()->route('incidents.index')
                ->with('success', 'Incident successfully modified');
        }

        return redirect()->back()->with('error', 'Error during modification');
    }

    // Deletion confirmation
    public function delete(int $id): View
    {
        $incident = $this->repository->getById($id);
        
        if (!$incident) {
            abort(404);
        }

        return view('incidents.delete', compact('incident'));
    }

    // Delete an incident
    public function destroy(int $id): RedirectResponse
    {
        $success = $this->repository->delete($id);

        if ($success) {
            return redirect()->route('incidents.index')
                ->with('success', 'Incident successfully deleted');
        }

        return redirect()->back()->with('error', 'Error during deletion');
    }
}
