<?php
require_once __DIR__ . "/BaseTest.php";

class ReportOptionsTest extends BaseTest
{
    /** @var \Jaspersoft\Service\OptionsService */
    protected $os;

    /** @var string */
    protected $report_uri;

    /** @var bool */
    protected $testSuccess;

    public function setUp(): void
    {
        parent::setUp();
        $this->os = $this->jc->optionsService();
        $this->report_uri = '/reports/samples/Cascading_multi_select_report';
        $this->testSuccess = false;

        // The report options tests depend on a specific sample report with
        // known input controls, which is not part of the CE 7.x sample data.
        $criteria = new \Jaspersoft\Service\Criteria\RepositorySearchCriteria();
        $criteria->q = 'Cascading_multi_select_report';
        $search = $this->jc->repositoryService()->searchResources($criteria);
        if (empty($search->items)) {
            $this->markTestSkipped("Sample report Cascading_multi_select_report not found (requires commercial-edition sample data).");
        }
    }

    public function tearDown(): void
    {
        parent::tearDown();
        $this->testSuccess = false;
    }

    /**
     * Does a non-strict sanity check on ReportOptions service.
     */
    public function testCreateOptions_CreatesNewOptions()
    {
        $timecode = substr(md5(microtime()), 0, 5);
        $label = 'test' . $timecode;
        $controlOptions = array('Country_multi_select' => array('USA'));
        $this->os->updateReportOptions($this->report_uri, $controlOptions, $label, 'true');
        $options = $this->os->getReportOptions($this->report_uri);
        foreach ($options as $o) {
            if ($o->label == $label) {
                $this->testSuccess = true;
            }
        }
        $this->os->deleteReportOptions($this->report_uri, $label);
        $this->assertTrue($this->testSuccess);
    }
}
