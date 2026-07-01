<?php

$db = new PDO('sqlite:' . __DIR__ . '/banco.db');

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$db->exec("PRAGMA foreign_keys = ON;");
