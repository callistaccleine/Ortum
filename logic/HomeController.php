<?php

class HomeController
{
    public function getViewData(): array
    {
        return [
            'pageTitle' => 'Ortum CRM — Modern Revenue Teams',
            'navLinks' => [
                ['label' => 'Home', 'href' => '#home'],
                ['label' => 'Features', 'href' => '#features'],
                ['label' => 'Pricing', 'href' => '#pricing'],
            ],
            'hero' => [
                'title' => 'Build deeper customer relationships.',
                'subtitle' => 'All-in-one CRM, automation, and customer data workspace designed for modern go-to-market teams.',
                'primaryCta' => ['label' => 'Start free trial', 'href' => '#pricing'],
                'secondaryCta' => ['label' => 'Book a demo', 'href' => 'mailto:sales@ortumcrm.com'],
            ],
            'features' => [
                [
                    'icon' => 'bi-kanban',
                    'title' => 'Visual pipelines',
                    'description' => 'Drag-and-drop stages, AI forecast highlights, and instant deal health scoring.',
                ],
                [
                    'icon' => 'bi-people',
                    'title' => 'Unified customer profiles',
                    'description' => 'Sync product, billing, and marketing signals into a single view backed by Supabase.',
                ],
                [
                    'icon' => 'bi-lightning-charge',
                    'title' => 'Automation studio',
                    'description' => 'Launch journeys, alerts, and handoffs using a no-code workflow designer.',
                ],
            ],
            'pricing' => [
                [
                    'name' => 'Starter',
                    'price' => '$24',
                    'per' => 'per seat / month',
                    'features' => ['2 pipelines', 'Email + chat support', 'Automations lite'],
                ],
                [
                    'name' => 'Growth',
                    'highlight' => true,
                    'price' => '$59',
                    'per' => 'per seat / month',
                    'features' => ['Unlimited pipelines', 'Usage-based workflows', 'AI forecasting', 'Priority support'],
                ],
                [
                    'name' => 'Enterprise',
                    'price' => 'Custom',
                    'per' => 'annual agreement',
                    'features' => ['Dedicated CSM', 'Volume-based pricing', 'Advanced compliance'],
                ],
            ],
            'footerLinks' => [
                ['label' => 'Privacy', 'href' => '#'],
                ['label' => 'Security', 'href' => '#'],
                ['label' => 'Docs', 'href' => '#'],
            ],
        ];
    }
}
