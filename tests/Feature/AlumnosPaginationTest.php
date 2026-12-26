<?php

use App\Livewire\Admin\AccessCodesPanel;
use App\Livewire\Admin\AlumnosPanel;
use App\Livewire\Admin\ComponentesPanel;
use App\Livewire\Admin\ContenidoPanel;
use App\Livewire\Admin\ProgresosPanel;
use App\Models\AccessCode;
use App\Models\Module;
use App\Models\ModuleItem;
use App\Models\Problem;
use App\Models\User;
use App\Models\UserItemProgress;
use Livewire\Livewire;

test('alumnos panel renders spanish light-themed pagination and navigates pages', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    User::factory()->count(12)->create(['role' => 'user']);

    $component = Livewire::actingAs($admin)
        ->test(AlumnosPanel::class)
        ->assertSee('Mostrando')
        ->assertSee('resultados')
        ->assertSee('Navegación de paginación', false)
        ->assertSee('Ir a la página 2', false)
        ->assertDontSee('Showing')
        ->assertDontSee('results')
        ->assertDontSee('dark:bg-gray-800', false);

    $component->call('gotoPage', 2)
        ->assertSee('Mostrando')
        ->assertSee('11')
        ->assertSee('12');
});

test('progresos panel paginates students in spanish while keeping global kpis', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $module = Module::create(['title' => 'Módulo Prog', 'slug' => 'modulo-prog', 'order' => 1]);
    $item = ModuleItem::create([
        'module_id' => $module->id,
        'title' => 'Lectura 1',
        'type' => 'lectura',
        'order' => 1,
        'percentage' => 100,
    ]);

    $students = collect();
    for ($i = 1; $i <= 12; $i++) {
        $students->push(User::factory()->create([
            'role' => 'user',
            'name' => sprintf('Alumno %02d', $i),
        ]));
    }

    // Complete reading for the 12th student (on page 2)
    UserItemProgress::create([
        'user_id' => $students->last()->id,
        'module_item_id' => $item->id,
        'completed' => true,
        'completed_at' => now(),
    ]);

    $component = Livewire::actingAs($admin)
        ->test(ProgresosPanel::class)
        ->assertSee('Mostrando')
        ->assertSee('Alumno 01')
        ->assertDontSee('Alumno 11')
        ->assertViewHas('alumnos', fn ($page) => $page->count() === 10 && $page->total() === 12)
        ->assertViewHas('topAlumno', fn ($top) => $top->id === $students->last()->id && $top->avance_total === 100);

    $component->call('gotoPage', 2)
        ->assertSee('Alumno 11')
        ->assertViewHas('alumnos', fn ($page) => $page->count() === 2 && $page->currentPage() === 2);

    // Searching resets page back to 1
    $component->set('search', 'Alumno 02')
        ->assertSee('Alumno 02');
});

test('contenido panel paginates modules and keeps all modules available in modals', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    for ($i = 1; $i <= 7; $i++) {
        Module::create([
            'title' => sprintf('Módulo Paginado %02d', $i),
            'slug' => sprintf('modulo-paginado-%02d', $i),
            'order' => $i,
        ]);
    }

    $component = Livewire::actingAs($admin)
        ->test(ContenidoPanel::class)
        ->assertSee('7 Módulos en total')
        ->assertSee('Módulo Paginado 01')
        ->assertDontSee('Módulo Paginado 07')
        ->assertSee('Mostrando');

    $component->call('gotoPage', 2)
        ->assertSee('Módulo Paginado 07')
        ->assertDontSee('Módulo Paginado 01');

    // Modal selector still lists module 01 even while on page 2
    $component->call('openReadingModal')
        ->assertSee('1. Módulo Paginado 01')
        ->assertSee('7. Módulo Paginado 07');
});

test('componentes panel paginates problems and resets page on filter change', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $module = Module::create(['title' => 'Módulo Comp', 'slug' => 'modulo-comp', 'order' => 1]);
    $item = ModuleItem::create([
        'module_id' => $module->id,
        'title' => 'Lectura Comp',
        'type' => 'lectura',
        'order' => 1,
        'percentage' => 50,
    ]);

    for ($i = 1; $i <= 12; $i++) {
        Problem::create([
            'module_item_id' => $item->id,
            'title' => sprintf('Componente %02d', $i),
            'slug' => sprintf('componente-%02d', $i),
            'component' => 'problemas.problema-dinamico',
            'order' => $i,
            'percentage' => 10,
            'is_active' => true,
            'is_example' => false,
        ]);
    }

    $component = Livewire::actingAs($admin)
        ->test(ComponentesPanel::class)
        ->assertSee('12 Registrados')
        ->assertSee('Componente 01')
        ->assertDontSee('Componente 12')
        ->assertSee('Mostrando');

    $component->call('gotoPage', 2)
        ->assertSee('Componente 12')
        ->assertDontSee('Componente 01');

    $component->set('search', 'Componente 03')
        ->assertSee('Componente 03');
});

test('access codes panel paginates codes in spanish', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    for ($i = 1; $i <= 12; $i++) {
        AccessCode::create([
            'code' => sprintf('COD%02d', $i),
            'group_name' => sprintf('G%02d', $i),
            'active' => true,
        ]);
    }

    $component = Livewire::actingAs($admin)
        ->test(AccessCodesPanel::class)
        ->assertSee('COD01')
        ->assertDontSee('COD12')
        ->assertSee('Mostrando')
        ->assertDontSee('Showing');

    $component->call('gotoPage', 2)
        ->assertSee('COD12')
        ->assertDontSee('COD01');
});
