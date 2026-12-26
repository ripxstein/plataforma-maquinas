<?php

namespace App\Livewire\Admin;

use App\Models\Module;
use App\Models\ModuleItem;
use App\Models\Problem;
use App\Services\AnswerEvaluator;
use App\Services\ChoiceOptionValidator;
use App\Services\ProblemWriter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ComponentesPanel extends Component
{
    use WithFileUploads;
    use WithPagination;

    // View state: 'list' or 'builder'
    public string $viewMode = 'list';

    // Filters for list
    public string $search = '';

    public string $moduleFilter = '';

    public string $typeFilter = ''; // '', 'examples', 'exercises'

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingModuleFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    // Active Problem Data (General Settings)
    public ?int $problemId = null;

    public ?int $moduleItemId = null;

    public string $title = '';

    public string $slug = '';

    public ?string $content = '';

    public string $component = 'problemas.problema-dinamico';

    public int $order = 1;

    public int $percentage = 35;

    public bool $isActive = true;

    public bool $isExample = false;

    // Steps Collection in Builder (in-memory or synced)
    public array $stepsData = [];

    // Step Editor Modal/Drawer state
    public bool $showStepModal = false;

    public ?int $editingStepIndex = null;

    // Form fields for active step editing
    public string $stepTitle = '';

    public string $stepInstruction = '';

    public string $stepAnswerType = 'numeric'; // numeric, multiple_choice, true_false, text

    public bool $stepAllowsMultipleCorrect = false;

    public array $optionImageUploads = [];

    public string $stepCorrectAnswer = '';

    public $stepTolerance = 0.01;

    public string $stepToleranceType = 'absolute'; // absolute, percentage

    public string $stepUnit = '';

    public string $stepSuccessMessage = '¡Correcto! Puedes continuar con el siguiente paso.';

    public string $stepErrorMessage = 'Respuesta incorrecta. Revisa tus cálculos.';

    public string $stepReminderMessage = '';

    // Step Image settings
    public string $stepImageUrl = '';

    public string $stepImageAlt = '';

    public string $stepImageCaption = '';

    public string $stepImageSource = '';

    public string $stepImageAlign = 'align-center';

    public string $stepImageMaxWidth = '75%';

    public string $stepImageTrigger = 'always'; // always, on_error, on_success

    // Step Multiple Choice Options
    public array $stepOptions = [
        ['option_text' => '', 'is_correct' => false],
        ['option_text' => '', 'is_correct' => false],
    ];

    // Real-time Student Preview Simulator State
    public int $previewCurrentStep = 1;

    public array $previewAnswers = [];

    public array $previewMessages = [];

    public array $previewShowImages = [];

    public bool $previewCompleted = false;

    // Unsaved changes guard state
    #[Locked]
    public string $initialSnapshot = '';

    #[Locked]
    public string $stepsSignature = '';

    #[Locked]
    public bool $showUnsavedModal = false;

    #[Locked]
    public ?string $pendingLeaveUrl = null;

    public function mount()
    {
        // Default init
    }

    // Auto-generate slug when title changes
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedIsExample($value)
    {
        if ($value) {
            $this->percentage = 0;
        } elseif ($this->percentage === 0) {
            $this->percentage = 35;
        }
    }

    public function createComponent()
    {
        $this->resetValidation();
        $this->problemId = null;

        $firstReading = ModuleItem::orderBy('module_id')->orderBy('order')->first();
        $this->moduleItemId = $firstReading ? $firstReading->id : null;
        $this->title = 'Nuevo Problema Interactivo';
        $this->slug = Str::slug($this->title);
        $this->content = '<p>Describe aquí el enunciado general del problema para el estudiante.</p>';
        $this->component = 'problemas.problema-dinamico';
        $this->order = (Problem::where('module_item_id', $this->moduleItemId)->max('order') ?? 0) + 1;
        $this->percentage = 35;
        $this->isActive = true;
        $this->isExample = false;

        // Initialize with 2 default sample steps
        $this->stepsData = [

        ];

        $this->resetPreviewSimulator();
        $this->viewMode = 'builder';
        $this->markBuilderClean();
    }

    public function editComponent(int $id)
    {
        $this->resetValidation();
        $problem = Problem::with(['steps.options' => function ($q) {
            $q->orderBy('order');
        }])->findOrFail($id);

        $this->problemId = $problem->id;
        $this->moduleItemId = $problem->module_item_id;
        $this->title = $problem->title;
        $this->slug = $problem->slug;
        $this->content = $problem->content;
        $this->component = $problem->component ?: 'problemas.problema-dinamico';
        $this->order = $problem->order;
        $this->percentage = $problem->percentage;
        $this->isActive = $problem->is_active ?? true;
        $this->isExample = (bool) ($problem->is_example ?? false);

        // Load steps
        $this->stepsData = [];
        foreach ($problem->steps as $index => $step) {
            $options = [];
            foreach ($step->options as $opt) {
                $options[] = [
                    'id' => $opt->id,
                    'option_text' => $opt->option_text,
                    'is_correct' => (bool) $opt->is_correct,
                    'image_url' => $opt->image_url ?? '',
                    'image_alt' => $opt->image_alt ?? '',
                    'client_key' => (string) Str::uuid(),
                ];
            }

            $this->stepsData[] = [
                'id' => $step->id,
                'step_number' => $index + 1,
                'title' => $step->title,
                'instruction' => $step->instruction,
                'answer_type' => $step->answer_type,
                'allows_multiple_correct' => $step->allows_multiple_correct || $step->options->where('is_correct', true)->count() > 1,
                'correct_answer' => (string) $step->correct_answer,
                'tolerance' => $step->tolerance ?? 0.01,
                'tolerance_type' => $step->tolerance_type ?? 'absolute',
                'unit' => $step->unit ?? '',
                'success_message' => $step->success_message ?? '¡Correcto! Puedes continuar.',
                'error_message' => $step->error_message ?? 'Respuesta incorrecta.',
                'reminder_message' => $step->reminder_message ?? '',
                'image_url' => $step->image_url ?? '',
                'image_alt' => $step->image_alt ?? '',
                'image_caption' => $step->image_caption ?? '',
                'image_source' => $step->image_source ?? '',
                'image_align' => $step->image_align ?? 'align-center',
                'image_max_width' => $step->image_max_width ?? '75%',
                'image_trigger' => $step->image_trigger ?? 'always',
                'options' => $options,
            ];
        }

        $this->resetPreviewSimulator();
        $this->viewMode = 'builder';
        $this->markBuilderClean();
    }

    public function saveComponent()
    {
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->title);
        }

        $this->validate([
            'moduleItemId' => 'required|exists:module_items,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'order' => 'required|integer|min:1',
            'percentage' => 'required|integer|min:0|max:100',
        ]);

        if (empty($this->stepsData)) {
            $this->addError('steps', 'El problema debe tener al menos un paso interactivo.');

            return;
        }

        $saved = app(ProblemWriter::class)->save($this->problemId, [
            'module_item_id' => $this->moduleItemId,
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'component' => $this->component ?: 'problemas.problema-dinamico',
            'order' => $this->order,
            'percentage' => $this->percentage,
            'is_active' => $this->isActive,
            'is_example' => $this->isExample,
        ], $this->stepsData);
        $this->problemId = $saved['problem']->id;
        $this->slug = $saved['problem']->slug;
        $this->stepsData = $saved['steps'];
        session()->flash('message', '¡Componente interactivo guardado exitosamente!');
        $this->resetPreviewSimulator();
        $this->markBuilderClean();
    }

    public function requestBackToList(): void
    {
        if ($this->hasUnsavedChanges()) {
            $this->pendingLeaveUrl = null;
            $this->showUnsavedModal = true;

            return;
        }

        $this->backToList();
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
        $targetUrl = $this->pendingLeaveUrl;
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
        $this->initialSnapshot = '';
        $this->stepsSignature = '';

        if ($targetUrl) {
            $this->redirect($targetUrl, navigate: true);

            return;
        }

        $this->backToList();
    }

    public function backToList()
    {
        $this->viewMode = 'list';
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
        $this->initialSnapshot = '';
        $this->stepsSignature = '';
        $this->resetValidation();
        $this->resetPreviewSimulator();
    }

    public function hasUnsavedChanges(): bool
    {
        if ($this->viewMode !== 'builder' || $this->initialSnapshot === '') {
            return false;
        }

        return json_encode($this->currentBuilderSnapshot(), JSON_UNESCAPED_UNICODE) !== $this->initialSnapshot;
    }

    private function markBuilderClean(): void
    {
        $this->stepsSignature = $this->computeStepsSignature();
        $this->initialSnapshot = json_encode($this->currentBuilderSnapshot(), JSON_UNESCAPED_UNICODE);
        $this->showUnsavedModal = false;
        $this->pendingLeaveUrl = null;
    }

    private function syncStepsSignature(): void
    {
        $this->stepsSignature = $this->computeStepsSignature();
    }

    private function currentBuilderSnapshot(): array
    {
        return [
            'moduleItemId' => (string) ($this->moduleItemId ?? ''),
            'title' => (string) $this->title,
            'slug' => (string) $this->slug,
            'content' => (string) ($this->content ?? ''),
            'component' => (string) ($this->component ?: 'problemas.problema-dinamico'),
            'order' => (string) $this->order,
            'percentage' => (string) $this->percentage,
            'isActive' => (bool) $this->isActive,
            'isExample' => (bool) $this->isExample,
            'stepsSignature' => $this->computeStepsSignature(),
        ];
    }

    private function computeStepsSignature(): string
    {
        $normalized = [];

        foreach ($this->stepsData as $step) {
            $options = [];
            foreach ($step['options'] ?? [] as $opt) {
                $options[] = [
                    'id' => isset($opt['id']) && $opt['id'] !== '' ? (int) $opt['id'] : null,
                    'option_text' => (string) ($opt['option_text'] ?? ''),
                    'is_correct' => (bool) ($opt['is_correct'] ?? false),
                    'image_url' => (string) ($opt['image_url'] ?? ''),
                    'image_alt' => (string) ($opt['image_alt'] ?? ''),
                ];
            }

            $normalized[] = [
                'id' => isset($step['id']) && $step['id'] !== '' ? (int) $step['id'] : null,
                'step_number' => (int) ($step['step_number'] ?? 0),
                'title' => (string) ($step['title'] ?? ''),
                'instruction' => (string) ($step['instruction'] ?? ''),
                'answer_type' => (string) ($step['answer_type'] ?? 'numeric'),
                'allows_multiple_correct' => (bool) ($step['allows_multiple_correct'] ?? false),
                'correct_answer' => (string) ($step['correct_answer'] ?? ''),
                'tolerance' => (string) ($step['tolerance'] ?? '0.01'),
                'tolerance_type' => (string) ($step['tolerance_type'] ?? 'absolute'),
                'unit' => (string) ($step['unit'] ?? ''),
                'success_message' => (string) ($step['success_message'] ?? ''),
                'error_message' => (string) ($step['error_message'] ?? ''),
                'reminder_message' => (string) ($step['reminder_message'] ?? ''),
                'image_url' => (string) ($step['image_url'] ?? ''),
                'image_alt' => (string) ($step['image_alt'] ?? ''),
                'image_caption' => (string) ($step['image_caption'] ?? ''),
                'image_source' => (string) ($step['image_source'] ?? ''),
                'image_align' => (string) ($step['image_align'] ?? 'align-center'),
                'image_max_width' => (string) ($step['image_max_width'] ?? '75%'),
                'image_trigger' => (string) ($step['image_trigger'] ?? 'always'),
                'options' => $options,
            ];
        }

        return sha1(json_encode($normalized, JSON_UNESCAPED_UNICODE));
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

    public function duplicateComponent(int $id)
    {
        $original = Problem::findOrFail($id);
        app(ProblemWriter::class)->duplicate($id);
        session()->flash('message', 'Componente «'.$original->title.'» duplicado con éxito.');
    }

    public function deleteComponent(int $id)
    {
        $problem = Problem::findOrFail($id);
        $title = $problem->title;

        $problem->delete();

        session()->flash('message', 'Componente «'.$title.'» eliminado.');
    }

    // ==========================================
    // STEP MANAGER ACTIONS (IN-BUILDER)
    // ==========================================

    public function openAddStepModal()
    {
        $this->resetValidation();
        $this->optionImageUploads = [];
        $this->stepAllowsMultipleCorrect = false;
        $this->editingStepIndex = null;
        $nextNum = count($this->stepsData) + 1;

        $this->stepTitle = "Paso {$nextNum}";
        $this->stepInstruction = '';
        $this->stepAnswerType = 'numeric';
        $this->stepCorrectAnswer = '';
        $this->stepTolerance = 0.01;
        $this->stepToleranceType = 'absolute';
        $this->stepUnit = '';
        $this->stepSuccessMessage = '¡Correcto! Puedes continuar con el siguiente paso.';
        $this->stepErrorMessage = 'Respuesta incorrecta. Revisa tus cálculos.';
        $this->stepReminderMessage = '';

        $this->stepImageUrl = '';
        $this->stepImageAlt = '';
        $this->stepImageCaption = '';
        $this->stepImageSource = '';
        $this->stepImageAlign = 'align-center';
        $this->stepImageMaxWidth = '75%';
        $this->stepImageTrigger = 'always';

        $this->stepOptions = [
            ['option_text' => '', 'is_correct' => true],
            ['option_text' => '', 'is_correct' => false],
        ];

        $this->prepareOptionKeys();
        $this->showStepModal = true;
    }

    public function openEditStepModal(int $index)
    {
        if (! isset($this->stepsData[$index])) {
            return;
        }

        $this->editingStepIndex = $index;
        $this->resetValidation();
        $this->optionImageUploads = [];
        $s = $this->stepsData[$index];

        $this->stepTitle = $s['title'] ?? '';
        $this->stepInstruction = $s['instruction'] ?? '';
        $this->stepAnswerType = $s['answer_type'] ?? 'numeric';
        $this->stepAllowsMultipleCorrect = (bool) ($s['allows_multiple_correct'] ?? false);
        $this->stepCorrectAnswer = $s['correct_answer'] ?? '';
        $this->stepTolerance = $s['tolerance'] ?? 0.01;
        $this->stepToleranceType = $s['tolerance_type'] ?? 'absolute';
        $this->stepUnit = $s['unit'] ?? '';
        $this->stepSuccessMessage = $s['success_message'] ?? '¡Correcto!';
        $this->stepErrorMessage = $s['error_message'] ?? 'Respuesta incorrecta.';
        $this->stepReminderMessage = $s['reminder_message'] ?? '';

        $this->stepImageUrl = $s['image_url'] ?? '';
        $this->stepImageAlt = $s['image_alt'] ?? '';
        $this->stepImageCaption = $s['image_caption'] ?? '';
        $this->stepImageSource = $s['image_source'] ?? '';
        $this->stepImageAlign = $s['image_align'] ?? 'align-center';
        $this->stepImageMaxWidth = $s['image_max_width'] ?? '75%';
        $this->stepImageTrigger = $s['image_trigger'] ?? 'always';

        $this->stepOptions = ! empty($s['options']) ? $s['options'] : [
            ['option_text' => '', 'is_correct' => true],
            ['option_text' => '', 'is_correct' => false],
        ];

        $this->prepareOptionKeys();
        $this->showStepModal = true;
    }

    public function saveStepModal()
    {
        if ($this->isExample) {
            $this->validate([
                'stepTitle' => 'required|string|max:255',
            ]);

            $stepPayload = [
                'id' => ($this->editingStepIndex !== null && isset($this->stepsData[$this->editingStepIndex]['id']))
                    ? $this->stepsData[$this->editingStepIndex]['id']
                    : null,
                'step_number' => ($this->editingStepIndex !== null)
                    ? ($this->editingStepIndex + 1)
                    : (count($this->stepsData) + 1),
                'title' => $this->stepTitle,
                'instruction' => $this->stepInstruction,
                'answer_type' => 'informational',
                'correct_answer' => '',
                'tolerance' => 0.01,
                'tolerance_type' => 'absolute',
                'unit' => '',
                'success_message' => 'Paso revisado.',
                'error_message' => '',
                'reminder_message' => '',
                'image_url' => $this->stepImageUrl,
                'image_alt' => $this->stepImageAlt,
                'image_caption' => $this->stepImageCaption,
                'image_source' => $this->stepImageSource,
                'image_align' => $this->stepImageAlign,
                'image_max_width' => $this->stepImageMaxWidth,
                'image_trigger' => $this->stepImageTrigger,
                'options' => [],
            ];

            if ($this->editingStepIndex !== null) {
                $this->stepsData[$this->editingStepIndex] = $stepPayload;
            } else {
                $this->stepsData[] = $stepPayload;
            }

            $this->closeStepModal();
            $this->resetPreviewSimulator();
            $this->syncStepsSignature();

            return;
        }

        $this->validate([
            'stepTitle' => 'required|string|max:255',
            'stepAnswerType' => 'required|in:numeric,multiple_choice,true_false,text',
        ]);

        if ($this->stepAnswerType === 'numeric') {
            $this->validate([
                'stepCorrectAnswer' => 'required|numeric',
            ]);
        } elseif ($this->stepAnswerType === 'multiple_choice') {
            app(ChoiceOptionValidator::class)->validate($this->stepOptions, $this->stepAllowsMultipleCorrect);
        } elseif ($this->stepAnswerType === 'true_false') {
            if ($this->stepCorrectAnswer === '') {
                $this->stepCorrectAnswer = '1';
            }
        } else {
            $this->validate([
                'stepCorrectAnswer' => 'required|string',
            ]);
        }

        $stepPayload = [
            'id' => ($this->editingStepIndex !== null && isset($this->stepsData[$this->editingStepIndex]['id']))
                ? $this->stepsData[$this->editingStepIndex]['id']
                : null,
            'step_number' => ($this->editingStepIndex !== null)
                ? ($this->editingStepIndex + 1)
                : (count($this->stepsData) + 1),
            'title' => $this->stepTitle,
            'instruction' => $this->stepInstruction,
            'answer_type' => $this->stepAnswerType,
            'allows_multiple_correct' => $this->stepAnswerType === 'multiple_choice' && $this->stepAllowsMultipleCorrect,
            'correct_answer' => (string) $this->stepCorrectAnswer,
            'tolerance' => is_numeric($this->stepTolerance) ? (float) $this->stepTolerance : 0.01,
            'tolerance_type' => $this->stepToleranceType,
            'unit' => $this->stepUnit,
            'success_message' => $this->stepSuccessMessage,
            'error_message' => $this->stepErrorMessage,
            'reminder_message' => $this->stepReminderMessage,
            'image_url' => $this->stepImageUrl,
            'image_alt' => $this->stepImageAlt,
            'image_caption' => $this->stepImageCaption,
            'image_source' => $this->stepImageSource,
            'image_align' => $this->stepImageAlign,
            'image_max_width' => $this->stepImageMaxWidth,
            'image_trigger' => $this->stepImageTrigger,
            'options' => $this->stepOptions,
        ];

        if ($this->editingStepIndex !== null) {
            $this->stepsData[$this->editingStepIndex] = $stepPayload;
        } else {
            $this->stepsData[] = $stepPayload;
        }

        $this->showStepModal = false;
        $this->resetPreviewSimulator();
        $this->syncStepsSignature();
    }

    public function closeStepModal()
    {
        $this->showStepModal = false;
        $this->optionImageUploads = [];
    }

    public function duplicateStep(int $index)
    {
        if (! isset($this->stepsData[$index])) {
            return;
        }

        $stepToCopy = $this->stepsData[$index];
        $cloned = $stepToCopy;
        $cloned['id'] = null;
        $cloned['title'] = $cloned['title'].' (Copia)';
        $cloned['step_number'] = count($this->stepsData) + 1;

        if (! empty($cloned['options'])) {
            foreach ($cloned['options'] as $k => $opt) {
                $cloned['options'][$k]['id'] = null;
            }
        }

        array_splice($this->stepsData, $index + 1, 0, [$cloned]);
        $this->reindexSteps();
        $this->resetPreviewSimulator();
        $this->syncStepsSignature();
    }

    public function deleteStep(int $index)
    {
        if (isset($this->stepsData[$index])) {
            array_splice($this->stepsData, $index, 1);
            $this->reindexSteps();
            $this->resetPreviewSimulator();
            $this->syncStepsSignature();
        }
    }

    public function moveStepUp(int $index)
    {
        if ($index > 0 && isset($this->stepsData[$index])) {
            $temp = $this->stepsData[$index - 1];
            $this->stepsData[$index - 1] = $this->stepsData[$index];
            $this->stepsData[$index] = $temp;
            $this->reindexSteps();
            $this->resetPreviewSimulator();
            $this->syncStepsSignature();
        }
    }

    public function moveStepDown(int $index)
    {
        if ($index < count($this->stepsData) - 1 && isset($this->stepsData[$index])) {
            $temp = $this->stepsData[$index + 1];
            $this->stepsData[$index + 1] = $this->stepsData[$index];
            $this->stepsData[$index] = $temp;
            $this->reindexSteps();
            $this->resetPreviewSimulator();
            $this->syncStepsSignature();
        }
    }

    private function reindexSteps()
    {
        foreach ($this->stepsData as $i => $step) {
            $this->stepsData[$i]['step_number'] = $i + 1;
        }
    }

    // Step Options helpers for Multiple Choice
    public function addOptionToActiveStep()
    {
        $this->stepOptions[] = [
            'id' => null,
            'option_text' => '',
            'is_correct' => false,
            'image_url' => '',
            'image_alt' => '',
            'client_key' => (string) Str::uuid(),
        ];
    }

    public function removeOptionFromActiveStep(int $index)
    {
        if (count($this->stepOptions) > 2 && isset($this->stepOptions[$index])) {
            unset($this->optionImageUploads[$this->stepOptions[$index]['client_key'] ?? '']);
            unset($this->stepOptions[$index]);
            $this->stepOptions = array_values($this->stepOptions);
        }
    }

    public function setOptionAsCorrect(int $index)
    {
        if (! isset($this->stepOptions[$index])) {
            return;
        }
        if ($this->stepAllowsMultipleCorrect) {
            $this->stepOptions[$index]['is_correct'] = ! $this->stepOptions[$index]['is_correct'];

            return;
        }
        foreach ($this->stepOptions as $i => $opt) {
            $this->stepOptions[$i]['is_correct'] = ($i === $index);
        }
    }

    public function updatedStepAllowsMultipleCorrect(): void
    {
        if (! $this->stepAllowsMultipleCorrect) {
            $first = collect($this->stepOptions)->search(fn ($option) => ! empty($option['is_correct']));
            foreach ($this->stepOptions as $index => $option) {
                $this->stepOptions[$index]['is_correct'] = $first !== false && $index === $first;
            }
        }
    }

    private function prepareOptionKeys(): void
    {
        foreach ($this->stepOptions as &$option) {
            // Renovar la clave al abrir el modal evita asignar una subida tardía a otro paso.
            $option['client_key'] = (string) Str::uuid();
            $option['image_url'] ??= '';
            $option['image_alt'] ??= '';
        }
        unset($option);
    }

    public function updatedOptionImageUploads($upload, string $key): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
        $index = collect($this->stepOptions)->search(fn ($option) => ($option['client_key'] ?? '') === $key);
        if (! $this->showStepModal || $index === false) {
            return;
        }
        $this->validate([
            'optionImageUploads.'.$key => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:10240',
        ], [
            'optionImageUploads.*.image' => 'Selecciona un archivo de imagen válido.',
            'optionImageUploads.*.mimes' => 'La imagen debe ser JPG, PNG, GIF o WebP.',
            'optionImageUploads.*.max' => 'La imagen no debe superar los 10 MB.',
        ]);
        $filename = Str::uuid().'.'.$upload->extension();
        try {
            Storage::build(['driver' => 'local', 'root' => public_path('images/uploads'), 'throw' => true])
                ->putFileAs('', $upload, $filename);
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages(['optionImageUploads.'.$key => 'No pudimos guardar la imagen. Vuelve a intentarlo.']);
        }
        $this->stepOptions[$index]['image_url'] = '/images/uploads/'.$filename;
        unset($this->optionImageUploads[$key]);
    }

    public function removeOptionImage(string $key): void
    {
        $index = collect($this->stepOptions)->search(fn ($option) => ($option['client_key'] ?? '') === $key);
        if ($index !== false) {
            $this->stepOptions[$index]['image_url'] = '';
            $this->stepOptions[$index]['image_alt'] = '';
            unset($this->optionImageUploads[$key]);
            $this->resetValidation('optionImageUploads.'.$key);
        }
    }

    // ==========================================
    // REAL-TIME PREVIEW SIMULATOR METHODS
    // ==========================================

    public function resetPreviewSimulator()
    {
        $this->previewCurrentStep = 1;
        $this->previewAnswers = [];
        $this->previewMessages = [];
        $this->previewShowImages = [];
        $this->previewCompleted = false;

        foreach ($this->stepsData as $idx => $step) {
            $this->previewAnswers[$idx] = '';
        }

        $this->dispatch('render-math');
    }

    public function testPreviewStep(int $index)
    {
        if (! isset($this->stepsData[$index])) {
            return;
        }

        $step = $this->stepsData[$index];
        $userAnswer = $this->previewAnswers[$index] ?? null;
        $isOk = app(AnswerEvaluator::class)->evaluate($step, $userAnswer, $step['options'] ?? []);
        if ($isOk) {
            $this->previewMessages[$index] = [
                'ok' => true,
                'text' => $step['success_message'] ?: '¡Correcto! Puedes continuar con el siguiente paso.',
                'reminder' => null,
            ];

            if (($step['image_trigger'] ?? 'always') === 'on_success') {
                $this->previewShowImages[$index] = true;
            } elseif (($step['image_trigger'] ?? 'always') === 'on_error') {
                $this->previewShowImages[$index] = false;
            }

            if ($index + 1 >= count($this->stepsData)) {
                $this->previewCompleted = true;
                $this->previewCurrentStep = count($this->stepsData) + 1;
            } else {
                $this->previewCurrentStep = max($this->previewCurrentStep, $index + 2);
            }
        } else {
            $this->previewMessages[$index] = [
                'ok' => false,
                'text' => $step['error_message'] ?: 'Respuesta incorrecta. Revisa tus cálculos.',
                'reminder' => $step['reminder_message'] ?? '',
            ];

            if (($step['image_trigger'] ?? 'always') === 'on_error') {
                $this->previewShowImages[$index] = true;
            }
        }

        $this->dispatch('render-math');
    }

    public function testPreviewExampleStep(int $index)
    {
        $this->previewMessages[$index] = [
            'ok' => true,
            'text' => 'Paso revisado.',
            'reminder' => null,
        ];

        if ($index + 1 >= count($this->stepsData)) {
            $this->previewCompleted = true;
            $this->previewCurrentStep = count($this->stepsData) + 1;
        } else {
            $this->previewCurrentStep = max($this->previewCurrentStep, $index + 2);
        }

        $this->dispatch('render-math');
    }

    public function render()
    {
        $modules = Module::query()
            ->when($this->viewMode === 'builder', fn ($q) => $q->with([
                'items' => fn ($items) => $items->select('id', 'module_id', 'title', 'order'),
            ]))
            ->orderBy('order')
            ->get(['id', 'title', 'order']);

        $problemsList = collect();

        if ($this->viewMode === 'list') {
            $query = Problem::select('id', 'module_item_id', 'title', 'slug', 'component', 'order', 'is_example', 'is_active', 'created_at')
                ->with([
                    'moduleItem' => fn ($q) => $q->select('id', 'module_id', 'title'),
                    'moduleItem.module' => fn ($q) => $q->select('id', 'title'),
                ])
                ->withCount('steps')
                ->orderBy('module_item_id')
                ->orderBy('order');

            if ($this->search !== '') {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('slug', 'like', '%'.$this->search.'%');
                });
            }

            if ($this->moduleFilter !== '') {
                $query->whereHas('moduleItem', function ($q) {
                    $q->where('module_id', $this->moduleFilter);
                });
            }

            if ($this->typeFilter === 'examples') {
                $query->where('is_example', true);
            } elseif ($this->typeFilter === 'exercises') {
                $query->where('is_example', false);
            }

            $problemsList = $query->paginate(10);
        }

        return view('livewire.admin.componentes-panel', [
            'modules' => $modules,
            'problemsList' => $problemsList,
        ]);
    }
}
