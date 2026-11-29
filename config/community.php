<?php

return [
    'timezone' => 'America/Sao_Paulo',
    'schedule_source' => 'https://reformadasp.org/contato/',
    'schedule_verified_on' => '2026-11-29',
    'weekly_gatherings' => [
        ['key' => 'ebd', 'weekday' => 0, 'time' => '09:15', 'title' => 'Escola Bíblica Dominical', 'kind' => 'atividade', 'confirmation' => 'Confirme com a igreja se haverá EBD neste domingo.'],
        ['key' => 'culto', 'weekday' => 0, 'time' => '10:30', 'title' => 'Culto dominical', 'kind' => 'culto', 'confirmation' => null],
        ['key' => 'oracao', 'weekday' => 2, 'time' => '19:30', 'title' => 'Reunião de oração', 'kind' => 'atividade', 'confirmation' => null],
    ],
];
