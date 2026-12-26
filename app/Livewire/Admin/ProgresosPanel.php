<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Services\ProgressCalculator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Livewire\Component;
use Livewire\WithPagination;

class ProgresosPanel extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $calculator = app(ProgressCalculator::class);
        $totalWeight = $calculator->catalogWeight();
        $allAlumnos = $calculator->withUserProgress(User::query()
            ->select('id', 'name', 'email')
            ->where('role', 'user')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
        )
            ->orderBy('name')
            ->get()
            ->map(function ($alumno) use ($calculator, $totalWeight) {
                $alumno->avance_total = $calculator->percentage($alumno->reading_weight + $alumno->problem_weight, $totalWeight);

                return $alumno;
            });

        $promedio = round($allAlumnos->avg('avance_total') ?? 0);

        $totalLecturasCompletadas = $allAlumnos->sum('lecturas_completadas');
        $totalProblemasCompletados = $allAlumnos->sum('problemas_completados');

        $perPage = 10;
        $total = $allAlumnos->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $currentPage = min(max(1, (int) $this->getPage()), $lastPage);

        $alumnos = new LengthAwarePaginator(
            $allAlumnos->forPage($currentPage, $perPage)->values(),
            $total,
            $perPage,
            $currentPage,
            [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );

        return view('livewire.admin.progresos-panel', [
            'alumnos' => $alumnos,
            'promedio' => $promedio,
            'totalLecturasCompletadas' => $totalLecturasCompletadas,
            'totalProblemasCompletados' => $totalProblemasCompletados,
            'topAlumno' => $allAlumnos->sortByDesc('avance_total')->first(),
            'bajoAlumno' => $allAlumnos->sortBy('avance_total')->first(),
        ]);
    }
}
