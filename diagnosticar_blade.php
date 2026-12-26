<?php

declare(strict_types=1);

/**
 * IEElige: localizar errores de compilacion Blade.
 * Guardar junto a artisan y ejecutar: php diagnosticar_blade.php
 * Compila en memoria; no modifica las vistas ni los archivos de vendor.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

final class IEEligeBladeDiagnostic
{
    /** Utiliza un clon del compilador real, conservando sus extensiones. */
    public static function inspect(\Illuminate\View\Compilers\BladeCompiler $base, string $path): array
    {
        $source = file_get_contents($path);
        if ($source === false) {
            return ['path' => $path, 'ok' => false, 'message' => 'No se pudo leer el archivo.', 'directive' => null, 'lines' => []];
        }

        $compiler = clone $base;
        $compiler->setPath($path);
        try {
            $compiled = $compiler->compileString($source);
            // Analizar sintaxis PHP sin ejecutar el resultado ni renderizar vistas.
            token_get_all($compiled, TOKEN_PARSE);
            return ['path' => $path, 'ok' => true];
        } catch (Throwable $error) {
            $directive = null;
            $loopError = str_contains($error->getMessage(), 'Malformed @foreach')
                || str_contains($error->getMessage(), 'Malformed @forelse');
            if ($loopError) {
                $directive = self::captureLoop($base, $path, $source);
            }
            try {
                $lines = $loopError ? self::matchingLines($source, $directive) : [];
            } catch (Throwable $ignored) {
                $lines = [];
            }
            return [
                'path' => $path, 'ok' => false, 'message' => $error->getMessage(),
                'exception' => get_class($error), 'directive' => $directive,
                'lines' => $lines,
            ];
        }
    }

    /** Segunda compilacion aislada: capturar la expresion que lanza el error. */
    private static function captureLoop(\Illuminate\View\Compilers\BladeCompiler $base, string $path, string $source): ?array
    {
        $compiler = clone $base;
        $compiler->setPath($path);
        $custom = $compiler->getCustomDirectives();
        $failure = null;

        foreach (['foreach', 'forelse'] as $name) {
            $method = new ReflectionMethod($compiler, 'compile' . ucfirst($name));
            $builtin = $method->getClosure($compiler);
            $handler = $custom[$name] ?? null;
            $compiler->directive($name, function ($expression) use ($name, $handler, $builtin, &$failure) {
                try {
                    return $handler !== null ? $handler($expression) : $builtin('(' . $expression . ')');
                } catch (Throwable $error) {
                    $failure = ['name' => $name, 'expression' => (string) $expression];
                    throw $error;
                }
            });
        }

        try {
            $compiler->compileString($source);
        } catch (Throwable $ignored) {
            // El informe conserva el error de la primera compilacion sin alterar.
        }
        return $failure;
    }

    /** Lineas candidatas del archivo original; no son lineas del PHP generado. */
    private static function matchingLines(string $source, ?array $directive): array
    {
        // Enmascarar zonas que Blade no compila, conservando posiciones y saltos.
        $masked = preg_replace_callback(
            '/\{\{--[\s\S]*?--\}\}|(?<!@)@verbatim\b[\s\S]*?@endverbatim\b|(?<!@)@php(?!\s*\()[\s\S]*?@endphp\b/',
            static fn (array $m) => preg_replace('/[^\r\n]/', ' ', $m[0]),
            $source
        ) ?? $source;

        $htmlOnly = '';
        foreach (token_get_all($masked) as $token) {
            $text = is_array($token) ? $token[1] : $token;
            $htmlOnly .= is_array($token) && $token[0] === T_INLINE_HTML
                ? $text : preg_replace('/[^\r\n]/', ' ', $text);
        }

        preg_match_all('/(?<!@)@(foreach|forelse)\b/i', $htmlOnly, $matches, PREG_OFFSET_CAPTURE);
        $all = [];
        $exact = [];
        foreach ($matches[0] as $i => [$token, $offset]) {
            $name = strtolower($matches[1][$i][0]);
            $line = substr_count(substr($source, 0, $offset), "\n") + 1;
            $all[] = $line;
            if ($directive === null || $name !== $directive['name']) {
                continue;
            }
            $after = substr($htmlOnly, $offset + strlen($token));
            $expression = $directive['expression'];
            if ($expression === '') {
                if (!preg_match('/\A[ \t]*\(/', $after) || preg_match('/\A[ \t]*\(\s*\)/', $after)) {
                    $exact[] = $line;
                }
                continue;
            }
            $parts = preg_split('/(\s+)/', $expression, -1, PREG_SPLIT_DELIM_CAPTURE);
            $pattern = '';
            foreach ($parts as $part) {
                $pattern .= preg_match('/\A\s+\z/', $part) ? '\s+' : preg_quote($part, '~');
            }
            if (preg_match('~\A[ \t]*\(\s*' . $pattern . '\s*\)~s', $after)) {
                $exact[] = $line;
            }
        }
        return array_values(array_unique($exact ?: $all));
    }

    public static function paths(array $directories): array
    {
        $paths = [];
        foreach (array_unique($directories) as $directory) {
            if (!is_dir($directory)) {
                continue;
            }
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                if ($file->isFile() && str_ends_with($file->getFilename(), '.blade.php')) {
                    $real = $file->getRealPath();
                    if ($real !== false) {
                        $paths[$real] = $real;
                    }
                }
            }
        }
        ksort($paths);
        return array_values($paths);
    }

    public static function printFailure(array $result): void
    {
        echo PHP_EOL . '[ERROR] ' . $result['path'] . PHP_EOL;
        echo '  ' . $result['message'] . PHP_EOL;
        if ($result['directive'] !== null) {
            $directive = $result['directive'];
            $expression = preg_replace('/\s+/', ' ', $directive['expression']);
            echo '  Directiva recibida: @' . $directive['name'] . ($expression === '' ? ' (sin expresion)' : '(' . $expression . ')') . PHP_EOL;
        }
        if ($result['lines']) {
            echo '  Lineas candidatas: ' . implode(', ', $result['lines']) . PHP_EOL;
            $lines = file($result['path'], FILE_IGNORE_NEW_LINES);
            foreach (array_slice($result['lines'], 0, 8) as $number) {
                for ($i = max(1, $number - 1); $i <= min(count($lines), $number + 1); $i++) {
                    echo '    ' . str_pad((string) $i, 5, ' ', STR_PAD_LEFT) . ' | ' . substr($lines[$i - 1], 0, 320) . PHP_EOL;
                }
            }
        }
    }
}

// Permitir pruebas aisladas mediante require, sin arrancar una aplicacion real.
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') !== __FILE__) {
    return;
}

$root = __DIR__;
if (!is_file($root . '/artisan') || !is_file($root . '/vendor/autoload.php') || !is_file($root . '/bootstrap/app.php')) {
    fwrite(STDERR, "Coloca diagnosticar_blade.php en la carpeta del proyecto, junto a artisan, y ejecuta: php diagnosticar_blade.php" . PHP_EOL);
    exit(2);
}

try {
    require $root . '/vendor/autoload.php';
    $app = require $root . '/bootstrap/app.php';
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    echo 'PHP consola: ' . PHP_VERSION . PHP_EOL;
    echo 'Ejecutable PHP: ' . PHP_BINARY . PHP_EOL;
    echo 'Laravel: ' . $app->version() . PHP_EOL;
    echo 'Proyecto: ' . $root . PHP_EOL;

    $finder = $app->make('view')->getFinder();
    try {
        $active = $finder->find('elecciones.index');
        echo 'Vista elecciones.index: ' . (realpath($active) ?: $active) . PHP_EOL;
        echo 'SHA256 de esa vista: ' . hash_file('sha256', $active) . PHP_EOL;
    } catch (Throwable $error) {
        echo 'No se pudo resolver elecciones.index: ' . $error->getMessage() . PHP_EOL;
    }

    $directories = array_merge([$app->resourcePath('views')], $finder->getPaths());
    foreach ($finder->getHints() as $hintPaths) {
        $directories = array_merge($directories, $hintPaths);
    }
    $paths = IEEligeBladeDiagnostic::paths($directories);
    $compiler = $app->make('blade.compiler');
    $failures = 0;
    foreach ($paths as $path) {
        $result = IEEligeBladeDiagnostic::inspect($compiler, $path);
        if (!$result['ok']) {
            $failures++;
            IEEligeBladeDiagnostic::printFailure($result);
        }
    }

    echo PHP_EOL . 'Vistas analizadas: ' . count($paths) . '. Archivos con error: ' . $failures . '.' . PHP_EOL;
    if ($failures > 0) {
        echo 'Comparte la cabecera del diagnostico y los bloques [ERROR]. Algunos archivos podrian pertenecer a otras pantallas.' . PHP_EOL;
    } else {
        echo 'El error no se reprodujo al compilar estas vistas. Comprueba que la carpeta y el PHP mostrados corresponden al servidor del navegador.' . PHP_EOL;
    }
    exit($failures > 0 ? 1 : 0);
} catch (Throwable $error) {
    fwrite(STDERR, '[ERROR AL INICIAR] ' . get_class($error) . ': ' . $error->getMessage() . PHP_EOL);
    exit(2);
}
