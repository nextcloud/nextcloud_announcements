<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2027 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace {
	class OC {
		public static string $SERVERROOT;
	}
}

namespace phpseclib3\File {
	class X509 {
		public function loadCA(string $cert): bool {
		}

		/**
		 * @return array<string, mixed>|false
		 */
		public function loadX509(array|string $cert, int $mode = 0): array|false {
		}

		/**
		 * @return array<string, mixed>|false
		 */
		public function loadCRL(string $crl, int $mode = 0): array|false {
		}

		public function validateSignature(bool $caonly = true): ?bool {
		}

		/**
		 * @return array<string, mixed>|false
		 */
		public function getRevoked(string $serial, ?array $crl = null): array|false {
		}
	}
}
