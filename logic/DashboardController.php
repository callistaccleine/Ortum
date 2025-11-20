<?php
require_once __DIR__ . '/../services/SupabaseService.php';

class DashboardController
{
    private SupabaseService $supabase;

    public function __construct(?SupabaseService $service = null)
    {
        $this->supabase = $service ?? new SupabaseService();
    }

    public function getViewData(): array
    {
        $contacts = $this->supabase->request('GET', 'crm_contacts', ['select' => '*', 'limit' => 5]) ?? $this->getContactFallback();
        $pipeline = $this->supabase->request('GET', 'crm_pipeline_view', ['select' => '*']) ?? $this->getPipelineFallback();
        $activities = $this->supabase->request('GET', 'crm_activities', ['select' => '*', 'order' => 'created_at.desc', 'limit' => 6]) ?? $this->getActivityFallback();
        $tasks = $this->supabase->request('GET', 'crm_tasks', ['select' => '*', 'order' => 'due_date.asc', 'limit' => 5]) ?? $this->getTaskFallback();

        $kpis = [
            'new_leads' => 42,
            'conversion_rate' => 18.4,
            'active_deals' => array_sum(array_column($pipeline, 'count')),
            'forecast' => array_sum(array_column($pipeline, 'value')),
        ];

        return [
            'contacts' => $contacts,
            'pipeline' => $pipeline,
            'activities' => $activities,
            'tasks' => $tasks,
            'kpis' => $kpis,
            'stageLabels' => array_column($pipeline, 'stage'),
            'stageValues' => array_column($pipeline, 'value'),
            'pageTitle' => 'Ortum CRM Dashboard',
        ];
    }

    private function getContactFallback(): array
    {
        return [
            ['name' => 'Amelia Patel', 'company' => 'Northwind Logistics', 'email' => 'amelia.patel@example.com', 'status' => 'Active'],
            ['name' => 'Marcus Shaw', 'company' => 'Brightspark', 'email' => 'marcus.shaw@example.com', 'status' => 'Nurture'],
            ['name' => 'Lucia Romero', 'company' => 'Hatch Ventures', 'email' => 'lucia.romero@example.com', 'status' => 'At Risk'],
            ['name' => 'Liam Price', 'company' => 'Evergreen Solar', 'email' => 'liam.price@example.com', 'status' => 'Active'],
        ];
    }

    private function getPipelineFallback(): array
    {
        return [
            ['stage' => 'Prospecting', 'value' => 48000, 'count' => 17],
            ['stage' => 'Qualified', 'value' => 72000, 'count' => 9],
            ['stage' => 'Proposal', 'value' => 52000, 'count' => 6],
            ['stage' => 'Closed Won', 'value' => 31000, 'count' => 4],
        ];
    }

    private function getActivityFallback(): array
    {
        return [
            ['owner' => 'Jamal Navarro', 'action' => 'Logged call with', 'target' => 'Hatch Ventures', 'timestamp' => '2h ago'],
            ['owner' => 'Sophia Zhang', 'action' => 'Scheduled demo for', 'target' => 'Evergreen Solar', 'timestamp' => '4h ago'],
            ['owner' => 'Marcus Shaw', 'action' => 'Sent contract to', 'target' => 'Northwind Logistics', 'timestamp' => 'Yesterday'],
            ['owner' => 'Amelia Patel', 'action' => 'Updated stage for', 'target' => 'Brightspark', 'timestamp' => 'Yesterday'],
        ];
    }

    private function getTaskFallback(): array
    {
        return [
            ['title' => 'Follow up on Brightspark renewal', 'owner' => 'Sophia Zhang', 'due' => 'Today'],
            ['title' => 'Prep Q2 review with Northwind', 'owner' => 'Jamal Navarro', 'due' => 'Tomorrow'],
            ['title' => 'Demo recording for Hatch', 'owner' => 'Marcus Shaw', 'due' => 'Fri'],
            ['title' => 'Contract redlines w/ Evergreen', 'owner' => 'Lucia Romero', 'due' => 'Mon'],
        ];
    }
}
