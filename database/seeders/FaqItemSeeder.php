<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $general = \App\Models\FaqCategory::where('name', 'General')->first();
        $account = \App\Models\FaqCategory::where('name', 'Account')->first();
        $billing = \App\Models\FaqCategory::where('name', 'Billing')->first();
        $technical = \App\Models\FaqCategory::where('name', 'Technical')->first();

        $items = [
            [
                'faq_category_id' => $general->id,
                'question' => 'What is this platform?',
                'answer' => 'This is a comprehensive platform designed to help you manage your needs efficiently.',
            ],
            [
                'faq_category_id' => $general->id,
                'question' => 'How do I get started?',
                'answer' => 'Simply create an account and follow the onboarding process to get started.',
            ],
            [
                'faq_category_id' => $account->id,
                'question' => 'How do I reset my password?',
                'answer' => 'Click on "Forgot Password" on the login page and follow the instructions sent to your email.',
            ],
            [
                'faq_category_id' => $account->id,
                'question' => 'Can I change my username?',
                'answer' => 'Yes, you can change your username from your profile settings page.',
            ],
            [
                'faq_category_id' => $billing->id,
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit cards and PayPal.',
            ],
            [
                'faq_category_id' => $technical->id,
                'question' => 'What browsers are supported?',
                'answer' => 'We support all modern browsers including Chrome, Firefox, Safari, and Edge.',
            ],
        ];

        foreach ($items as $item) {
            \App\Models\FaqItem::firstOrCreate(
                ['question' => $item['question']],
                $item
            );
        }
    }
}
