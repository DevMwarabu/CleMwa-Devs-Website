<?php

namespace App\Console\Commands;

use App\Models\PersonalDocument;
use App\Models\User;
use Illuminate\Console\Command;

class ImportPersonalDocument extends Command
{
    protected $signature = 'personal:import {email : Who the document belongs to} {slug} {--position=0} {--replace : Overwrite the document if it is there already}';

    protected $description = 'Store a private document for one user, read as JSON from standard input';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        $content = json_decode(stream_get_contents(STDIN), true);

        if (! $user || ! is_array($content) || ! isset($content['kind'])) {
            $this->error($user ? 'Standard input is not a document.' : 'No such user.');

            return self::FAILURE;
        }

        $document = PersonalDocument::firstOrNew(['user_id' => $user->id, 'slug' => $this->argument('slug')]);
        if ($document->exists && ! $this->option('replace')) {
            $this->error('The document is there already. Use --replace to overwrite it.');

            return self::FAILURE;
        }

        $document->fill([
            'position' => (int) $this->option('position'),
            'version' => $document->exists ? $document->version + 1 : 1,
            'content' => $content,
        ])->save();
        $this->info("Saved, version {$document->version}.");

        return self::SUCCESS;
    }
}
