<?php
require_once "BaseTest.php";

use Jaspersoft\Service\Criteria\RepositorySearchCriteria;

class ReportServiceTest extends BaseTest
{
    /** @var \Jaspersoft\Service\ReportService */
    protected $rs;

    /** @var string URI of a report unit found in the repository */
    protected $sample_report;

    public function setUp(): void
    {
        parent::setUp();
        $this->rs = $this->jc->reportService();

        // Find any executable report in the repository instead of relying on
        // a hard-coded sample URI - the sample data layout has changed
        // between JRS versions/editions.
        $criteria = new RepositorySearchCriteria();
        $criteria->type = "reportUnit";
        $search = $this->jc->repositoryService()->searchResources($criteria);

        if (empty($search->items)) {
            $this->markTestSkipped("No reportUnit found in the repository; install the sample data to run this test.");
        }

        // Prefer the CustomersReport sample (CE 7.x) if present, otherwise
        // use the first report found.
        $this->sample_report = $search->items[0]->uri;
        foreach ($search->items as $item) {
            if (stripos($item->uri, "Customers") !== false) {
                $this->sample_report = $item->uri;
                break;
            }
        }
    }

    /**
     * Runs a report as PDF and verifies that the result is a plausible PDF document.
     *
     * Coverage: runReport (binary path through prepAndSend)
     */
    public function testRunReport_ReturnsPdfData()
    {
        $data = $this->rs->runReport($this->sample_report, 'pdf');
        $this->assertStringStartsWith("%PDF", $data, "Report output for " . $this->sample_report . " does not look like a PDF");
        $this->assertGreaterThan(1000, strlen($data));
    }

    /**
     * Runs the same report as HTML and verifies that markup is returned.
     */
    public function testRunReport_ReturnsHtmlData()
    {
        $data = $this->rs->runReport($this->sample_report, 'html');
        $this->assertStringContainsStringIgnoringCase("<html", $data);
    }
}
