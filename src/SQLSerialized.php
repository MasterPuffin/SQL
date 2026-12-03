<?php

/**
 * A value that {@see SQL::iud()} and {@see SQL::iud_escaped()} store PHP-serialized and unchanged, created with
 * {@see SQL::serialized()}. iud() HTML-encodes every plain string, also one that only looks serialized: before 2.0 it
 * skipped such strings, so user input like `s:1:<img src=x onerror=alert(1)>;` was stored with its HTML.
 */
final class SQLSerialized {
	public readonly string $value;

	public function __construct(mixed $value) {
		$this->value = serialize($value);
	}
}
