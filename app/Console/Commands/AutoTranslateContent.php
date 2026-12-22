<?php

namespace App\Console\Commands;

use App\Services\AutoTranslationService;
use Illuminate\Console\Command;

class AutoTranslateContent extends Command
{
    protected $signature = 'translations:auto
                            {--locales=en,zh,ko,ja : Comma-separated target locales}
                            {--model=all : Specific model (setting,menu,category,slider,province,post,section,all)}
                            {--force : Overwrite existing translations}';

    protected $description = 'Auto-translate Vietnamese content in idcvn to en, zh, ko, ja while preserving HTML tags';

    public function handle(AutoTranslationService $translator): int
    {
        $locales = array_filter(array_map('trim', explode(',', $this->option('locales'))));
        $targetModel = strtolower($this->option('model'));
        $force = (bool) $this->option('force');

        foreach (AutoTranslationService::MODEL_CONFIG as $key => $config) {
            if ($targetModel !== 'all' && $targetModel !== $key) {
                continue;
            }
            // When running 'all', 'post' already translates its sections, but running 'section' covers any orphan sections safely
            $this->info("=== Translating: {$key} ===");
            $modelClass = $config['class'];
            $items = $modelClass::with('translations')->get();
            $bar = $this->output->createProgressBar($items->count());
            $bar->start();

            foreach ($items as $item) {
                $translator->translateModelItem($item, $key, $locales, $force);
                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
        }

        $this->info('Auto-translation completed!');
        return 0;
    }
}
