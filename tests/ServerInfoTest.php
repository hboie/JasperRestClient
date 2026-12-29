<?php
require_once "BaseTest.php";

class ServerInfoTest extends BaseTest
{
    public function testServerInfo()
    {
        $info = $this->jc->serverInfo();
        $this->assertTrue(isset($info['version']));
    }
}
