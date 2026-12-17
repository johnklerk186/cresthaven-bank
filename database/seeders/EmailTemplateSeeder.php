<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Seed the default email templates.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Welcome to Cresthaven Bank',
                'subject' => 'Welcome to {{fund_name}}, {{name}}',
                'body' => "Dear {{name}},\n\nWelcome to {{fund_name}}. Your member account is now active and your ledger is ready.\n\nYou can sign in anytime to view your balance, request deposits, and follow every transaction the fund records on your behalf.\n\nWith you at every step,\nThe Cresthaven Bank Team",
                'is_active' => true,
            ],
            [
                'name' => 'Fund Announcement',
                'subject' => 'Important notice from {{fund_name}}',
                'body' => "Dear {{name}},\n\n{{date}}\n\nThis is an official notice from {{fund_name}} regarding your membership.\n\n— The Cresthaven Bank Team",
                'is_active' => true,
            ],
            [
                'name' => 'Statement Summary',
                'subject' => 'Your {{fund_name}} statement — {{date}}',
                'body' => 'Dear {{name}},'."\n\n".'Here is a summary of your {{fund_name}} account as of {{date}}.'."\n\n".'Current balance: ${{balance}}'."\n\n".'Registered email: {{email}}'."\n\n".'Phone: {{phone}}'."\n\n".'Thank you for being part of Cresthaven Bank.',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template,
            );
        }
    }
}
