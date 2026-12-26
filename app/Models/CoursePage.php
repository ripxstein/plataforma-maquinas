<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CoursePage extends Model
{
    public const SLUG_CRITERIOS = 'criterios';

    public const SLUG_BIBLIOGRAFIA = 'bibliografia';

    protected $fillable = [
        'slug',
        'title',
        'content',
    ];

    protected static function booted(): void
    {
        $forget = static function (self $page): void {
            Cache::forget(self::cacheKey($page->slug));

            $originalSlug = $page->getOriginal('slug');
            if ($originalSlug && $originalSlug !== $page->slug) {
                Cache::forget(self::cacheKey($originalSlug));
            }
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public static function cacheKey(string $slug): string
    {
        return 'course_page_'.$slug;
    }

    public function studentRouteName(): ?string
    {
        return match ($this->slug) {
            self::SLUG_CRITERIOS => 'student.criterios',
            self::SLUG_BIBLIOGRAFIA => 'student.bibliografia',
            default => null,
        };
    }

    public static function findBySlug(string $slug): ?self
    {
        $key = self::cacheKey($slug);

        $attributes = Cache::remember($key, 3600, function () use ($slug) {
            $page = self::where('slug', $slug)->first();

            return $page ? $page->getAttributes() : null;
        });

        // Si existía un objeto serializado antiguo (__PHP_Incomplete_Class), regenerar la caché como arreglo plano.
        if ($attributes !== null && ! is_array($attributes)) {
            Cache::forget($key);
            $page = self::where('slug', $slug)->first();
            $attributes = $page ? $page->getAttributes() : null;
            Cache::put($key, $attributes, 3600);
        }

        if (! is_array($attributes)) {
            return null;
        }

        $page = new self;
        $page->setRawAttributes($attributes, true);
        $page->exists = true;

        return $page;
    }

    /**
     * Contenido inicial por defecto para las páginas editables del curso.
     *
     * @return array<string, array{title: string, content: string}>
     */
    public static function defaults(): array
    {
        return [
            self::SLUG_CRITERIOS => [
                'title' => 'Criterios de evaluación',
                'content' => <<<'HTML'
<p>
  El cuaderno de trabajo corresponde a la materia <strong>Diseño Básico de Elementos de Máquinas</strong> de la UPIIZ-IPN. La evaluación se distribuye por unidades con ponderaciones por prácticas, tareas y examen escrito, además de especificar el porcentaje global de cada unidad.
</p>
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Concepto</th>
        <th>Unidad I</th>
        <th>Unidad II</th>
        <th>Unidad III</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Prácticas y tareas</td>
        <td>40 %</td>
        <td>40 %</td>
        <td>40 %</td>
      </tr>
      <tr>
        <td>Examen escrito</td>
        <td>60 %</td>
        <td>60 %</td>
        <td>60 %</td>
      </tr>
      <tr>
        <td>Ponderación global</td>
        <td>20 %</td>
        <td>40 %</td>
        <td>40 %</td>
      </tr>
    </tbody>
  </table>
</div>

<div class="grid-2" style="margin-top:18px;">
  <div class="card">
    <h4>Formato de entrega</h4>
    <ul>
      <li>Subir evidencias a Microsoft Teams.</li>
      <li>Realizar el trabajo en hojas de máquina blancas.</li>
      <li>Escanear el documento de manera legible en formato PDF.</li>
      <li>Incluir encabezado obligatorio: materia, práctica, nombre del alumno y grupo.</li>
    </ul>
  </div>
  <div class="card">
    <h4>Estrategia de resolución</h4>
    <p>
      El cuaderno exige lectura activa. Se deben completar espacios, efectuar cálculos antes de validar resultados y analizar las gráficas proporcionadas para interpretar los factores de concentración y teorías de falla.
    </p>
  </div>
</div>
HTML,
            ],
            self::SLUG_BIBLIOGRAFIA => [
                'title' => 'Bibliografía',
                'content' => <<<'HTML'
<ul>
  <li>Budynas, R. G., &amp; Nisbett, J. K. (2021). <em>Diseño en ingeniería mecánica de Shigley</em> (11ª ed.). McGraw-Hill Education.</li>
  <li>Norton, R. L. (2020). <em>Diseño de máquinas: Un enfoque integrado</em> (6ª ed.). Pearson Educación.</li>
</ul>
HTML,
            ],
        ];
    }
}
