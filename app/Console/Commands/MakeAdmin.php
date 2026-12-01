<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:make-admin {email : The email address of a registered user}')]
#[Description('Make a registered user an administrator who can review verification documents')]
class MakeAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = User::query()->where('email', Str::lower((string) $this->argument('email')))->first();

        if ($user === null) {
            $this->components->error('No user has that email address. Register the account first.');

            return self::FAILURE;
        }

        if ($user->listings()->exists()) {
            $this->components->error('This user owns listings. Use a separate account for administration.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => UserRole::Admin])->save();

        $this->components->info("{$user->email} is now an administrator.");

        return self::SUCCESS;
    }
}
