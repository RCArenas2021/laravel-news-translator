<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class TranslationService
{
    /**
     * Obtener todas las traducciones de una carpeta de idioma.
     */
    public function getTranslations(string $locale): array
    {
        $path = base_path("lang/{$locale}");
        if (!File::isDirectory($path)) {
            return [];
        }

        $translations = [];
        foreach (File::files($path) as $file) {
            $filename = $file->getFilenameWithoutExtension();
            $translations[$filename] = include $file->getRealPath();
        }

        return $translations;
    }

    /**
     * Guardar traducciones en un archivo específico de un idioma.
     */
    public function saveTranslations(string $locale, string $file, array $data): void
    {
        $path = base_path("lang/{$locale}/{$file}.php");
        
        $content = "<?php\n\nreturn " . $this->varExportSpanish($data) . ";\n";
        
        File::put($path, $content);
    }

    /**
     * Exportar una variable conservando caracteres especiales de manera legible.
     */
    protected function varExportSpanish($expression): string
    {
        $export = var_export($expression, true);
        
        // Reemplazar array() por []
        $export = preg_replace("/array \(/", "[", $export);
        $export = preg_replace("/\)/", "]", $export);
        
        // Mejorar el formato de los saltos de línea y flechas
        $export = str_replace("=> \n", "=> ", $export);
        
        // Asegurar que las llaves numéricas no se exporten explícitamente si son secuenciales
        // (Breve mejora para que parezca más "Laravel")
        $export = preg_replace("/\d+ => /", "", $export);

        return $export;
    }
}
