<?php
declare(strict_types=1);

namespace Tests\Unit;

use ksfraser\Marketing\Service\CampaignService;
use ksfraser\Marketing\Service\LeadService;
use ksfraser\Marketing\Service\EmailTemplateService;
use PHPUnit\Framework\TestCase;

/**
 * @BABOK Related: UT-MKT-001-001-002
 * @since 1.0.0
 */
class MarketingStandaloneIntegrationTest extends TestCase
{
    public function testCampaignServiceIsInstantiable(): void
    {
        $service = new CampaignService();
        $this->assertInstanceOf(CampaignService::class, $service);
    }

    public function testLeadServiceIsInstantiable(): void
    {
        $service = new LeadService();
        $this->assertInstanceOf(LeadService::class, $service);
    }

    public function testEmailTemplateServiceIsInstantiable(): void
    {
        $service = new EmailTemplateService();
        $this->assertInstanceOf(EmailTemplateService::class, $service);
    }

    public function testFullWorkflowCampaignToLead(): void
    {
        $campaignService = new CampaignService();
        $leadService = new LeadService();

        $campaign = $campaignService->createCampaign([
            'name' => 'Test Campaign',
            'slug' => 'test-campaign',
            'type' => 'email',
            'status' => 'active',
        ]);

        $lead = $leadService->createLead([
            'email' => 'lead@test.com',
            'first_name' => 'Test',
            'source' => 'web',
        ]);

        $this->assertSame(1, $campaign->id);
        $this->assertSame(1, $lead->id);
        $this->assertSame('active', $campaign->status);
        $this->assertSame('new', $lead->status);
    }

    public function testLeadScoreAdjustmentWorkflow(): void
    {
        $leadService = new LeadService();
        $lead = $leadService->createLead(['email' => 'score@test.com']);

        $lead = $leadService->adjustLeadScore($lead->id, 10, 'opened');
        $this->assertSame(10, $lead->lead_score);

        $lead = $leadService->adjustLeadScore($lead->id, 5, 'clicked');
        $this->assertSame(15, $lead->lead_score);

        $lead = $leadService->adjustLeadScore($lead->id, -20, 'unsubscribed');
        $this->assertSame(0, $lead->lead_score);
    }
}
