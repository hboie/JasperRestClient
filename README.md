PHP REST Client for JasperReports Server
========================================

This is a fork of the abandoned [Jaspersoft/jrs-rest-php-client](https://github.com/Jaspersoft/jrs-rest-php-client)
with enhancements and compatibility fixes for modern PHP versions.

Introduction
------------
Using this library you can make requests and interact with the JasperReports Server
through the REST API (`rest_v2`) in native PHP. This allows you to more easily embed
data from your report server, or perform administrative tasks on the server using PHP.

Requirements
------------
To use this client, you will need:
- JasperReports Server (version >= 5.2)
- PHP >= 8.1 with the `curl` and `json` extensions
- [Composer](https://getcomposer.org/download/) dependency manager

Installation
------------
Require the package in your project:

    composer require hboie/jasper-rest-client

If the package is not available via Packagist, add the repository to your
`composer.json` first:

    {
        "repositories": [
            { "type": "vcs", "url": "https://github.com/hboie/JasperRestClient" }
        ],
        "require": {
            "hboie/jasper-rest-client": "*"
        }
    }

The package uses PSR-4 autoloading (`Jaspersoft\` namespace); include Composer's
autoloader in your project:

    require_once "vendor/autoload.php";

Alternatively, a stand-alone autoloader is included if you do not want to use Composer:

    require_once "autoload.dist.php";

Usage
-----
    use Jaspersoft\Client\Client;

    $client = new Client(
        "http://localhost:8080/jasperserver",
        "jasperadmin",
        "jasperadmin",
        "organization_1"   // optional: organization (multi-tenancy)
    );

    $info = $client->serverInfo();

Services are available through the client, e.g. `$client->reportService()`,
`$client->repositoryService()`, `$client->jobService()` etc.
Code examples can be found in the `docs/code` directory.

Security Notice
---------------
This package uses BASIC authentication to identify itself with the server.
This package should only be used over a trusted connection between your report
server and your web server.

Tests
-----
The tests contained in this package are integration tests which require a running
JasperReports Server instance (configured in `tests/test.properties`). They create
and delete resources on the server and are therefore _not intended to be run
against a production server!_

The test suite has been adapted to run against the **Community Edition** (CE);
the original tests for commercial-only features (organizations, users/roles with
multi-tenancy, permissions, attributes, domains, jobs) have been removed.

A suitable disposable test server can be set up with Docker using these two
repositories:

- [hboie/docker-jasperserver-ce](https://github.com/hboie/docker-jasperserver-ce) –
  builds the JasperReports Server CE images
- [hboie/jasperserver-ce-deploy](https://github.com/hboie/jasperserver-ce-deploy) –
  docker-compose deployment (JRS + PostgreSQL)

Note: some tests require the JasperReports Server sample data. To install it,
enable `JRS_LOAD_SAMPLES: "true"` for the init container in the deployment's
`docker-compose.yml` _before_ the first initialization (see the deployment
README for details), e.g.:

    vendor/bin/phpunit

License
-------
Copyright &copy; 2005 - 2014 Jaspersoft Corporation. All rights reserved.
http://www.jaspersoft.com.

Unless you have purchased a commercial license agreement from Jaspersoft,
the following license terms apply:

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU Lesser General Public License as
published by the Free Software Foundation, either version 3 of the
License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU Lesser General Public License for more details.

You should have received a copy of the GNU Lesser General Public License
along with this program. If not, see <http://www.gnu.org/licenses/>.
