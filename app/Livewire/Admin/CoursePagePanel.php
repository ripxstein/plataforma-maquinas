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

    #[Locked]
    public string $initialSnapshot = '';

    #[Locked]
    public bool $showUnsavedModal = false;

    #[Locked]
    public ?string $pendingLeaveUrl = null;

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
        $this->markClean();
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
        $this->markClean();

        session()->flash('message', 'Cambios guardados correctamente.');
    }

    public function confirmLeaveTo(string $url): void
    {
        $this->pendingLeaveUrl = $this->sanitizeInternalUrl($url);
        $this->showUnsavedModal = true;
    }

    public function cancelLeave(): void
    {
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
    }

    public function discardAndLeave(): void
    {
        $targetUrl = $this->pendingLeaveUrl ?: route('admin.inicio');
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
        $this->initialSnapshot = '';

        $this->redirect($targetUrl, navigate: true);
    }

    private function markClean(): void
    {
        $this->initialSnapshot = json_encode([
            'title' => (string) $this->title,
            'content' => (string) $this->content,
        ], JSON_UNESCAPED_UNICODE);
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
    }

    private function sanitizeInternalUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $parsed = parse_url($url);
        $currentHost = request()->getHost();
        if (! empty($parsed['host']) && $parsed['host'] === $currentHost) {
            $path = $parsed['path'] ?? '/';
            $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';
            $fragment = isset($parsed['fragment']) ? '#'.$parsed['fragment'] : '';

            return $path.$query.$fragment;
        }

        return null;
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
