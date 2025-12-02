<?php

it('cannot index appointments without being authenticated', function () {
	$this->getJson('/api/appointments')
		->assertStatus(401);
});
