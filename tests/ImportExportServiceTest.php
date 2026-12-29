<?php
require_once "BaseTest.php";

use Jaspersoft\Tool\TestUtils as u;
use Jaspersoft\Dto\ImportExport\ImportTask;
use Jaspersoft\Dto\ImportExport\ExportTask;
use Jaspersoft\Dto\ImportExport\TaskState;

class ImportExportServiceTest extends BaseTest
{
    /** @var \Jaspersoft\Service\ImportExportService */
    protected $ies;

    /** @var \Jaspersoft\Service\RepositoryService */
    protected $rs;

    /** Maximum time (seconds) to wait for an import/export task to finish */
    const TASK_TIMEOUT = 120;

    public function setUp(): void
    {
        parent::setUp();
        // Note: the original (pro-edition) test used the superuser account.
        // On the community edition jasperadmin may run import/export tasks.
        $this->ies = $this->jc->importExportService();
        $this->rs = $this->jc->repositoryService();
    }

    /**
     * Polls the state of an export task until it leaves the "inprogress" phase.
     */
    private function waitForExport($id)
    {
        $waited = 0;
        do {
            $state = $this->ies->getExportState($id);
            if ($state->phase != "inprogress") {
                return $state;
            }
            sleep(2);
            $waited += 2;
        } while ($waited < self::TASK_TIMEOUT);
        $this->fail("Export task " . $id . " did not finish within " . self::TASK_TIMEOUT . " seconds");
    }

    /**
     * Polls the state of an import task until it leaves the "inprogress" phase.
     */
    private function waitForImport($id)
    {
        $waited = 0;
        do {
            $state = $this->ies->getImportState($id);
            if ($state->phase != "inprogress") {
                return $state;
            }
            sleep(2);
            $waited += 2;
        } while ($waited < self::TASK_TIMEOUT);
        $this->fail("Import task " . $id . " did not finish within " . self::TASK_TIMEOUT . " seconds");
    }

    /**
     * Round-trip test: create a folder, export it, delete it, re-import the
     * exported archive and verify the folder exists again.
     *
     * Coverage: startExportTask, getExportState, fetchExport,
     *           startImportTask, getImportState
     */
    public function testExportImportRoundTrip()
    {
        // 1. Create a test folder to have a known, self-contained resource
        $folder = u::createFolder();
        $this->rs->createResource($folder, "/", true);

        try {
            // 2. Export the folder
            $task = new ExportTask();
            $task->uris[] = $folder->uri;
            $metadata = $this->ies->startExportTask($task);
            $state = $this->waitForExport($metadata->id);

            $this->assertInstanceOf(TaskState::class, $state);
            $this->assertEquals("finished", $state->phase,
                "Export did not finish. Message: " . $state->message);

            $data = $this->ies->fetchExport($metadata->id);
            // A valid export is a ZIP archive: check the magic bytes
            $this->assertStringStartsWith("PK", $data, "Export data is not a ZIP archive");
            $this->assertGreaterThan(100, strlen($data));

            // 3. Delete the folder, then re-import the archive
            $this->rs->deleteResources($folder->uri);

            $importTask = new ImportTask();
            $importTask->update = true;
            $importMeta = $this->ies->startImportTask($importTask, $data);
            $importState = $this->waitForImport($importMeta->id);

            $this->assertInstanceOf(TaskState::class, $importState);
            $this->assertEquals("finished", $importState->phase,
                "Import did not finish. Message: " . $importState->message);

            // 4. Verify the folder is back
            $restored = $this->rs->getResource($folder->uri);
            $this->assertEquals($folder->label, $restored->label);
        } finally {
            // Cleanup (ignore errors if the folder does not exist)
            try {
                $this->rs->deleteResources($folder->uri);
            } catch (\Exception $e) {
            }
        }
    }
}
