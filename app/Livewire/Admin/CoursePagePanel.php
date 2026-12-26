<?php

namespace App\Livewire\Admin;

use App\Models\CoursePage;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CoursePagePanel extends Component
{
    #[Locked]
    public string $slug;

    public string $title = '';

    public string $content = '';

    public ?string $updatedAt = null;

    public function mount(string $slug): void
    {
        $defaults = CoursePage::defaults();
        abort_unless(isset($defaults[$slug]), 404);

        $this->slug = $slug;

        $page = CoursePage::firstOrCreate(
            ['slug' => $slug],
            [
                'title' => $defaults[$slug]['title'],
                'content' => $defaults[$slug]['content'],
            ]
        );

        $this->title = $page->title;
        $this->content = (string) ($page->content ?? '');
        $this->updatedAt = $page->updated_at?->format('d/m/Y H:i');
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no debe superar los 255 caracteres.',
        ]);

        $page = CoursePage::updateOrCreate(
            ['slug' => $this->slug],
            [
                'title' => trim($this->title),
                'content' => $this->sanitizeHtml($this->content),
            ]
        );

        $this->title = $page->title;
        $this->content = (string) ($page->content ?? '');
        $this->updatedAt = $page->updated_at?->format('d/m/Y H:i');

        session()->flash('message', 'Cambios guardados correctamente.');
    }

    private function sanitizeHtml(?string $content): ?string
    {
        if (empty($content)) {
            return $content;
        }

        $clean = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $content);
        $clean = preg_replace('/on[a-z]+\s*=\s*"[^"]*"/i', '', $clean);
        $clean = preg_replace('/on[a-z]+\s*=\s*\'[^\']*\'/i', '', $clean);
        $clean = preg_replace('/on[a-z]+\s*=\s*[^ >]+/i', '', $clean);
        $clean = preg_replace('/javascript\s*:/i', '', $clean);

        return $clean;
    }

    public function render()
    {
        $isCriterios = $this->slug === CoursePage::SLUG_CRITERIOS;

        return view('livewire.admin.course-page-panel', [
            'heroTitle' => $isCriterios ? '📋 Criterios de Evaluación' : '📚 Bibliografía del Curso',
            'heroDescription' => $isCriterios
                ? 'Edita los criterios de evaluación, ponderaciones, formato de entrega y recomendaciones visibles para los alumnos.'
                : 'Gestiona las referencias bibliográficas y fuentes de consulta disponibles para los alumnos.',
            'sectionTitle' => $isCriterios ? 'Editar página de Criterios' : 'Editar página de Bibliografía',
        ]);
    }
}
