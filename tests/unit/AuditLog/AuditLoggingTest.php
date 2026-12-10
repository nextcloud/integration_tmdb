<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Tmdb\Tests\AuditLog;

use OCA\Tmdb\AuditLog\Operation;
use OCA\Tmdb\Controller\ConfigController;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\IAppConfig;
use OCP\IConfig;
use OCP\IRequest;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use OCP\Security\ICrypto;
use PHPUnit\Framework\TestCase;

class AuditLoggingTest extends TestCase {

	/** @var list<CriticalActionPerformedEvent> */
	private array $events = [];
	private ConfigController $controller;

	protected function setUp(): void {
		parent::setUp();
		$eventDispatcher = $this->createMock(IEventDispatcher::class);
		$eventDispatcher->method('dispatchTyped')
			->willReturnCallback(function (object $event): void {
				$this->assertInstanceOf(CriticalActionPerformedEvent::class, $event);
				$this->events[] = $event;
			});
		$crypto = $this->createMock(ICrypto::class);
		$crypto->method('encrypt')->willReturn('encrypted');
		$this->controller = new ConfigController(
			'integration_tmdb',
			$this->createMock(IRequest::class),
			$this->createMock(IAppConfig::class),
			$this->createMock(IConfig::class),
			$crypto,
			'alice',
			$eventDispatcher,
		);
	}

	public function testUserApiKeyChangeLogsKeyNamesOnly(): void {
		$this->controller->setSensitiveConfig(['api_key_v3' => 'secret-v3', 'api_key_v4' => '']);

		$this->assertCount(1, $this->events);
		$this->assertSame(['userId' => 'alice', 'changedKeys' => 'api_key_v3, api_key_v4'], $this->events[0]->getParameters());
		$this->assertOperation(Operation::UserApiKeyUpdated, $this->events[0]);
	}

	public function testAdminApiKeyChangeLogsKeyNamesOnly(): void {
		$this->controller->setSensitiveAdminConfig(['api_key_v4' => 'secret-v4']);

		$this->assertCount(1, $this->events);
		$this->assertSame(['changedKeys' => 'api_key_v4'], $this->events[0]->getParameters());
		$this->assertOperation(Operation::AdminApiKeyUpdated, $this->events[0]);
	}

	public function testEmptyRequestLogsNothing(): void {
		$this->controller->setSensitiveAdminConfig([]);
		$this->controller->setSensitiveConfig([]);

		$this->assertCount(0, $this->events);
	}

	private function assertOperation(Operation $operation, CriticalActionPerformedEvent $event): void {
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation->value, $event->getOperation());
		}
	}
}
