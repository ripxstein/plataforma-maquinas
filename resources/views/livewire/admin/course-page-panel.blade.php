<div
    x-data="{
        navController: null,
        isDirty() {
            const raw = this.$wire.initialSnapshot;
            if (!raw) return false;
            let snap;
            try { snap = JSON.parse(raw); } catch { return false; }
            return (
                String(this.$wire.title ?? '') !== snap.title ||
                String(this.$wire.content ?? '') !== snap.content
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
    <section class="hero" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div
    x-data="{
        navController: null,
        isDirty() {
            const raw = this.$wire.initialSnapshot;
            if (!raw) return false;
            let snap;
            try { snap = JSON.parse(raw); } catch { return false; }
            return (
                String(this.$wire.title ?? '') !== snap.title ||
                String(this.$wire.content ?? '') !== snap.content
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

    @if ($showUnsavedModal)
        <div class="admin-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="course-page-unsaved-title">
            <div class="admin-modal" style="max-width: 480px;">
                <div class="admin-modal-header">
                    <h3 id="course-page-unsaved-title">⚠️ Cambios sin guardar</h3>
                    <button type="button" class="modal-close-btn" wire:click="cancelLeave" aria-label="Seguir editando">&times;</button>
                </div>

                <div class="admin-modal-body">
                    <p style="margin: 0; font-size: 0.98rem; line-height: 1.55; color: var(--texto);">
                        Tienes cambios sin guardar en esta sección. Si sales ahora, perderás las modificaciones que realizaste desde el último guardado.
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
