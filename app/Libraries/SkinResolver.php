<?php

namespace App\Libraries;

class SkinResolver
{
    public static function resolveView(string $skin, string $template): string
    {
        $safeSkin = preg_replace('/[^a-zA-Z0-9_-]/', '', $skin) ?: 'default';
        $safeTemplate = preg_replace('/[^a-zA-Z0-9_-]/', '', $template) ?: 'list';

        $candidates = [$safeTemplate];
        // Gemini spec uses write.php; this app uses create.php/edit.php.
        if (in_array($safeTemplate, ['create', 'edit'], true)) {
            $candidates[] = 'write';
        } elseif ($safeTemplate === 'write') {
            $candidates[] = 'create';
        }

        foreach ([$safeSkin, 'default'] as $skinName) {
            foreach ($candidates as $candidate) {
                $view = 'skins/' . $skinName . '/' . $candidate;
                if (is_file(APPPATH . 'Views/' . $view . '.php')) {
                    return $view;
                }
            }
        }

        // Legacy fallback for projects still using app/Views/board/*
        foreach ($candidates as $candidate) {
            $legacy = 'board/' . $candidate;
            if (is_file(APPPATH . 'Views/' . $legacy . '.php')) {
                return $legacy;
            }
        }

        return 'board/' . $safeTemplate;
    }

    public static function listAvailableSkins(): array
    {
        $baseDir = APPPATH . 'Views/skins';
        if (!is_dir($baseDir)) {
            return ['default'];
        }

        $skins = [];
        foreach (scandir($baseDir) as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            if (is_dir($baseDir . DIRECTORY_SEPARATOR . $entry)) {
                $skins[] = $entry;
            }
        }

        sort($skins);
        return $skins ?: ['default'];
    }
}
