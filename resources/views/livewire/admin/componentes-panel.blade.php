<div>
    <!-- ======================================================== -->
    <!-- VIEW MODE 1: COMPONENT LISTING                          -->
    <!-- ======================================================== -->
    @if($viewMode === 'list')
        <div wire:key="view-mode-list">
        <!-- Hero Section -->
        <section class="hero" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                <h2>🧩 Constructor de Componentes y Problemas</h2>
                <p>Crea, edita, reordena y prueba visualmente problemas interactivos paso a paso para tus alumnos sin escribir código.</p>
            </div>
            <div>
                <button class="btn-primary" wire:click="createComponent" style="display: flex; align-items: center; gap: 8px; font-size: 1rem; padding: 12px 24px;">
                    <span style="font-size: 1.2rem;">➕</span> Crear Componente
                </button>
            </div>
        </section>

        <!-- Notification Message -->
        @if (session()->has('message'))
            <div class="footer-note" style="margin-bottom:22px; background:#e7f7ea; border-color:#7bc28a; color:#1e5aa8;">
                ✨ {{ session('message') }}
            </div>
        @endif

        <!-- Filters & Search Section -->
        <section class="content-section" style="margin-bottom: 20px;">
            <div class="section-body" style="padding: 18px 24px;">
                <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; justify-content: space-between;">
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; flex: 1; max-width: 700px;">
                        <input 
                            type="text" 
                            class="admin-input" 
                            style="margin: 0; flex: 2; min-width: 200px;" 
                            placeholder="🔍 Buscar por nombre o slug..." 
                            wire:model.live.debounce.300ms="search"
                        >
                        <select class="admin-select" style="margin: 0; flex: 1.2; min-width: 170px;" wire:model.live="moduleFilter">
                            <option value="">-- Todos los Módulos --</option>
                            @foreach($modules as $m)
                                <option value="{{ $m->id }}">Módulo {{ $m->order }}: {{ $m->title }}</option>
                            @endforeach
                        </select>
                        <select class="admin-select" style="margin: 0; flex: 1.1; min-width: 160px;" wire:model.live="typeFilter">
                            <option value="">-- Todos los Tipos --</option>
                            <option value="examples">📘 Ejemplos Resueltos</option>
                            <option value="exercises">✏️ Problemas Prácticos</option>
                        </select>
                    </div>

                    <div style="font-size: 0.9rem; color: var(--gris); font-weight: 600;">
                        Mostrando {{ $problemsList->count() }} de {{ $problemsList->total() }} componente(s)
                    </div>
                </div>
            </div>
        </section>

        <!-- Components List Table / Cards -->
        <section class="content-section">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Listado de Problemas Interactivos</h3>
                <span class="badge">{{ $problemsList->total() }} Registrados</span>
            </div>

            <div class="section-body">
                @if($problemsList->isEmpty())
                    <div class="footer-note" style="text-align: center; padding: 40px;">
                        <p style="font-size: 1.15rem; color: var(--gris); margin-bottom: 16px;">
                            No se encontraron componentes interactivos con los filtros seleccionados.
                        </p>
                        <button class="btn-primary" wire:click="createComponent">
                            ➕ Crear el Primer Componente
                        </button>
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Problema / Componente</th>
                                    <th>Lectura y Módulo</th>
                                    <th style="text-align: center;">Pasos</th>
                                    <th>Tipo</th>
                                    <th style="text-align: center;">Estado</th>
                                    <th>Creación</th>
                                    <th style="text-align: right;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($problemsList as $prob)
                                    @php
                                        $stepsCount = $prob->steps_count;
                                        $isDynamic = empty($prob->component) || $prob->component === 'problemas.problema-dinamico';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div style="font-weight: 700; color: var(--azul-oscuro); font-size: 1.05rem;">
                                                {{ $prob->title }}
                                            </div>
                                            <div style="font-size: 0.8rem; color: var(--gris); margin-top: 2px;">
                                                slug: <code>{{ $prob->slug }}</code>
                                            </div>
                                        </td>
                                        <td>
                                            @if($prob->moduleItem)
                                                <div style="font-weight: 600; color: #1e40af; font-size: 0.92rem;">
                                                    📖 {{ $prob->moduleItem->title }}
                                                </div>
                                                <div style="font-size: 0.8rem; color: var(--gris);">
                                                    Módulo: {{ $prob->moduleItem->module->title ?? 'Sin módulo' }}
                                                </div>
                                            @else
                                                <span style="color: var(--gris); font-style: italic;">Sin lectura asignada</span>
                                            @endif
                                        </td>
                                        <td style="text-align: center;">
                                            @if($isDynamic)
                                                <span class="tag" style="margin: 0; background: #e0f2fe; color: #0369a1; font-weight: 700;">
                                                    {{ $stepsCount }} {{ $stepsCount === 1 ? 'paso' : 'pasos' }}
                                                </span>
                                            @else
                                                <span class="tag" style="margin: 0; background: #f3f4f6; color: #4b5563;">
                                                    Código
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($prob->is_example)
                                                <span class="tag" style="margin: 0 0 4px; background: #eaf3fd; color: var(--azul-secundario); border: 1px solid #9fc4ec; font-weight: 700; display: inline-block;">
                                                    📘 Ejemplo Guiado
                                                </span>
                                            @else
                                                <span class="tag" style="margin: 0 0 4px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-weight: 700; display: inline-block;">
                                                    ✏️ Problema Práctico
                                                </span>
                                            @endif
                                            <div style="font-size: 0.78rem; color: var(--gris);">
                                                {{ $isDynamic ? 'Visual (Pasos)' : $prob->component }}
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            @if($prob->is_active ?? true)
                                                <span class="tag" style="background: #dcfce7; color: #166534; margin: 0;">
                                                    ● Activo
                                                </span>
                                            @else
                                                <span class="tag" style="background: #fee2e2; color: #991b1b; margin: 0;">
                                                    ○ Inactivo
                                                </span>
                                            @endif
                                        </td>
                                        <td style="font-size: 0.86rem; color: var(--gris);">
                                            {{ $prob->created_at ? $prob->created_at->format('d/m/Y') : '-' }}
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; gap: 6px;">
                                                <button 
                                                    class="btn-secondary btn-sm" 
                                                    title="Editar componente y pasos"
                                                    wire:click="editComponent({{ $prob->id }})"
                                                    style="padding: 6px 12px; font-weight: 600;"
                                                >
                                                    ✏️ Editar
                                                </button>
                                                <button 
                                                    class="btn-secondary btn-sm" 
                                                    title="Duplicar problema y todos sus pasos"
                                                    wire:click="duplicateComponent({{ $prob->id }})"
                                                    style="padding: 6px 12px;"
                                                >
                                                    📋 Duplicar
                                                </button>
                                                <button 
                                                    class="btn-secondary btn-sm btn-danger" 
                                                    title="Eliminar este problema"
                                                    onclick="confirm('¿Estás seguro de eliminar el problema «{{ $prob->title }}»?') || event.stopImmediatePropagation()"
                                                    wire:click="deleteComponent({{ $prob->id }})"
                                                    style="padding: 6px 10px;"
                                                >
                                                    🗑️
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="margin-top: 18px;">
                        {{ $problemsList->links() }}
                    </div>
                @endif
            </div>
        </section>
        </div>

    <!-- ======================================================== -->
    <!-- VIEW MODE 2: VISUAL PROBLEM BUILDER & LIVE PREVIEW      -->
    <!-- ======================================================== -->
    @elseif($viewMode === 'builder')
        <div
            wire:key="view-mode-builder"
            x-data="{
                navController: null,
                isDirty() {
                    const raw = this.$wire.initialSnapshot;
                    if (!raw || this.$wire.viewMode !== 'builder') return false;
                    let snap;
                    try { snap = JSON.parse(raw); } catch { return false; }
                    return (
                        String(this.$wire.moduleItemId ?? '') !== snap.moduleItemId ||
                        String(this.$wire.title ?? '') !== snap.title ||
                        String(this.$wire.slug ?? '') !== snap.slug ||
                        String(this.$wire.content ?? '') !== snap.content ||
                        String(this.$wire.component || 'problemas.problema-dinamico') !== snap.component ||
                        String(this.$wire.order ?? '') !== snap.order ||
                        String(this.$wire.percentage ?? '') !== snap.percentage ||
                        Boolean(this.$wire.isActive) !== snap.isActive ||
                        Boolean(this.$wire.isExample) !== snap.isExample ||
                        String(this.$wire.stepsSignature ?? '') !== snap.stepsSignature
                    );
                },
                init() {
                    this.navController = new AbortController();
                    document.addEventListener('livewire:navigate', (event) => {
                        if (this.$wire.showUnsavedModal) {
                            event.preventDefault();
                            return;
                        }
                        if (!this.isDirty()) return;
                        event.preventDefault();
                        const dest = event.detail?.url?.href || (event.detail?.url ? String(event.detail.url) : '');
                        this.$wire.confirmLeaveTo(dest);
                    }, { signal: this.navController.signal });
                },
                destroy() {
                    this.navController?.abort();
                }
            }"
        >
        <!-- Builder Top Bar -->
        <section class="hero" style="padding: 20px 26px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; gap: 14px;">
                <button type="button" class="btn-secondary" wire:click="requestBackToList" style="display: flex; align-items: center; gap: 6px; font-size: 0.95rem;">
                    ← Volver al Listado
                </button>
                <div>
                    <h3 style="margin: 0; color: var(--azul-oscuro); font-size: 1.45rem; font-weight: 700;">
                        {{ $problemId ? '✏️ Constructor: ' . $title : '✨ Nuevo Componente Interactivo' }}
                    </h3>
                    <p style="margin: 2px 0 0; font-size: 0.88rem; color: var(--gris);">
                        Diseña las preguntas, pasos, respuestas numéricas/opciones y visualiza los cambios al instante.
                    </p>
                </div>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <button class="btn-primary" wire:click="saveComponent" style="display: flex; align-items: center; gap: 6px; font-size: 1rem; padding: 10px 22px;">
                    💾 Guardar Problema
                </button>
            </div>
        </section>

        <!-- Notification Message inside Builder -->
        @if (session()->has('message'))
            <div class="footer-note" style="margin-bottom:20px; background:#e7f7ea; border-color:#7bc28a; color:#1e5aa8;">
                ✨ {{ session('message') }}
            </div>
        @endif

        @if($errors->any())
            <div class="footer-note" style="margin-bottom:20px; background:#fff1f1; border-color:#e18b8b; color:#991b1b;">
                ⚠️ Por favor corrige los siguientes errores:
                <ul style="margin: 6px 0 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Split Screen Layout: Left Configuration / Right Student Simulator Preview -->
        <div style="display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 24px; align-items: start;">
            
            <!-- LEFT COLUMN: SETTINGS & STEP BUILDER -->
            <div style="display: flex; flex-direction: column; gap: 22px;">
                
                <!-- Card 1: General Info -->
                <div class="card" style="background: #ffffff; padding: 22px; border-radius: 18px; box-shadow: 0 4px 14px rgba(30,90,168,0.06);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid var(--borde); padding-bottom: 12px;">
                        <h4 style="margin: 0; color: var(--azul-oscuro); font-size: 1.2rem; display: flex; align-items: center; gap: 8px;">
                            ⚙️ Datos Generales del Componente
                        </h4>
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 600; cursor: pointer;">
                            <input type="checkbox" wire:model.live="isActive" style="width: 18px; height: 18px;">
                            <span style="color: {{ $isActive ? '#166534' : '#991b1b' }};">{{ $isActive ? 'Componente Activo' : 'Inactivo' }}</span>
                        </label>
                    </div>

                    <!-- Selector de Modalidad: Ejemplo Resuelto vs Problema de Práctica -->
                    <div class="form-group" style="background: #f8fbff; border: 1.5px solid #cfe0f5; border-radius: 14px; padding: 14px 16px; margin-bottom: 18px;">
                        <label class="form-label" style="margin-bottom: 8px; color: var(--azul-oscuro); font-size: 0.98rem;">
                            Modalidad del Componente
                        </label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; background: {{ $isExample ? '#eef6ff' : '#ffffff' }}; border: 2px solid {{ $isExample ? 'var(--azul-secundario)' : 'var(--borde)' }}; border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                                <input type="radio" name="component_type_mode" value="1" wire:model.live="isExample" style="margin-top: 3px;">
                                <div>
                                    <strong style="display: block; color: var(--azul-secundario); font-size: 0.95rem;">📘 Ejemplo Resuelto</strong>
                                    <span style="font-size: 0.82rem; color: var(--gris); line-height: 1.35; display: block; margin-top: 2px;">
                                        Demostrativo: El alumno avanza con "Siguiente" revisando los pasos sin evaluarse. No otorga porcentaje.
                                    </span>
                                </div>
                            </label>

                            <label style="display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; background: {{ !$isExample ? '#f0fdf4' : '#ffffff' }}; border: 2px solid {{ !$isExample ? '#16a34a' : 'var(--borde)' }}; border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                                <input type="radio" name="component_type_mode" value="0" wire:model.live="isExample" style="margin-top: 3px;">
                                <div>
                                    <strong style="display: block; color: #15803d; font-size: 0.95rem;">✏️ Problema de Práctica</strong>
                                    <span style="font-size: 0.82rem; color: var(--gris); line-height: 1.35; display: block; margin-top: 2px;">
                                        Evaluado: El alumno debe calcular e ingresar respuestas para validar cada paso y sumar avance.
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Título del Problema</label>
                        <input class="admin-input" type="text" wire:model.live="title" placeholder="Ej: Problema 1: Placa con muescas">
                        @error('title') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Lectura Asociada</label>
                            <select class="admin-select" wire:model.live="moduleItemId">
                                <option value="">-- Selecciona la lectura --</option>
                                @foreach($modules as $m)
                                    <optgroup label="Módulo {{ $m->order }}: {{ $m->title }}">
                                        @foreach($m->items as $r)
                                            <option value="{{ $r->id }}">📖 {{ $r->title }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('moduleItemId') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Identificador (Slug)</label>
                            <input class="admin-input" type="text" wire:model="slug" placeholder="problema-1-placa-muescas">
                            @error('slug') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Orden en la Lectura</label>
                            <input class="admin-input" type="number" min="1" wire:model="order">
                            @error('order') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Peso en Progreso (%)</label>
                            <input class="admin-input" type="number" min="0" max="100" wire:model="percentage" @disabled($isExample)>
                            @if($isExample)
                                <span style="font-size: 0.78rem; color: #1e40af; display: block; margin-top: 4px;">
                                    ℹ️ En modo Ejemplo el peso es 0% (consulta libre para el alumno).
                                </span>
                            @endif
                            @error('percentage') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Enunciado / Descripción Teórica del Problema</label>
                        <div class="form-hint">Escribe el planteamiento general, datos numéricos o figuras que verá el estudiante antes de los pasos:</div>
                        <x-edu-wysiwyg wire:model="content" id="builder-problem-content" />
                        @error('content') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Card 2: Visual Step Builder -->
                <div class="card" style="background: #ffffff; padding: 22px; border-radius: 18px; box-shadow: 0 4px 14px rgba(30,90,168,0.06);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid var(--borde); padding-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <h4 style="margin: 0; color: var(--azul-oscuro); font-size: 1.2rem; display: flex; align-items: center; gap: 8px;">
                                🪜 Pasos Interactivos del Problema
                            </h4>
                            <div style="font-size: 0.85rem; color: var(--gris); margin-top: 2px;">
                                Configura el orden progresivo y las validaciones de cada etapa.
                            </div>
                        </div>

                        <button 
                            type="button" 
                            class="btn-primary btn-sm" 
                            wire:click="openAddStepModal"
                            style="padding: 8px 16px; font-size: 0.92rem; display: flex; align-items: center; gap: 6px;"
                        >
                            ➕ Agregar Paso
                        </button>
                    </div>

                    @if(empty($stepsData))
                        <div class="footer-note" style="text-align: center; padding: 28px;">
                            <p style="margin: 0 0 12px; color: var(--gris);">
                                Este problema aún no tiene ningún paso interactivo.
                            </p>
                            <button type="button" class="btn-primary btn-sm" wire:click="openAddStepModal">
                                ➕ Agregar el Primer Paso
                            </button>
                        </div>
                    @else
                        <div style="display: grid; gap: 12px;">
                            @foreach($stepsData as $index => $step)
                                @php
                                    $stepTypeBadge = match($step['answer_type'] ?? 'numeric') {
                                        'numeric' => ['label' => '🔢 Numérico', 'color' => '#1e40af', 'bg' => '#dbeafe'],
                                        'multiple_choice' => ['label' => '🔘 Selección Múltiple', 'color' => '#6b21a8', 'bg' => '#f3e8ff'],
                                        'true_false' => ['label' => '⚖️ Verdadero / Falso', 'color' => '#854d0e', 'bg' => '#fef9c3'],
                                        'text' => ['label' => '📝 Texto', 'color' => '#374151', 'bg' => '#f3f4f6'],
                                        default => ['label' => 'Respuesta', 'color' => '#374151', 'bg' => '#f3f4f6'],
                                    };
                                @endphp
                                <div style="background: #fbfdff; border: 1px solid #c7d9ee; border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px; transition: all 0.2s ease;">
                                    
                                    <!-- Left Reordering and Step Info -->
                                    <div style="display: flex; align-items: center; gap: 12px; flex: 1;">
                                        <!-- Up/Down arrows -->
                                        <div style="display: flex; flex-direction: column; gap: 2px;">
                                            <button 
                                                type="button" 
                                                class="btn-secondary btn-sm" 
                                                style="padding: 2px 6px; font-size: 0.75rem;" 
                                                title="Mover arriba"
                                                @disabled($index === 0)
                                                wire:click="moveStepUp({{ $index }})"
                                            >
                                                ▲
                                            </button>
                                            <button 
                                                type="button" 
                                                class="btn-secondary btn-sm" 
                                                style="padding: 2px 6px; font-size: 0.75rem;" 
                                                title="Mover abajo"
                                                @disabled($index === count($stepsData) - 1)
                                                wire:click="moveStepDown({{ $index }})"
                                            >
                                                ▼
                                            </button>
                                        </div>

                                        <!-- Step Number Tag -->
                                        <span class="tag" style="margin: 0; background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 0.85rem;">
                                            Paso {{ $index + 1 }}
                                        </span>

                                        <!-- Step Title & Type -->
                                        <div style="flex: 1;">
                                            <div style="font-weight: 700; color: var(--azul-oscuro); font-size: 0.98rem;">
                                                {{ $step['title'] }}
                                            </div>
                                            <div style="display: flex; gap: 8px; align-items: center; margin-top: 4px; flex-wrap: wrap;">
                                                <span style="font-size: 0.75rem; font-weight: 600; padding: 2px 8px; border-radius: 6px; background: {{ $stepTypeBadge['bg'] }}; color: {{ $stepTypeBadge['color'] }};">
                                                    {{ $stepTypeBadge['label'] }}
                                                </span>

                                                @if($step['answer_type'] === 'numeric')
                                                    <span style="font-size: 0.78rem; color: var(--gris);">
                                                        Esperado: <strong>{{ $step['correct_answer'] }}</strong> {{ $step['unit'] ?? '' }} (±{{ $step['tolerance'] ?? '0.01' }})
                                                    </span>
                                                @elseif($step['answer_type'] === 'multiple_choice')
                                                    <span style="font-size: 0.78rem; color: var(--gris);">
                                                        {{ count($step['options'] ?? []) }} opciones configuradas
                                                    </span>
                                                @endif

                                                @if(!empty($step['image_url']))
                                                    <span style="font-size: 0.75rem; color: #166534; background: #dcfce7; padding: 2px 6px; border-radius: 6px;">
                                                        🖼️ Imagen
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Step Actions -->
                                    <div style="display: flex; gap: 6px; align-items: center;">
                                        <button 
                                            type="button" 
                                            class="btn-secondary btn-sm" 
                                            style="padding: 6px 12px; font-weight: 600;" 
                                            wire:click="openEditStepModal({{ $index }})"
                                        >
                                            ✏️ Editar
                                        </button>
                                        <button 
                                            type="button" 
                                            class="btn-secondary btn-sm" 
                                            style="padding: 6px 10px;" 
                                            title="Duplicar este paso"
                                            wire:click="duplicateStep({{ $index }})"
                                        >
                                            📋
                                        </button>
                                        <button 
                                            type="button" 
                                            class="btn-secondary btn-sm btn-danger" 
                                            style="padding: 6px 10px;" 
                                            title="Eliminar paso"
                                            onclick="confirm('¿Eliminar el paso {{ $index + 1 }}?') || event.stopImmediatePropagation()"
                                            wire:click="deleteStep({{ $index }})"
                                        >
                                            🗑️
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT COLUMN: REAL-TIME STUDENT PREVIEW SIMULATOR -->
            <div style="position: sticky; top: 20px; min-width: 0; max-width: 100%;">
                <div class="card preview-simulator" x-init="$nextTick(() => window.renderAllMath?.($el))" style="background: #ffffff; padding: 20px; border-radius: 18px; border: 2px solid #bcdcff; box-shadow: 0 8px 24px rgba(30,90,168,0.1); min-width: 0; max-width: 100%; box-sizing: border-box; overflow: hidden;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid var(--borde); padding-bottom: 10px;">
                        <div>
                            <span class="tag" style="background: #eef2ff; color: #3730a3; margin: 0; font-size: 0.8rem;">
                                👁️ Vista Previa del Alumno
                            </span>
                            <h4 style="margin: 4px 0 0; color: var(--azul-oscuro); font-size: 1.15rem;">
                                {{ $title ?: 'Título del Problema' }}
                            </h4>
                        </div>

                        <button 
                            type="button" 
                            class="btn-secondary btn-sm" 
                            wire:click="resetPreviewSimulator" 
                            title="Reiniciar prueba interactiva"
                            style="font-size: 0.8rem; padding: 4px 10px;"
                        >
                            🔄 Reiniciar Prueba
                        </button>
                    </div>

                    <!-- Problem Statement in Preview -->
                    @if($content)
                        <div class="problema-enunciado" style="margin-bottom: 16px; font-size: 0.95rem; line-height: 1.6; color: var(--texto); background: #fbfdff; padding: 12px 14px; border-radius: 12px; border: 1px solid #e2effd; min-width: 0; max-width: 100%; box-sizing: border-box; overflow-x: auto;">
                            {!! $content !!}
                        </div>
                    @endif

                    <!-- Interactive Steps Simulator Container -->
                    <div class="steps" style="margin: 0; background: #e7f7ea; border: 1px solid #7bc28a; border-radius: 16px; padding: 16px; min-width: 0; max-width: 100%; box-sizing: border-box;">
                        <h5 style="margin: 0 0 10px; color: #25623b; font-size: 1.05rem;">
                            Resuelve paso a paso
                        </h5>

                        @if(empty($stepsData))
                            <p style="font-size: 0.9rem; color: var(--gris); font-style: italic; margin: 0;">
                                Agrega pasos en el panel izquierdo para visualizarlos aquí.
                            </p>
                        @endif

                        @foreach($stepsData as $index => $step)
                            @php
                                $stepNum = $index + 1;
                                $isUnlocked = $previewCurrentStep >= $stepNum;
                                $isStepDone = isset($previewMessages[$index]) && $previewMessages[$index]['ok'];
                                $showImg = (!empty($step['image_url']) && (($step['image_trigger'] ?? 'always') === 'always' || !empty($previewShowImages[$index])));
                            @endphp

                            @if($isUnlocked)
                                <div class="pstep" style="margin-top: {{ $index > 0 ? '14px' : '4px' }}; background: {{ $isStepDone ? '#fafffa' : '#ffffff' }}; border: 1px solid {{ $isStepDone ? '#b2e2bd' : '#c7d9ee' }}; border-radius: 12px; padding: 14px; min-width: 0; max-width: 100%; box-sizing: border-box; overflow: hidden;">
                                    <div class="pstep-header" style="margin-bottom: 6px;">
                                        <div class="tag pstep-title-tag" style="background: {{ $isStepDone ? '#e7f7ea' : '#dcecff' }}; color: {{ $isStepDone ? '#1e7e34' : '#103b73' }}; font-size: 0.78rem;">
                                            {{ $isStepDone ? '✔ ' : '' }}Paso {{ $stepNum }}: {{ $step['title'] }}
                                        </div>
                                        @if($isStepDone)
                                            <span class="pstep-status" style="font-size: 0.75rem; color: #25623b; font-weight: 700;">Completado</span>
                                        @endif
                                    </div>

                                    @if(!empty($step['instruction']))
                                        <div style="font-size: 0.92rem; line-height: 1.5; color: var(--texto); margin: 8px 0; min-width: 0; max-width: 100%; box-sizing: border-box; overflow-x: auto;">
                                            {!! $step['instruction'] !!}
                                        </div>
                                    @endif

                                    <!-- Step Image -->
                                    @if($showImg)
                                        <div class="edu-figure {{ $step['image_align'] ?? 'align-center' }}" style="margin: 10px 0;">
                                            <img 
                                                src="{{ $step['image_url'] }}" 
                                                alt="{{ $step['image_alt'] ?? '' }}"
                                                style="max-width: {{ $step['image_max_width'] ?? '100%' }}; height: auto; border: 1px solid var(--borde); border-radius: 10px; padding: 3px; background: #fff;"
                                            >
                                            @if(!empty($step['image_caption']))
                                                <figcaption style="font-size: 0.8rem; color: var(--gris); margin-top: 4px;">{{ $step['image_caption'] }}</figcaption>
                                            @endif
                                        </div>
                                    @endif

                                    <!-- Simulator Input Form -->
                                    <div style="margin-top: 10px;">
                                        @if($isExample)
                                            @if(!$isStepDone && $previewCurrentStep === $stepNum)
                                                <button 
                                                    type="button" 
                                                    class="badge" 
                                                    wire:click="testPreviewExampleStep({{ $index }})"
                                                    style="cursor: pointer; background: var(--azul-secundario); color: white; border: none; padding: 7px 18px; font-size: 0.86rem; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;"
                                                >
                                                    <span>{{ $stepNum < count($stepsData) ? 'Siguiente paso' : 'Finalizar ejemplo' }}</span>
                                                    <span>{{ $stepNum < count($stepsData) ? '→' : '✔' }}</span>
                                                </button>
                                            @endif
                                        @else
                                            @if(($step['answer_type'] ?? 'numeric') === 'numeric')
                                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                    <label style="font-size: 0.88rem; font-weight: 600; color: var(--azul-oscuro);">
                                                        Tu respuesta:
                                                    </label>
                                                    <input 
                                                        type="number" 
                                                        step="any" 
                                                        wire:model="previewAnswers.{{ $index }}"
                                                        placeholder="0.00"
                                                        style="padding: 6px 10px; border: 1px solid var(--borde); border-radius: 8px; font-size: 0.92rem; width: 120px;"
                                                        @disabled($isStepDone)
                                                        wire:keydown.enter="testPreviewStep({{ $index }})"
                                                    >
                                                    @if(!empty($step['unit']))
                                                        <span class="badge" style="font-size: 0.78rem; padding: 4px 8px;">{{ $step['unit'] }}</span>
                                                    @endif

                                                    @if(!$isStepDone)
                                                        <button 
                                                            type="button" 
                                                            class="badge" 
                                                            wire:click="testPreviewStep({{ $index }})"
                                                            style="cursor: pointer; background: var(--azul-secundario); color: white; border: none; padding: 6px 14px; font-size: 0.82rem;"
                                                        >
                                                            Revisar
                                                        </button>
                                                    @endif
                                                </div>

                                            @elseif($step['answer_type'] === 'multiple_choice')
                                                <div style="display: grid; gap: 6px; margin-top: 6px;">
                                                    @foreach($step['options'] ?? [] as $optIdx => $opt)
                                                        <label style="display: flex; align-items: center; gap: 8px; font-size: 0.88rem; padding: 6px 10px; background: #f8fbff; border: 1px solid var(--borde); border-radius: 8px; cursor: pointer;">
                                                            <input 
                                                                type="radio" 
                                                                name="preview_opt_{{ $index }}" 
                                                                value="{{ $optIdx }}"
                                                                wire:model="previewAnswers.{{ $index }}"
                                                                @disabled($isStepDone)
                                                            >
                                                            <x-choice-option-content :text="$opt['option_text'] ?? ''" :image-url="$opt['image_url'] ?? ''" :image-alt="$opt['image_alt'] ?? ''" :number="$loop->iteration" />
                                                        </label>
                                                    @endforeach
                                                </div>

                                                @if(!$isStepDone)
                                                    <div style="margin-top: 8px;">
                                                        <button 
                                                            type="button" 
                                                            class="badge" 
                                                            wire:click="testPreviewStep({{ $index }})"
                                                            style="cursor: pointer; background: var(--azul-secundario); color: white; border: none; padding: 6px 14px; font-size: 0.82rem;"
                                                        >
                                                            Revisar
                                                        </button>
                                                    </div>
                                                @endif

                                            @elseif($step['answer_type'] === 'true_false')
                                                <div style="display: flex; gap: 10px; margin-top: 6px;">
                                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; padding: 6px 12px; background: #f8fbff; border: 1px solid var(--borde); border-radius: 8px; cursor: pointer;">
                                                        <input 
                                                            type="radio" 
                                                            name="preview_tf_{{ $index }}" 
                                                            value="1"
                                                            wire:model="previewAnswers.{{ $index }}"
                                                            @disabled($isStepDone)
                                                        >
                                                        <span>Verdadero</span>
                                                    </label>
                                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.88rem; padding: 6px 12px; background: #f8fbff; border: 1px solid var(--borde); border-radius: 8px; cursor: pointer;">
                                                        <input 
                                                            type="radio" 
                                                            name="preview_tf_{{ $index }}" 
                                                            value="0"
                                                            wire:model="previewAnswers.{{ $index }}"
                                                            @disabled($isStepDone)
                                                        >
                                                        <span>Falso</span>
                                                    </label>
                                                </div>

                                                @if(!$isStepDone)
                                                    <div style="margin-top: 8px;">
                                                        <button 
                                                            type="button" 
                                                            class="badge" 
                                                            wire:click="testPreviewStep({{ $index }})"
                                                            style="cursor: pointer; background: var(--azul-secundario); color: white; border: none; padding: 6px 14px; font-size: 0.82rem;"
                                                        >
                                                            Revisar
                                                        </button>
                                                    </div>
                                                @endif

                                            @else {{-- Text --}}
                                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                    <input 
                                                        type="text" 
                                                        wire:model="previewAnswers.{{ $index }}"
                                                        placeholder="Escribe tu respuesta..."
                                                        style="padding: 6px 10px; border: 1px solid var(--borde); border-radius: 8px; font-size: 0.88rem; min-width: 180px;"
                                                        @disabled($isStepDone)
                                                        wire:keydown.enter="testPreviewStep({{ $index }})"
                                                    >

                                                    @if(!$isStepDone)
                                                        <button 
                                                            type="button" 
                                                            class="badge" 
                                                            wire:click="testPreviewStep({{ $index }})"
                                                            style="cursor: pointer; background: var(--azul-secundario); color: white; border: none; padding: 6px 14px; font-size: 0.82rem;"
                                                        >
                                                            Revisar
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Feedback Message in Simulator -->
                                    @if(isset($previewMessages[$index]))
                                        <div style="margin-top: 10px;">
                                            @if($previewMessages[$index]['ok'])
                                                <div style="padding: 8px 12px; background: #e8fff0; border: 1px solid #67c587; border-radius: 8px; color: #166534; font-size: 0.88rem;">
                                                    ✔ {{ $previewMessages[$index]['text'] }}
                                                </div>
                                            @else
                                                <div style="padding: 8px 12px; background: #fff1f1; border: 1px solid #e18b8b; border-radius: 8px; color: #991b1b; font-size: 0.88rem;">
                                                    <div>✘ {{ $previewMessages[$index]['text'] }}</div>
                                                    @if(!empty($previewMessages[$index]['reminder']))
                                                        <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed #fca5a5; font-size: 0.82rem; color: #7f1d1d;">
                                                            💡 <strong>Pista:</strong> {{ $previewMessages[$index]['reminder'] }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach

                        @if($previewCompleted)
                            <div style="margin-top: 14px; background: #ffffff; border: 1px solid #7bc28a; border-radius: 12px; padding: 14px; text-align: center;">
                                <div style="font-size: 1.4rem;">🎉</div>
                                <strong style="color: #1e5aa8; font-size: 0.95rem;">¡Problema Resuelto Correctamente!</strong>
                                <p style="margin: 4px 0 0; font-size: 0.82rem; color: #25623b;">
                                    El simulador completó todos los pasos con éxito.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- MODAL: STEP EDITOR (CREAR / EDITAR PASO DETALLADO)       -->
    <!-- ======================================================== -->
    @if($showStepModal)
        <div wire:key="step-editor-modal-{{ $editingStepIndex !== null ? 'edit-'.$editingStepIndex : 'new' }}" class="admin-modal-backdrop"
            x-data="{ optionUploads: 0 }"
            x-on:livewire-upload-start="if ($event.detail.property.startsWith('optionImageUploads.')) optionUploads++"
            x-on:livewire-upload-finish="if ($event.detail.property.startsWith('optionImageUploads.')) optionUploads = Math.max(0, optionUploads - 1)"
            x-on:livewire-upload-error="if ($event.detail.property.startsWith('optionImageUploads.')) optionUploads = Math.max(0, optionUploads - 1)"
            x-on:livewire-upload-cancel="if ($event.detail.property.startsWith('optionImageUploads.')) optionUploads = Math.max(0, optionUploads - 1)"
        >
            <div class="admin-modal" style="max-width: 780px;">
                <div class="admin-modal-header">
                    <h3>{{ $editingStepIndex !== null ? '✏️ Configurar Paso ' . ($editingStepIndex + 1) : '➕ Agregar Nuevo Paso' }}</h3>
                    <button class="modal-close-btn" wire:click="closeStepModal">&times;</button>
                </div>

                <div class="admin-modal-body">
                    @if($isExample)
                        <div style="background: #eaf3fd; border: 1.5px solid #9fc4ec; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; color: var(--azul-oscuro); display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 1.5rem;">📘</span>
                            <div style="font-size: 0.92rem; line-height: 1.4;">
                                <strong style="color: var(--azul-secundario); display: block; margin-bottom: 2px;">Paso de Ejemplo Demostrativo (Sin Evaluación)</strong>
                                Este paso muestra el procedimiento resuelto al alumno. Solo redacta el título y la solución/explicación con el editor. No se requieren respuestas de validación.
                            </div>
                        </div>
                    @endif

                    <!-- Step Title -->
                    <div class="form-group">
                        <label class="form-label">Título del Paso</label>
                        <div class="form-hint">Escribe una descripción corta del procedimiento (ej: <em>Calcula la sección mínima</em> o <em>Obtén Kt de la gráfica</em>).</div>
                        <input class="admin-input" type="text" wire:model="stepTitle" placeholder="Ej: Calcula el área neta mínima">
                        @error('stepTitle') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Step Instruction / Rich Content -->
                    <div class="form-group">
                        <label class="form-label">{{ $isExample ? 'Desarrollo / Explicación del Paso' : 'Instrucción / Enunciado del Paso' }}</label>
                        <div class="form-hint">Puedes incluir fórmulas matemáticas (ej: <code>\[d = w - 2r\]</code>), procedimientos o texto explicativo:</div>
                        <x-edu-wysiwyg 
                            wire:model="stepInstruction" 
                            id="step-instruction-wysiwyg-{{ $editingStepIndex !== null ? $editingStepIndex : 'new' }}" 
                            wire:key="step-wysiwyg-{{ $editingStepIndex !== null ? $editingStepIndex : 'new' }}"
                        />
                        @error('stepInstruction') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                    </div>

                    @if(!$isExample)
                        <!-- Step Answer Type -->
                        <div class="form-group">
                            <label class="form-label">Tipo de Respuesta</label>
                            <select class="admin-select" wire:model.live="stepAnswerType">
                                <option value="numeric">🔢 Respuesta Numérica (con tolerancia y unidad)</option>
                                <option value="multiple_choice">🔘 Selección de opciones (texto y/o imágenes)</option>
                                <option value="true_false">⚖️ Verdadero / Falso</option>
                                <option value="text">📝 Texto Libre (comparación exacta de texto/palabra)</option>
                            </select>
                        </div>

                        <!-- Conditional Config by Answer Type -->
                        @if($stepAnswerType === 'numeric')
                            <div style="background: #f8fbff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                                <h5 style="margin: 0 0 12px; color: var(--azul-oscuro); font-size: 1rem;">Configuración de Respuesta Numérica</h5>
                                
                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Respuesta Correcta Esperada</label>
                                        <input class="admin-input" type="number" step="any" wire:model="stepCorrectAnswer" placeholder="Ej: 156.25">
                                        @error('stepCorrectAnswer') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Unidad de Medida (Opcional)</label>
                                        <input class="admin-input" type="text" wire:model="stepUnit" placeholder="Ej: MPa, psi, in², mm">
                                    </div>
                                </div>

                                <div class="grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Tolerancia Aceptada</label>
                                        <input class="admin-input" type="number" step="any" wire:model="stepTolerance" placeholder="0.01">
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Tipo de Tolerancia</label>
                                        <select class="admin-select" wire:model="stepToleranceType">
                                            <option value="absolute">Absoluta (ej: ±0.01 unidades)</option>
                                            <option value="percentage">Porcentual (ej: ±2%)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        @elseif($stepAnswerType === 'multiple_choice')
                            <div style="background: #f8fbff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                    <h5 style="margin: 0; color: var(--azul-oscuro); font-size: 1rem;">Opciones de Selección Múltiple</h5>
                                    <button type="button" class="btn-secondary btn-sm" wire:click="addOptionToActiveStep">
                                        ➕ Agregar Opción
                                    </button>
                                </div>

                                <label class="form-label" for="step-choice-mode">Respuestas correctas</label>
                                <select id="step-choice-mode" class="admin-select" wire:model.live.boolean="stepAllowsMultipleCorrect">
                                    <option value="false">Respuesta única</option>
                                    <option value="true">Varias respuestas correctas (cualquiera es válida)</option>
                                </select>
                                <p class="form-hint mb-3">
                                    @if($stepAllowsMultipleCorrect)
                                        Marca todas las opciones que aceptas como correctas. El alumno elige solo una y basta con acertar cualquiera.
                                    @else
                                        Marca una sola opción correcta. Al cambiar a este modo se conserva la primera opción marcada.
                                    @endif
                                </p>

                                <div style="display: grid; gap: 10px;">
                                    @foreach($stepOptions as $optIdx => $opt)
                                        <div wire:key="choice-option-{{ $opt['client_key'] }}-{{ $optIdx }}" class="min-w-0 rounded-xl border border-blue-100 bg-white p-3">
                                            <div class="mb-2 flex items-center justify-between gap-2">
                                                <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold text-slate-700">
                                                    <input
                                                        type="{{ $stepAllowsMultipleCorrect ? 'checkbox' : 'radio' }}"
                                                        name="active_modal_correct_opt"
                                                        wire:key="choice-correct-{{ $opt['client_key'] }}-{{ (int) $stepAllowsMultipleCorrect }}"
                                                        @checked(!empty($opt['is_correct']))
                                                        wire:click="setOptionAsCorrect({{ $optIdx }})"
                                                        class="h-5 w-5"
                                                    >
                                                    Opción {{ $optIdx + 1 }} · Correcta
                                                </label>
                                                <button type="button" class="btn-secondary btn-sm btn-danger" :disabled="optionUploads > 0 || {{ count($stepOptions) <= 2 ? 'true' : 'false' }}" @disabled(count($stepOptions) <= 2) wire:click="removeOptionFromActiveStep({{ $optIdx }})" aria-label="Eliminar opción {{ $optIdx + 1 }}">🗑️</button>
                                            </div>
                                            <label class="sr-only" for="choice-text-{{ $opt['client_key'] }}">Texto de la opción {{ $optIdx + 1 }}</label>
                                            <input id="choice-text-{{ $opt['client_key'] }}" type="text" class="admin-input" wire:model="stepOptions.{{ $optIdx }}.option_text" placeholder="Texto opcional si agregas una imagen">
                                            @error('stepOptions.'.$optIdx.'.option_text') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                                            <details @if(filled($opt['image_url'] ?? '')) open @endif class="mt-2">
                                                <summary class="cursor-pointer py-2 text-sm font-semibold text-blue-800 focus-visible:ring-2">🖼️ Imagen de la opción (opcional)</summary>
                                                <label class="mt-2 block text-sm text-slate-700" for="choice-file-{{ $opt['client_key'] }}">Subir desde tu computadora</label>
                                                <input id="choice-file-{{ $opt['client_key'] }}" type="file" accept="image/jpeg,image/png,image/gif,image/webp" wire:model="optionImageUploads.{{ $opt['client_key'] }}" class="mt-1 block w-full min-w-0 text-sm">
                                                <p class="my-1 text-xs text-slate-600">JPG, PNG, GIF o WebP. Máximo 10 MB.</p>
                                                <p wire:loading wire:target="optionImageUploads.{{ $opt['client_key'] }}" role="status" class="text-sm text-blue-800">Subiendo imagen…</p>
                                                @error('optionImageUploads.'.$opt['client_key']) <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                                                <label class="mt-3 block text-sm text-slate-700" for="choice-url-{{ $opt['client_key'] }}">O pegar la URL de una imagen</label>
                                                <input id="choice-url-{{ $opt['client_key'] }}" type="text" class="admin-input" wire:model.blur="stepOptions.{{ $optIdx }}.image_url" placeholder="https://…">
                                                @error('stepOptions.'.$optIdx.'.image_url') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                                                @if(filled($opt['image_url'] ?? ''))
                                                    <img src="{{ $opt['image_url'] }}" alt="{{ $opt['image_alt'] ?? 'Vista previa de la opción' }}" class="my-2 block h-auto max-h-48 max-w-full rounded-lg object-contain">
                                                    <label class="block text-sm text-slate-700" for="choice-alt-{{ $opt['client_key'] }}">Descripción de la imagen (accesibilidad)</label>
                                                    <input id="choice-alt-{{ $opt['client_key'] }}" type="text" class="admin-input" maxlength="255" wire:model="stepOptions.{{ $optIdx }}.image_alt" placeholder="Describe lo que muestra la imagen">
                                                    @error('stepOptions.'.$optIdx.'.image_alt') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                                                    <button type="button" class="btn-secondary btn-sm" :disabled="optionUploads > 0" wire:click="removeOptionImage('{{ $opt['client_key'] }}')">Quitar imagen</button>
                                                @endif
                                            </details>
                                        </div>
                                    @endforeach
                                </div>
                                @error('stepOptions') <span style="color:#b42318; font-size:0.85rem; display:block; margin-top:8px;">{{ $message }}</span> @enderror
                            </div>

                        @elseif($stepAnswerType === 'true_false')
                            <div style="background: #f8fbff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                                <h5 style="margin: 0 0 10px; color: var(--azul-oscuro); font-size: 1rem;">Opción Correcta</h5>
                                <div style="display: flex; gap: 16px;">
                                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 1rem;">
                                        <input type="radio" value="1" wire:model="stepCorrectAnswer">
                                        <span>Verdadero</span>
                                    </label>
                                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 1rem;">
                                        <input type="radio" value="0" wire:model="stepCorrectAnswer">
                                        <span>Falso</span>
                                    </label>
                                </div>
                            </div>

                        @else {{-- Text --}}
                            <div style="background: #f8fbff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                                <label class="form-label">Texto o Palabra Correcta Esperada</label>
                                <input class="admin-input" type="text" wire:model="stepCorrectAnswer" placeholder="Ej: concentración de esfuerzos">
                                @error('stepCorrectAnswer') <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <!-- Feedback & Reminders Section -->
                        <div style="background: #fbfdff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px; margin-bottom: 16px;">
                            <h5 style="margin: 0 0 12px; color: var(--azul-oscuro); font-size: 1rem;">💬 Mensajes y Retroalimentación</h5>

                            <div class="form-group">
                                <label class="form-label">Mensaje al Responder Correctamente</label>
                                <input class="admin-input" type="text" wire:model="stepSuccessMessage" placeholder="Ej: ¡Correcto! Ahora calcula el área mínima.">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Mensaje al Responder Incorrectamente</label>
                                <input class="admin-input" type="text" wire:model="stepErrorMessage" placeholder="Ej: Revisa nuevamente la operación.">
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Recordatorio / Pista de Ayuda (Opcional)</label>
                                <div class="form-hint">Se mostrará cuando el alumno se equivoque para orientarlo:</div>
                                <input class="admin-input" type="text" wire:model="stepReminderMessage" placeholder="Ej: Recuerda que d = w - 2r. Sustituye w = 1.5 in y r = 0.25 in.">
                            </div>
                        </div>
                    @endif

                    <!-- Step Image / Graphic Support Section -->
                    <div 
                        style="background: #fbfdff; border: 1px solid var(--borde); border-radius: 14px; padding: 16px;"
                        x-data="{
                            imageSourceType: 'file',
                            isUploading: false,
                            uploadError: '',
                            imageUrl: @entangle('stepImageUrl'),
                            imageAlt: @entangle('stepImageAlt'),
                            uploadFile(event) {
                                const file = event.target.files ? event.target.files[0] : null;
                                if (!file) return;

                                this.isUploading = true;
                                this.uploadError = '';

                                const formData = new FormData();
                                formData.append('image', file);

                                const csrfToken = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');

                                fetch('/admin/upload-image', {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': csrfToken || ''
                                    },
                                    body: formData
                                })
                                .then(response => {
                                    if (!response.ok) throw new Error('Error al subir la imagen al servidor');
                                    return response.json();
                                })
                                .then(data => {
                                    this.isUploading = false;
                                    if (data.url) {
                                        this.imageUrl = data.url;
                                        if (!this.imageAlt) {
                                            const nameWithoutExt = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
                                            this.imageAlt = nameWithoutExt.replace(/[-_]/g, ' ');
                                        }
                                    } else if (data.error) {
                                        this.uploadError = data.error;
                                    }
                                })
                                .catch(err => {
                                    console.warn('Network upload failed, reading locally:', err);
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        this.isUploading = false;
                                        this.imageUrl = e.target.result;
                                        if (!this.imageAlt) {
                                            const nameWithoutExt = file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
                                            this.imageAlt = nameWithoutExt.replace(/[-_]/g, ' ');
                                        }
                                    };
                                    reader.onerror = () => {
                                        this.isUploading = false;
                                        this.uploadError = 'No se pudo procesar el archivo seleccionado.';
                                    };
                                    reader.readAsDataURL(file);
                                });
                            },
                            removeImage() {
                                this.imageUrl = '';
                                this.imageAlt = '';
                            }
                        }"
                    >
                        <h5 style="margin: 0 0 12px; color: var(--azul-oscuro); font-size: 1rem;">🖼️ Ilustración / Gráfica del Paso (Opcional)</h5>
                        
                        <!-- Source Selector Tabs -->
                        <div style="display: flex; gap: 8px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
                            <button 
                                type="button" 
                                class="edu-tab-btn" 
                                :class="{ 'active': imageSourceType === 'file' }"
                                @click="imageSourceType = 'file'"
                                style="font-size: 0.85rem; padding: 6px 12px;"
                            >
                                📁 Subir desde archivo
                            </button>
                            <button 
                                type="button" 
                                class="edu-tab-btn" 
                                :class="{ 'active': imageSourceType === 'url' }"
                                @click="imageSourceType = 'url'"
                                style="font-size: 0.85rem; padding: 6px 12px;"
                            >
                                🔗 Enlace URL o Ruta
                            </button>
                        </div>

                        <!-- Mode 1: File Upload -->
                        <div x-show="imageSourceType === 'file'">
                            <div class="form-group">
                                <label class="form-label">Seleccionar Imagen de tu equipo</label>
                                <div class="form-hint">Formatos soportados: PNG, JPG, WEBP, GIF, SVG (máx. 10MB).</div>
                                
                                <div 
                                    style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 20px 16px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s;"
                                    @click="$refs.stepFileInput.click()"
                                >
                                    <div x-show="!isUploading && !imageUrl">
                                        <span style="font-size: 2rem; display: block; margin-bottom: 4px;">☁️</span>
                                        <strong style="color: var(--azul-oscuro); font-size: 0.92rem;">Haz clic para seleccionar una imagen</strong>
                                        <p style="font-size: 0.78rem; color: var(--gris); margin-top: 2px;">O elige un archivo de tu computadora</p>
                                    </div>

                                    <div x-show="isUploading">
                                        <span style="font-size: 1.8rem; display: inline-block;">⏳</span>
                                        <p style="font-size: 0.9rem; color: var(--azul-oscuro); font-weight: 500; margin-top: 4px;">Subiendo imagen al servidor...</p>
                                    </div>

                                    <div x-show="!isUploading && imageUrl" style="text-align: center;">
                                        <img :src="imageUrl" style="max-height: 130px; max-width: 100%; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.12); margin: 0 auto 6px auto; display: block;">
                                        <span style="font-size: 0.78rem; color: #166534; font-weight: 600; background: #dcfce7; padding: 2px 8px; border-radius: 10px; display: inline-block;">✅ Imagen lista</span>
                                        <p style="font-size: 0.75rem; color: var(--gris); margin-top: 4px;">Haz clic para cambiar la imagen seleccionada</p>
                                    </div>

                                    <input 
                                        type="file" 
                                        x-ref="stepFileInput" 
                                        accept="image/*" 
                                        style="display: none;" 
                                        @change="uploadFile($event)"
                                    >
                                </div>
                                
                                <div x-show="uploadError" style="color: #b42318; font-size: 0.85rem; margin-top: 6px;" x-text="uploadError"></div>
                            </div>
                        </div>

                        <!-- Mode 2: URL Input -->
                        <div x-show="imageSourceType === 'url'">
                            <div class="form-group">
                                <label class="form-label">URL de la Imagen o Ruta</label>
                                <div class="form-hint">Escribe la URL directa o ruta local (ej: <code>/images/graficas/figura-a-15-4.png</code>).</div>
                                <input class="admin-input" type="text" x-model="imageUrl" placeholder="/images/graficas/... o https://...">
                            </div>
                        </div>

                        <!-- Image Preview and Remove Option -->
                        <div x-show="imageUrl" style="display: flex; justify-content: space-between; align-items: center; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 8px 14px; margin-bottom: 14px;">
                            <span style="font-size: 0.84rem; color: #166534; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 450px;" x-text="imageUrl"></span>
                            <button type="button" class="btn-secondary btn-sm btn-danger" style="font-size: 0.78rem; padding: 3px 8px;" @click="removeImage()">
                                🗑️ Quitar Imagen
                            </button>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label class="form-label">¿Cuándo se muestra la imagen?</label>
                                <select class="admin-select" wire:model="stepImageTrigger">
                                    <option value="always">Mostrar Siempre</option>
                                    <option value="on_error">Mostrar si el alumno se equivoca (Ayuda visual / Gráfica)</option>
                                    <option value="on_success">Mostrar después de responder correctamente (Conclusión)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Alineación y Ancho</label>
                                <div style="display: flex; gap: 8px;">
                                    <select class="admin-select" style="flex: 1;" wire:model="stepImageAlign">
                                        <option value="align-center">Centrado</option>
                                        <option value="align-left">Izquierda</option>
                                        <option value="align-right">Derecha</option>
                                    </select>
                                    <select class="admin-select" style="flex: 1;" wire:model="stepImageMaxWidth">
                                        <option value="100%">100%</option>
                                        <option value="75%">75%</option>
                                        <option value="50%">50%</option>
                                        <option value="35%">35%</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Texto Alternativo (Alt)</label>
                                <input class="admin-input" type="text" wire:model="stepImageAlt" x-model="imageAlt" placeholder="Ej: Gráfica Kt para barra con muescas">
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Pie de Figura (Caption)</label>
                                <input class="admin-input" type="text" wire:model="stepImageCaption" placeholder="Ej: Figura A-15-4. Obtención de Kt">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-secondary" wire:click="closeStepModal">Cancelar</button>
                    <button type="button" class="btn-primary" wire:click="saveStepModal" :disabled="optionUploads > 0" wire:loading.attr="disabled" wire:target="saveStepModal">
                        {{ $editingStepIndex !== null ? 'Actualizar Paso' : 'Agregar Paso' }}
                    </button>
                    <span x-show="optionUploads > 0" x-cloak role="status" class="text-sm text-slate-600">Espera a que termine de subir la imagen.</span>
                </div>
            </div>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- MODAL: UNSAVED CHANGES CONFIRMATION                      -->
    <!-- ======================================================== -->
    @if($showUnsavedModal)
        <div class="admin-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="unsaved-changes-modal-title">
            <div class="admin-modal" style="max-width: 480px;">
                <div class="admin-modal-header">
                    <h3 id="unsaved-changes-modal-title">⚠️ Cambios sin guardar</h3>
                    <button type="button" class="modal-close-btn" wire:click="cancelLeave" aria-label="Seguir editando">&times;</button>
                </div>

                <div class="admin-modal-body">
                    <p style="margin: 0; font-size: 0.98rem; line-height: 1.55; color: var(--texto);">
                        Tienes cambios sin guardar en este componente. Si sales ahora, perderás las modificaciones que realizaste desde el último guardado.
                    </p>
                </div>

                <div class="admin-modal-footer">
                    <button type="button" class="btn-secondary" wire:click="cancelLeave">
                        Seguir editando
                    </button>
                    <button type="button" class="btn-secondary btn-danger" wire:click="discardAndLeave">
                        Salir sin guardar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
