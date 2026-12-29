<?php

use PHPUnit\Framework\TestCase;
use Jaspersoft\Client\Client;

class BaseTest extends TestCase
{
    /** @var array */
    public $bootstrap;

    /** @var Client */
    protected $jc;

    /** @var Client */
    protected $jcSuper;

    public function setUp(): void
    {
        $this->bootstrap = parse_ini_file(dirname(__FILE__) . '/test.properties');
        $this->jc = new Client(
            $this->bootstrap['hostname'],
            $this->bootstrap['admin_username'],
            $this->bootstrap['admin_password'],
            !empty($this->bootstrap['admin_org']) ? $this->bootstrap['admin_org'] : null
        );
    }

    public function tearDown(): void
    {
    }

    public function createSuperClient()
    {
        $this->jcSuper = new Client(
            $this->bootstrap['hostname'],
            $this->bootstrap['super_username'],
            $this->bootstrap['super_password']
        );
    }
}
