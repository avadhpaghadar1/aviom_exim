<?php

namespace Tests\Feature;

use Tests\TestCase;

class TradeGuidesTest extends TestCase
{
    public function test_export_guide_explains_the_export_planning_steps(): void
    {
        $response = $this->get(route('export-guide'));

        $response->assertOk()
            ->assertSeeText('Plan the shipment before you quote.')
            ->assertSeeText('Check classification and policy');
    }

    public function test_import_guide_explains_import_planning(): void
    {
        $response = $this->get(route('import-guide'));

        $response->assertOk()
            ->assertSeeText('Five checkpoints for a considered import.')
            ->assertSeeText('Estimate the full landed cost');
    }

    public function test_trade_compliance_page_links_to_official_resources(): void
    {
        $response = $this->get(route('trade-compliance'));

        $response->assertOk()
            ->assertSeeText('Which authority may be relevant?')
            ->assertSee('https://www.dgft.gov.in/CP/', false)
            ->assertSee('https://www.icegate.gov.in/', false)
            ->assertSee('https://apeda.gov.in/RCMC', false)
            ->assertSee('https://foscos.fssai.gov.in/', false)
            ->assertSee('https://www.trade.gov.in/', false);
    }
}
