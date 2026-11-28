<?php

namespace Tests\Unit;

use App\Models\Shipment;
use App\Services\EtaService;
use PHPUnit\Framework\TestCase;

class EtaServiceTest extends TestCase
{
    public function test_eta_delay_severity_thresholds_are_deterministic(): void
    {
        $service = new EtaService();

        foreach ([[0, 'ON_TIME'], [6, 'LOW'], [6.5, 'MEDIUM'], [24, 'MEDIUM'], [24.1, 'HIGH']] as [$hours, $severity]) {
            $this->assertSame($severity, $service->severityForDelayHours($hours));
        }
    }

    public function test_eta_analysis_reports_missing_data(): void
    {
        $result = (new EtaService())->analyze(new Shipment());
        $this->assertFalse($result['available']);
        $this->assertNull($result['severity']);
    }
}
