<?php

use App\Livewire\Admin\CoursePagePanel;
use App\Models\CoursePage;
use App\Models\User;
use Database\Seeders\CoursePageSeeder;
use Illuminate\Support\Facades\Cache;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

test('migration seeds default criterios and bibliografia records in database', function () {
    $criterios = CoursePage::where('slug', CoursePage::SLUG_CRITERIOS)->first();
    $bibliografia = CoursePage::where('slug', CoursePage::SLUG_BIBLIOGRAFIA)->first();

    expect($criterios)->not->toBeNull()
        ->and($criterios->title)->toBe('Criterios de evaluación')
        ->and($criterios->content)->toContain('Prácticas y tareas')
        ->and($criterios->content)->toContain('Formato de entrega');

    expect($bibliografia)->not->toBeNull()
        ->and($bibliografia->title)->toBe('Bibliografía')
        ->and($bibliografia->content)->toContain('Budynas')
        ->and($bibliografia->content)->toContain('Norton');
});

test('students see criterios and bibliografia from database and cannot access admin editors', function () {
    $student = User::factory()->create(['role' => 'user']);

    $this->actingAs($student)
        ->get(route('student.criterios'))
        ->assertOk()
        ->assertSee('Criterios de evaluación')
        ->assertSee('Prácticas y tareas');

    $this->actingAs($student)
        ->get(route('student.bibliografia'))
        ->assertOk()
        ->assertSee('Bibliografía')
        ->assertSee('Budynas');

    $this->actingAs($student)->get(route('admin.criterios'))->assertRedirect();
    $this->actingAs($student)->get(route('admin.bibliografia'))->assertRedirect();
});

test('admin can edit criterios and bibliografia and student views reflect updates immediately', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $student = User::factory()->create(['role' => 'user']);

    // Warm cache before admin edits
    CoursePage::findBySlug(CoursePage::SLUG_CRITERIOS);
    CoursePage::findBySlug(CoursePage::SLUG_BIBLIOGRAFIA);
    expect(Cache::has(CoursePage::cacheKey(CoursePage::SLUG_CRITERIOS)))->toBeTrue();

    $this->actingAs($admin)
        ->get(route('admin.criterios'))
        ->assertOk()
        ->assertSee('Criterios de Evaluación');

    $this->actingAs($admin)
        ->get(route('admin.bibliografia'))
        ->assertOk()
        ->assertSee('Bibliografía del Curso');

    Livewire::actingAs($admin)
        ->test(CoursePagePanel::class, ['slug' => CoursePage::SLUG_CRITERIOS])
        ->set('title', 'Criterios 2027')
        ->set('content', '<p>Nueva regla de evaluación</p><script>alert(1)</script>')
        ->call('save')
        ->assertHasNoErrors();

    Livewire::actingAs($admin)
        ->test(CoursePagePanel::class, ['slug' => CoursePage::SLUG_BIBLIOGRAFIA])
        ->set('title', 'Referencias Actualizadas')
        ->set('content', '<ul><li>Mott, R. L. (2022). Diseño de elementos de máquinas.</li></ul>')
        ->call('save')
        ->assertHasNoErrors();

    $this->actingAs($student)
        ->get(route('student.criterios'))
        ->assertOk()
        ->assertSee('Criterios 2027')
        ->assertSee('Nueva regla de evaluación')
        ->assertDontSee('<script>', false);

    $this->actingAs($student)
        ->get(route('student.bibliografia'))
        ->assertOk()
        ->assertSee('Referencias Actualizadas')
        ->assertSee('Mott, R. L.');

    // Re-running seeder must not overwrite admin edits
    (new CoursePageSeeder)->run();
    expect(CoursePage::where('slug', CoursePage::SLUG_CRITERIOS)->value('title'))->toBe('Criterios 2027');
});

test('course page slug is locked against client tampering', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    expect(fn () => Livewire::actingAs($admin)
        ->test(CoursePagePanel::class, ['slug' => CoursePage::SLUG_CRITERIOS])
        ->set('slug', 'bibliografia'))
        ->toThrow(CannotUpdateLockedPropertyException::class);
});

test('course page cache stores plain attributes compatible with serializable_classes false', function () {
    Cache::forget(CoursePage::cacheKey(CoursePage::SLUG_CRITERIOS));

    $page = CoursePage::findBySlug(CoursePage::SLUG_CRITERIOS);
    $cached = Cache::get(CoursePage::cacheKey(CoursePage::SLUG_CRITERIOS));

    expect($page)->toBeInstanceOf(CoursePage::class)
        ->and($cached)->toBeArray()
        ->and($cached['slug'])->toBe(CoursePage::SLUG_CRITERIOS);
});

test('criterios and bibliografia editors warn on unsaved navigation and clear state after saving', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    foreach ([CoursePage::SLUG_CRITERIOS, CoursePage::SLUG_BIBLIOGRAFIA] as $slug) {
        $component = Livewire::actingAs($admin)
            ->test(CoursePagePanel::class, ['slug' => $slug])
            ->set('title', 'Título editado sin guardar')
            ->call('confirmLeaveTo', 'https://evil.example/phishing')
            ->assertSet('showUnsavedModal', true)
            ->assertSet('pendingLeaveUrl', null)
            ->assertSee('Cambios sin guardar')
            ->call('cancelLeave')
            ->assertSet('showUnsavedModal', false)
            ->assertSet('title', 'Título editado sin guardar')
            ->call('confirmLeaveTo', route('admin.contenido'))
            ->assertSet('showUnsavedModal', true)
            ->call('discardAndLeave')
            ->assertRedirect(route('admin.contenido'));

        // Guardar vuelve a dejar el snapshot limpio
        Livewire::actingAs($admin)
            ->test(CoursePagePanel::class, ['slug' => $slug])
            ->set('title', 'Título guardado '.$slug)
            ->call('save')
            ->assertSet('showUnsavedModal', false);

        expect(CoursePage::where('slug', $slug)->value('title'))->toBe('Título guardado '.$slug);
    }
});
