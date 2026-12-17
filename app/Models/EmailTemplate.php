<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'subject', 'body', 'is_active'])]
class EmailTemplate extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<EmailLog, $this>
     */
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    /**
     * Render the template body with the given merge variables.
     *
     * @param  array<string, string>  $variables
     */
    public function renderSubject(array $variables = []): string
    {
        return $this->replaceVariables($this->subject, $variables);
    }

    /**
     * @param  array<string, string>  $variables
     */
    public function renderBody(array $variables = []): string
    {
        return $this->replaceVariables($this->body, $variables);
    }

    /**
     * @param  array<string, string>  $variables
     */
    private function replaceVariables(string $content, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $content = str_replace('{{'.$key.'}}', (string) $value, $content);
        }

        return $content;
    }
}
