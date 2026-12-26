<div>
    <section class="hero" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h2>{{ $heroTitle }}</h2>
            <p>{{ $heroDescription }}</p>
        </div>

        @if ($updatedAt)
            <span class="badge">
                Última actualización: {{ $updatedAt }}
            </span>
        @endif
    </section>

    @if (session()->has('message'))
        <div class="footer-note" style="margin-bottom:22px; background:#e7f7ea; border-color:#7bc28a; color:#1e5aa8;">
            ✨ {{ session('message') }}
        </div>
    @endif

    <section class="content-section">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <h3>{{ $sectionTitle }}</h3>
            <button
                type="button"
                class="btn-primary"
                wire:click="save"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                <span wire:loading.remove wire:target="save">💾 Guardar cambios</span>
                <span wire:loading wire:target="save">Guardando…</span>
            </button>
        </div>

        <div class="section-body">
            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label" for="course-page-title-{{ $slug }}">Título de la sección</label>
                <input
                    id="course-page-title-{{ $slug }}"
                    class="admin-input"
                    type="text"
                    wire:model="title"
                    placeholder="Título visible para el alumno"
                >
                @error('title')
                    <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Contenido visible para el alumno</label>
                <div class="form-hint">
                    Puedes editar el texto visualmente, previsualizar cómo lo verá el alumno o ajustar la estructura desde la pestaña de código HTML.
                </div>

                <x-edu-wysiwyg
                    wire:model="content"
                    id="course-page-editor-{{ $slug }}"
                />

                @error('content')
                    <span style="color:#b42318; font-size:0.85rem;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                <button
                    type="button"
                    class="btn-primary"
                    wire:click="save"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    <span wire:loading.remove wire:target="save">💾 Guardar cambios</span>
                    <span wire:loading wire:target="save">Guardando…</span>
                </button>
            </div>
        </div>
    </section>
</div>
