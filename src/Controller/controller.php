<?php

function renderView(string $view, array $data = []): void
{
    extract($data);

    require_once dirname(__DIR__) . "/View/" . $view . ".php";
}